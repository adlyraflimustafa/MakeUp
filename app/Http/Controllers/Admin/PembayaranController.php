<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPemesanan;
use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Services\KalenderService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'menunggu_verifikasi');
        abort_unless(in_array($status, ['menunggu_verifikasi', 'terverifikasi', 'ditolak', 'semua'], true), 404);

        return view('admin.pembayaran.index', [
            'daftar' => Pembayaran::with(['pemesanan.klien', 'pemesanan.paket'])
                ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
                ->latest()->paginate(15)->withQueryString(),
            'status' => $status,
            'ringkasan' => [
                'menunggu' => Pembayaran::where('status', 'menunggu_verifikasi')->count(),
                'terverifikasi' => Pembayaran::where('status', 'terverifikasi')->whereMonth('diverifikasi_pada', now()->month)->whereYear('diverifikasi_pada', now()->year)->sum('jumlah'),
                'ditolak' => Pembayaran::where('status', 'ditolak')->count(),
            ],
        ]);
    }

    public function verifikasi(Request $request, Pembayaran $pembayaran, WhatsAppService $wa)
    {
        $data = $request->validate(['catatan_admin' => ['nullable', 'string', 'max:255']]);

        $pembayaran = DB::transaction(function () use ($pembayaran, $data) {
            $bayar = Pembayaran::whereKey($pembayaran->id)->lockForUpdate()->firstOrFail();
            abort_unless($bayar->status === 'menunggu_verifikasi', 409, 'Pembayaran ini sudah diproses sebelumnya.');

            $pemesanan = Pemesanan::whereKey($bayar->pemesanan_id)->lockForUpdate()->firstOrFail();

            if ($bayar->jenis === 'dp') {
                abort_unless($pemesanan->status === StatusPemesanan::MenungguVerifikasi, 409, 'Pemesanan tidak lagi menunggu verifikasi DP.');
            } else {
                abort_unless(
                    $bayar->jenis === 'pelunasan'
                    && in_array($pemesanan->status, [
                        StatusPemesanan::Terverifikasi,
                        StatusPemesanan::PenataRiasDitugaskan,
                        StatusPemesanan::AcaraBerlangsung,
                        StatusPemesanan::AcaraSelesai,
                    ], true),
                    409,
                    'Status pemesanan tidak menerima verifikasi pelunasan.'
                );
            }

            $sudahTerverifikasi = (float) $pemesanan->pembayaran()->where('status', 'terverifikasi')->sum('jumlah');
            $sisaTagihan = max(0, (float) $pemesanan->total - $sudahTerverifikasi);

            abort_if((float) $bayar->jumlah > $sisaTagihan, 422, 'Nominal pembayaran melebihi sisa tagihan. Periksa pembayaran lain terlebih dahulu.');

            $bayar->update([
                'status' => 'terverifikasi',
                'catatan_admin' => $data['catatan_admin'] ?? null,
                'diverifikasi_pada' => now(),
            ]);

            $totalDibayar = $sudahTerverifikasi + (float) $bayar->jumlah;
            $pemesanan->update([
                'dp_dibayar' => $totalDibayar,
                'slot_dikunci_sampai' => null,
            ]);

            if ($totalDibayar >= (float) $pemesanan->total) {
                $statusBaru = StatusPemesanan::Lunas;
            } elseif ($bayar->jenis === 'dp' && $pemesanan->status === StatusPemesanan::MenungguVerifikasi) {
                $statusBaru = $pemesanan->penata_rias_id
                    ? StatusPemesanan::PenataRiasDitugaskan
                    : StatusPemesanan::Terverifikasi;
            } else {
                $statusBaru = $pemesanan->status;
            }

            if ($statusBaru !== $pemesanan->status) {
                $pemesanan->ubahStatus($statusBaru, 'admin', 'Pembayaran '.$bayar->jenis.' diverifikasi.');
            }

            return $bayar->fresh(['pemesanan.klien']);
        });

        $wa->kirim(
            $pembayaran->pemesanan->klien->no_hp,
            $wa->pesanStatusBaru($pembayaran->pemesanan),
            $pembayaran->pemesanan
        );

        return back()->with('sukses', 'Pembayaran diverifikasi. Status pemesanan: '.$pembayaran->pemesanan->status->label().'.');
    }

    public function tolak(Request $request, Pembayaran $pembayaran, WhatsAppService $wa, KalenderService $kalender)
    {
        $data = $request->validate(['catatan_admin' => ['required', 'string', 'max:255']]);

        $pembayaran = DB::transaction(function () use ($pembayaran, $data, $kalender) {
            $bayar = Pembayaran::whereKey($pembayaran->id)->lockForUpdate()->firstOrFail();
            abort_unless($bayar->status === 'menunggu_verifikasi', 409, 'Pembayaran ini sudah diproses sebelumnya.');

            $pemesanan = Pemesanan::whereKey($bayar->pemesanan_id)->lockForUpdate()->firstOrFail();
            $bayar->update([
                'status' => 'ditolak',
                'catatan_admin' => $data['catatan_admin'],
            ]);

            if ($bayar->jenis === 'dp' && $pemesanan->status === StatusPemesanan::MenungguVerifikasi) {
                $pemesanan->ubahStatus(StatusPemesanan::MenungguPembayaran, 'admin', 'Bukti DP ditolak: '.$data['catatan_admin']);
                $pemesanan->update(['slot_dikunci_sampai' => now()->addMinutes($kalender->menitKunciSlot())]);
            }

            return $bayar->fresh(['pemesanan.klien']);
        });

        $pemesanan = $pembayaran->pemesanan;
        $wa->kirim(
            $pemesanan->klien->no_hp,
            "Bukti pembayaran untuk *{$pemesanan->kode_booking}* belum dapat kami verifikasi.\nAlasan: {$data['catatan_admin']}\nMohon unggah ulang bukti melalui halaman Cek Status.",
            $pemesanan
        );

        return back()->with('sukses', 'Bukti pembayaran ditolak dan klien diberi tahu.');
    }
}
