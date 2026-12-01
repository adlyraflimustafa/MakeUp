<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPemesanan;
use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\PenataRias;
use App\Services\KalenderService;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PemesananController extends Controller
{
    protected array $transisi = [
        'menunggu_pembayaran' => ['dibatalkan', 'kedaluwarsa'],
        'menunggu_verifikasi' => ['dibatalkan'],
        'terverifikasi' => ['dijadwalkan_ulang', 'dibatalkan'],
        'penata_rias_ditugaskan' => ['acara_berlangsung', 'dijadwalkan_ulang', 'dibatalkan'],
        'acara_berlangsung' => ['acara_selesai'],
        'acara_selesai' => ['selesai'],
        'lunas' => ['selesai'],
        'selesai' => [],
        'dijadwalkan_ulang' => ['dibatalkan'],
        'kedaluwarsa' => [],
        'dibatalkan' => [],
    ];

    public function index(Request $request)
    {
        $query = Pemesanan::with(['klien', 'paket', 'penataRias']);

        if ($status = $request->input('status')) {
            abort_unless(StatusPemesanan::tryFrom($status), 404);
            $query->where('status', $status);
        }
        if ($cari = $request->input('cari')) {
            $query->where(function ($q) use ($cari) {
                $q->where('kode_booking', 'like', "%{$cari}%")
                    ->orWhereHas('klien', fn ($k) => $k->where('nama', 'like', "%{$cari}%")->orWhere('no_hp', 'like', "%{$cari}%"));
            });
        }
        if ($request->filled('dari') && $request->filled('sampai')) {
            $rentang = $request->validate([
                'dari' => ['required', 'date'],
                'sampai' => ['required', 'date', 'after_or_equal:dari'],
            ]);
            $query->whereBetween('tanggal_acara', [$rentang['dari'], $rentang['sampai']]);
        }

        return view('admin.pemesanan.index', [
            'daftar' => $query->orderByDesc('tanggal_acara')->paginate(15)->withQueryString(),
            'statusSemua' => StatusPemesanan::cases(),
            'filter' => $request->only(['status', 'cari', 'dari', 'sampai']),
        ]);
    }

    public function show(Pemesanan $pemesanan)
    {
        $pemesanan->load(['klien', 'paket', 'penataRias', 'layananTambahan.layanan', 'pembayaran', 'riwayat', 'ulasan']);

        return view('admin.pemesanan.show', [
            'pemesanan' => $pemesanan,
            'pilihanStatus' => collect($this->transisi[$pemesanan->status->value] ?? [])
                ->map(fn ($s) => StatusPemesanan::from($s)),
            'penata' => PenataRias::where('aktif', true)->get(),
        ]);
    }

    public function ubahStatus(Request $request, Pemesanan $pemesanan, WhatsAppService $wa)
    {
        $data = $request->validate([
            'status' => ['required', 'string'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $baru = StatusPemesanan::tryFrom($data['status']);
        abort_unless($baru, 422, 'Status pemesanan tidak dikenal.');

        $pemesanan = DB::transaction(function () use ($pemesanan, $baru, $data) {
            $terkunci = Pemesanan::whereKey($pemesanan->id)->lockForUpdate()->firstOrFail();
            abort_unless(
                in_array($baru->value, $this->transisi[$terkunci->status->value] ?? [], true),
                422,
                'Perubahan status ini tidak diizinkan. Pembayaran dan penugasan harus diproses melalui menu masing-masing.'
            );

            $terkunci->ubahStatus($baru, 'admin', $data['keterangan'] ?? null);

            if (in_array($baru, [StatusPemesanan::Dibatalkan, StatusPemesanan::Kedaluwarsa], true)) {
                $terkunci->pembayaran()
                    ->where('status', 'menunggu_verifikasi')
                    ->update([
                        'status' => 'ditolak',
                        'catatan_admin' => 'Pemesanan dibatalkan atau kedaluwarsa sebelum pembayaran diverifikasi.',
                    ]);
            }

            if (! $baru->mengunciSlot()) {
                $terkunci->update(['slot_dikunci_sampai' => null]);
            }

            return $terkunci->fresh(['klien', 'paket', 'penataRias']);
        });

        if (in_array($baru, [StatusPemesanan::Dibatalkan, StatusPemesanan::DijadwalkanUlang], true)) {
            $wa->kirim($pemesanan->klien->no_hp, $wa->pesanStatusBaru($pemesanan), $pemesanan);
        }

        return back()->with('sukses', 'Status pemesanan diperbarui menjadi '.$baru->label().'.');
    }

    public function ubahJadwal(Request $request, Pemesanan $pemesanan, KalenderService $kalender, WhatsAppService $wa)
    {
        abort_unless($pemesanan->status->mengunciSlot(), 422, 'Jadwal hanya dapat dipindahkan untuk pemesanan yang masih aktif.');
        abort_if(
            $pemesanan->status === StatusPemesanan::MenungguPembayaran
            && $pemesanan->slot_dikunci_sampai
            && $pemesanan->slot_dikunci_sampai->isPast(),
            422,
            'Waktu penguncian slot telah habis. Pemesanan tidak dapat dipindahkan.'
        );

        $data = $request->validate([
            'tanggal_acara' => ['required', 'date', 'after_or_equal:today'],
            'jam_acara' => ['required', 'date_format:H:i'],
            'alasan' => ['nullable', 'string', 'max:200'],
        ]);

        $pemesanan->loadMissing('paket');
        $tanggal = Carbon::parse($data['tanggal_acara']);
        $jamTersedia = $kalender->jamTersedia($tanggal, (int) $pemesanan->durasi_menit, $pemesanan->id, (int) $pemesanan->paket->kapasitas_per_slot, $pemesanan->penata_rias_id);

        if (! in_array($data['jam_acara'], $jamTersedia, true)) {
            return back()->withErrors(['jam_acara' => 'Slot tersebut tidak tersedia. Jam yang mungkin: '.(implode(', ', array_slice($jamTersedia, 0, 6)) ?: 'tidak ada')]);
        }

        $pemesanan = DB::transaction(function () use ($pemesanan, $tanggal, $data, $kalender) {
            $terkunci = Pemesanan::whereKey($pemesanan->id)->lockForUpdate()->firstOrFail();
            abort_unless($terkunci->status->mengunciSlot(), 422, 'Status pemesanan sudah berubah.');
            $terkunci->loadMissing('paket');

            $slotTerbaru = $kalender->jamTersedia($tanggal, (int) $terkunci->durasi_menit, $terkunci->id, (int) $terkunci->paket->kapasitas_per_slot, $terkunci->penata_rias_id);
            abort_unless(in_array($data['jam_acara'], $slotTerbaru, true), 422, 'Slot baru saja terisi. Silakan pilih jam lain.');

            $lama = $terkunci->tanggal_acara->translatedFormat('d M Y').' '.substr($terkunci->jam_acara, 0, 5);
            $jadwalBerubah = $terkunci->tanggal_acara->toDateString() !== $tanggal->toDateString()
                || substr($terkunci->jam_acara, 0, 5) !== $data['jam_acara'];

            $perubahan = [
                'tanggal_acara' => $tanggal->toDateString(),
                'jam_acara' => $data['jam_acara'],
            ];


            $terkunci->update($perubahan);
            $terkunci->riwayat()->create([
                'status_lama' => $terkunci->status->value,
                'status_baru' => $terkunci->status->value,
                'oleh' => 'admin',
                'keterangan' => 'Jadwal dipindahkan dari '.$lama.' ke '.$tanggal->translatedFormat('d M Y').' '.$data['jam_acara'].'. '.($data['alasan'] ?? ''),
            ]);

            return $terkunci->fresh(['klien', 'paket', 'penataRias']);
        });

        $wa->kirim($pemesanan->klien->no_hp, "Jadwal acara Anda (*{$pemesanan->kode_booking}*) dipindahkan ke {$tanggal->translatedFormat('l, d F Y')} pukul {$data['jam_acara']} WIB.", $pemesanan);

        return back()->with('sukses', 'Jadwal pemesanan berhasil dipindahkan.');
    }
}
