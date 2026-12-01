<?php

namespace App\Http\Controllers;

use App\Enums\StatusPemesanan;
use App\Models\Pemesanan;
use App\Models\Ulasan;
use App\Services\KodeBookingService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StatusController extends Controller
{
    public function __construct(protected WhatsAppService $wa) {}

    public function form()
    {
        return view('user.status.form');
    }

    public function cari(Request $request)
    {
        $data = $request->validate([
            'kode_booking' => ['required', 'string', 'max:20'],
            'no_hp' => ['required', 'string', 'max:20'],
        ]);

        $kode = KodeBookingService::dinormalisasi($data['kode_booking']);
        $nomor = KodeBookingService::normalisasiNomor($data['no_hp']);

        $pemesanan = Pemesanan::where('kode_booking', $kode)
            ->whereHas('klien', fn ($q) => $q->where('no_hp', $nomor))
            ->first();

        if (! $pemesanan) {
            return back()->withInput()->withErrors([
                'kode_booking' => 'Kode booking dan nomor WhatsApp tidak cocok dengan data kami.',
            ]);
        }

        $request->session()->put('akses_status.'.$pemesanan->kode_booking, true);

        return redirect()->route('status.detail', ['kode' => $pemesanan->kode_booking]);
    }

    protected function cariTervalidasi(string $kode): Pemesanan
    {
        $kode = KodeBookingService::dinormalisasi($kode);
        abort_unless(session('akses_status.'.$kode) === true, 403, 'Silakan cocokkan kode booking dan nomor WhatsApp terlebih dahulu.');

        return Pemesanan::with(['paket.kategori', 'klien', 'penataRias', 'layananTambahan.layanan', 'pembayaran', 'riwayat', 'ulasan'])
            ->where('kode_booking', $kode)
            ->firstOrFail();
    }

    public function detail(string $kode)
    {
        $pemesanan = $this->cariTervalidasi($kode);
        $pesanVerifikasi = implode("\n", [
            'Halo, saya sudah unggah bukti pembayaran.',
            'Kode Booking: '.$pemesanan->kode_booking,
            'Nama: '.$pemesanan->klien->nama,
        ]);

        return view('user.status.detail', [
            'pemesanan' => $pemesanan,
            'tautanWa' => $this->wa->tautan(config('services.nabila.nomor_wa'), $pesanVerifikasi),
            'jumlahDp' => $pemesanan->jumlahDp(),
        ]);
    }

    public function unggahBukti(Request $request, string $kode)
    {
        $pemesanan = $this->cariTervalidasi($kode);

        $data = $request->validate([
            'jenis' => ['required', 'in:dp,pelunasan'],
            'jumlah' => ['required', 'numeric', 'min:1000'],
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        ]);

        $totalTerverifikasi = (float) $pemesanan->pembayaran()
            ->where('status', 'terverifikasi')
            ->sum('jumlah');
        $sisaTagihan = max(0, (float) $pemesanan->total - $totalTerverifikasi);
        $jumlah = (float) $data['jumlah'];

        if ($jumlah > $sisaTagihan) {
            return back()->withInput()->withErrors(['jumlah' => 'Nominal tidak boleh melebihi sisa tagihan Rp '.number_format($sisaTagihan, 0, ',', '.').'.']);
        }

        if ($data['jenis'] === 'dp') {
            abort_unless($pemesanan->status === StatusPemesanan::MenungguPembayaran, 403, 'DP hanya dapat dibayarkan saat pemesanan menunggu pembayaran.');
            $dpKurang = max(0, $pemesanan->jumlahDp() - $totalTerverifikasi);
            if ($jumlah < $dpKurang) {
                return back()->withInput()->withErrors(['jumlah' => 'Minimal DP yang perlu dibayar adalah Rp '.number_format($dpKurang, 0, ',', '.').'.']);
            }
        } else {
            $statusPelunasan = [
                StatusPemesanan::Terverifikasi,
                StatusPemesanan::PenataRiasDitugaskan,
                StatusPemesanan::AcaraBerlangsung,
                StatusPemesanan::AcaraSelesai,
            ];
            abort_unless(in_array($pemesanan->status, $statusPelunasan, true), 403, 'Pelunasan hanya dapat dilakukan setelah DP terverifikasi.');
            abort_unless($totalTerverifikasi >= $pemesanan->jumlahDp(), 403, 'DP harus diverifikasi sebelum pelunasan.');
            abort_if($sisaTagihan <= 0, 403, 'Tagihan pemesanan sudah lunas.');
        }

        $adaPendingSejenis = $pemesanan->pembayaran()
            ->where('jenis', $data['jenis'])
            ->where('status', 'menunggu_verifikasi')
            ->exists();
        if ($adaPendingSejenis) {
            return back()->withErrors(['bukti' => 'Bukti pembayaran untuk jenis ini masih menunggu verifikasi admin.']);
        }

        $path = $request->file('bukti')->store('bukti-pembayaran', 'public');

        try {
            DB::transaction(function () use ($pemesanan, $data, $jumlah, $path) {
                $pemesananTerkunci = Pemesanan::whereKey($pemesanan->id)->lockForUpdate()->firstOrFail();
                $pending = $pemesananTerkunci->pembayaran()->where('jenis', $data['jenis'])->where('status', 'menunggu_verifikasi')->exists();
                abort_if($pending, 409, 'Bukti pembayaran jenis ini sedang menunggu verifikasi.');

                $terverifikasi = (float) $pemesananTerkunci->pembayaran()->where('status', 'terverifikasi')->sum('jumlah');
                $sisa = max(0, (float) $pemesananTerkunci->total - $terverifikasi);
                abort_if($jumlah > $sisa, 422, 'Nominal pembayaran melebihi sisa tagihan.');

                if ($data['jenis'] === 'dp') {
                    abort_unless($pemesananTerkunci->status === StatusPemesanan::MenungguPembayaran, 403, 'Status pemesanan tidak lagi menerima DP.');
                    abort_if($pemesananTerkunci->slot_dikunci_sampai && $pemesananTerkunci->slot_dikunci_sampai->isPast(), 422, 'Waktu pembayaran DP telah habis. Silakan buat pemesanan baru.');
                    $minimal = max(0, $pemesananTerkunci->jumlahDp() - $terverifikasi);
                    abort_if($jumlah < $minimal, 422, 'Nominal DP berada di bawah jumlah minimum.');
                } else {
                    abort_unless($terverifikasi >= $pemesananTerkunci->jumlahDp(), 403, 'DP harus terverifikasi sebelum pelunasan.');
                    abort_if($sisa <= 0, 403, 'Tagihan sudah lunas.');
                }

                $pemesananTerkunci->pembayaran()->create([
                    'jenis' => $data['jenis'],
                    'jumlah' => $jumlah,
                    'bukti' => $path,
                    'status' => 'menunggu_verifikasi',
                ]);

                if ($data['jenis'] === 'dp') {
                    $pemesananTerkunci->update(['slot_dikunci_sampai' => null]);
                    $pemesananTerkunci->ubahStatus(StatusPemesanan::MenungguVerifikasi, 'klien', 'Bukti pembayaran DP diunggah; jadwal ditahan selama verifikasi.');
                }
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($path);
            throw $e;
        }

        $pemesanan->refresh();
        $this->wa->kirim($pemesanan->klien->no_hp, $this->wa->pesanBuktiDiterima($pemesanan, $jumlah), $pemesanan);

        return back()->with('sukses', 'Bukti pembayaran berhasil diunggah. Admin akan memverifikasi pembayaran Anda.');
    }

    public function kirimUlasan(Request $request, string $kode)
    {
        $pemesanan = $this->cariTervalidasi($kode);

        abort_unless(
            in_array($pemesanan->status, [StatusPemesanan::AcaraSelesai, StatusPemesanan::Lunas, StatusPemesanan::Selesai], true),
            403,
            'Ulasan dapat dikirim setelah acara selesai.'
        );

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'isi' => ['nullable', 'string', 'max:500'],
        ]);

        Ulasan::updateOrCreate(
            ['pemesanan_id' => $pemesanan->id],
            ['rating' => $data['rating'], 'isi' => $data['isi'] ?? null, 'tampil' => false]
        );

        return back()->with('sukses', 'Terima kasih! Ulasan Anda akan tampil setelah ditinjau admin.');
    }
}
