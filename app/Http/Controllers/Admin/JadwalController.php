<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPemesanan;
use App\Http\Controllers\Controller;
use App\Models\BlokirJadwal;
use App\Models\Pemesanan;
use App\Models\Pengaturan;
use App\Services\KalenderService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function __construct(protected KalenderService $kalender) {}

    public function index(Request $request)
    {
        $rentang = $request->validate([
            'bulan' => ['nullable', 'integer', 'min:1', 'max:12'],
            'tahun' => ['nullable', 'integer', 'min:2020', 'max:2100'],
        ]);
        $bulan = (int) ($rentang['bulan'] ?? now()->month);
        $tahun = (int) ($rentang['tahun'] ?? now()->year);
        $kalender = $this->kalender->ringkasanBulan($tahun, $bulan);

        $pemesanan = Pemesanan::with(['klien', 'paket'])
            ->whereBetween('tanggal_acara', [
                Carbon::create($tahun, $bulan, 1)->toDateString(),
                Carbon::create($tahun, $bulan, 1)->endOfMonth()->toDateString(),
            ])
            ->whereNotIn('status', [StatusPemesanan::Dibatalkan, StatusPemesanan::Kedaluwarsa])
            ->orderBy('tanggal_acara')->orderBy('jam_acara')
            ->get()
            ->groupBy(fn ($p) => $p->tanggal_acara->toDateString());

        $awal = Carbon::create($tahun, $bulan, 1);

        return view('admin.jadwal.index', [
            'kalender' => $kalender,
            'pemesanan' => $pemesanan,
            'awal' => $awal,
            'bulanSebelum' => $awal->copy()->subMonth(),
            'bulanSesudah' => $awal->copy()->addMonth(),
            'blokir' => BlokirJadwal::whereBetween('tanggal', [$awal->toDateString(), $awal->copy()->endOfMonth()->toDateString()])->orderBy('tanggal')->get(),
            'kuotaHarian' => $this->kalender->kuotaHarian(),
            'menitKunci' => $this->kalender->menitKunciSlot(),
            'dpPersen' => $this->kalender->dpPersen(),
        ]);
    }

    public function simpanBlokir(Request $request)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['nullable', 'date_format:H:i'],
            'jam_selesai' => ['nullable', 'date_format:H:i', 'after:jam_mulai'],
            'alasan' => ['nullable', 'string', 'max:150'],
        ]);

        if (filled($data['jam_mulai']) !== filled($data['jam_selesai'])) {
            return back()->withInput()->withErrors(['jam_selesai' => 'Isi jam mulai dan jam selesai sekaligus, atau kosongkan keduanya untuk memblokir satu hari penuh.']);
        }

        if (empty($data['jam_mulai'])) {
            $data['jam_selesai'] = null;
        }

        BlokirJadwal::create($data);

        return back()->with('sukses', 'Tanggal berhasil diblokir.');
    }

    public function hapusBlokir(BlokirJadwal $blokir)
    {
        $blokir->delete();

        return back()->with('sukses', 'Blokir jadwal dibuka kembali.');
    }

    public function simpanPengaturan(Request $request)
    {
        $data = $request->validate([
            'kuota_harian' => ['required', 'integer', 'min:1', 'max:20'],
            'menit_kunci_slot' => ['required', 'integer', 'min:5', 'max:1440'],
            'dp_persen' => ['required', 'integer', 'min:10', 'max:100'],
            'rekening' => ['nullable', 'string', 'max:150'],
        ]);

        foreach ($data as $kunci => $nilai) {
            Pengaturan::simpan($kunci, $nilai);
        }

        return back()->with('sukses', 'Pengaturan kalender disimpan.');
    }
}
