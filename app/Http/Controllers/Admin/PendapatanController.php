<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/** Rekap pendapatan dari bukti pembayaran yang sudah diverifikasi. */
class PendapatanController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->integer('tahun', now()->year);

        $perBulan = [];
        $total = 0;
        for ($b = 1; $b <= 12; $b++) {
            $jumlah = (float) Pembayaran::where('status', 'terverifikasi')
                ->whereYear('diverifikasi_pada', $tahun)
                ->whereMonth('diverifikasi_pada', $b)
                ->sum('jumlah');
            $perBulan[] = ['bulan' => Carbon::create($tahun, $b, 1)->translatedFormat('M'), 'jumlah' => $jumlah];
            $total += $jumlah;
        }
        $maks = max(1, collect($perBulan)->max('jumlah'));

        return view('admin.pendapatan.index', [
            'tahun' => $tahun,
            'perBulan' => $perBulan,
            'maks' => $maks,
            'total' => $total,
            'perJenis' => Pembayaran::where('status', 'terverifikasi')->whereYear('diverifikasi_pada', $tahun)
                ->selectRaw('jenis, count(*) as jumlah, sum(jumlah) as nilai')->groupBy('jenis')->get(),
            'belumLunas' => Pemesanan::with(['klien', 'paket'])
                ->whereIn('status', ['terverifikasi', 'penata_rias_ditugaskan', 'acara_selesai'])
                ->whereColumn('dp_dibayar', '<', 'total')
                ->orderBy('tanggal_acara')->take(10)->get(),
        ]);
    }
}
