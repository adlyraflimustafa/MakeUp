<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPemesanan;
use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\PenataRias;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Laporan kinerja operasional (pemesanan, paket, penata rias) untuk periode tertentu. */
class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->filled('dari') ? $request->date('dari') : now()->startOfMonth();
        $sampai = $request->filled('sampai') ? $request->date('sampai') : now()->endOfMonth();

        $dasar = Pemesanan::whereBetween('tanggal_acara', [$dari->toDateString(), $sampai->toDateString()]);

        $perPaket = (clone $dasar)->select('paket_id', DB::raw('count(*) as jumlah'), DB::raw('sum(total) as nilai'))
            ->groupBy('paket_id')->with('paket')->orderByDesc('jumlah')->get();

        $perPenata = PenataRias::withCount(['pemesanan' => fn ($q) => $q->whereBetween('tanggal_acara', [$dari->toDateString(), $sampai->toDateString()])
            ->whereNotIn('status', [StatusPemesanan::Dibatalkan, StatusPemesanan::Kedaluwarsa])])->get();

        return view('admin.laporan.index', [
            'dari' => $dari,
            'sampai' => $sampai,
            'totalPemesanan' => (clone $dasar)->whereNotIn('status', [StatusPemesanan::Dibatalkan, StatusPemesanan::Kedaluwarsa])->count(),
            'selesai' => (clone $dasar)->whereIn('status', [StatusPemesanan::Selesai, StatusPemesanan::Lunas])->count(),
            'dibatalkan' => (clone $dasar)->whereIn('status', [StatusPemesanan::Dibatalkan, StatusPemesanan::Kedaluwarsa])->count(),
            'homeService' => (clone $dasar)->where('home_service', true)->count(),
            'perPaket' => $perPaket,
            'perPenata' => $perPenata,
            'perStatus' => (clone $dasar)->select('status', DB::raw('count(*) as jumlah'))->groupBy('status')->get(),
            'daftar' => (clone $dasar)->with(['klien', 'paket', 'penataRias'])->orderBy('tanggal_acara')->get(),
        ]);
    }
}
