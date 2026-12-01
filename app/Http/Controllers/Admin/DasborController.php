<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPemesanan;
use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\PenataRias;
use App\Services\KalenderService;
use Carbon\Carbon;

class DasborController extends Controller
{
    public function __construct(protected KalenderService $kalender) {}

    public function index()
    {
        $bulanIni = now()->startOfMonth();
        $tidakAktif = [StatusPemesanan::Dibatalkan, StatusPemesanan::Kedaluwarsa];

        $acaraHariIni = Pemesanan::with(['klien', 'paket', 'penataRias'])
            ->whereDate('tanggal_acara', today())
            ->whereNotIn('status', $tidakAktif)
            ->orderBy('jam_acara')->get();

        // Inti kegunaan dasbor: apa yang menunggu tindakan admin.
        $perluTindakan = [
            'verifikasi' => Pembayaran::where('status', 'menunggu_verifikasi')->count(),
            'tanpa_penata' => Pemesanan::where('status', StatusPemesanan::Terverifikasi)->count(),
            'segera_kedaluwarsa' => Pemesanan::where('status', StatusPemesanan::MenungguPembayaran)
                ->whereNotNull('slot_dikunci_sampai')
                ->whereBetween('slot_dikunci_sampai', [now(), now()->endOfDay()])->count(),
        ];

        $statistik = [
            'acara_hari_ini' => $acaraHariIni->count(),
            'sisa_kuota' => $this->kalender->sisaKuota(today()),
            'kuota' => $this->kalender->kuotaHarian(),
            'bulan_ini' => Pemesanan::where('created_at', '>=', $bulanIni)->count(),
            'bulan_lalu' => Pemesanan::whereBetween('created_at', [
                $bulanIni->copy()->subMonth(), $bulanIni->copy()->subSecond(),
            ])->count(),
            'pendapatan_bulan' => (float) Pembayaran::where('status', 'terverifikasi')
                ->where('diverifikasi_pada', '>=', $bulanIni)->sum('jumlah'),
        ];

        $mendatang = Pemesanan::with(['klien', 'paket', 'penataRias'])
            ->whereDate('tanggal_acara', '>', today())
            ->whereNotIn('status', $tidakAktif)
            ->orderBy('tanggal_acara')->orderBy('jam_acara')
            ->take(4)->get();

        // Hanya status yang benar-benar ada, agar tidak dipenuhi angka nol.
        $perStatus = Pemesanan::selectRaw('status, count(*) as jumlah')
            ->groupBy('status')->pluck('jumlah', 'status')
            ->map(fn ($j) => (int) $j)->sortDesc();

        $bulan = $this->kalender->ringkasanBulan(now()->year, now()->month);
        $pemesananBulan = Pemesanan::with('klien')
            ->whereBetween('tanggal_acara', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->whereNotIn('status', $tidakAktif)
            ->get()->groupBy(fn ($p) => $p->tanggal_acara->toDateString());

        // Satu query untuk 14 hari, bukan 14 query.
        $hitungan = Pemesanan::where('created_at', '>=', Carbon::today()->subDays(13)->startOfDay())
            ->get(['created_at', 'total'])
            ->groupBy(fn ($p) => $p->created_at->toDateString());

        $tren = [];
        for ($i = 13; $i >= 0; $i--) {
            $tgl = Carbon::today()->subDays($i);
            $grup = $hitungan[$tgl->toDateString()] ?? collect();
            $tren[] = [
                'label' => $tgl->translatedFormat('D'),
                'tanggal' => $tgl->format('d/m'),
                'jumlah' => $grup->count(),
                'nilai' => (float) $grup->sum('total'),
            ];
        }

        return view('admin.dasbor', [
            'statistik' => $statistik,
            'acaraHariIni' => $acaraHariIni,
            'perluTindakan' => $perluTindakan,
            'mendatang' => $mendatang,
            'perStatus' => $perStatus,
            'totalPemesanan' => $perStatus->sum(),
            'tren' => $tren,
            'maks' => max(1, collect($tren)->max('jumlah')),
            'bulan' => $bulan,
            'pemesananBulan' => $pemesananBulan,
            'jumlahPenata' => PenataRias::where('aktif', true)->count(),
        ]);
    }
}
