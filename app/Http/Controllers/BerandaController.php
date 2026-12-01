<?php

namespace App\Http\Controllers;

use App\Models\KategoriLayanan;
use App\Models\LayananTambahan;
use App\Models\PaketLayanan;
use App\Models\Portofolio;
use App\Models\Ulasan;
use App\Services\KalenderService;

class BerandaController extends Controller
{
    public function __construct(protected KalenderService $kalender) {}

    public function index()
    {
        return view('user.home.index', [
            'kategori' => KategoriLayanan::with(['paket' => fn ($q) => $q->where('aktif', true)])->orderBy('urutan')->get(),
            'paketUnggulan' => PaketLayanan::with('kategori')->where('aktif', true)->orderBy('urutan')->take(6)->get(),
            'portofolio' => Portofolio::with('kategori')->where('tampil', true)->latest()->take(8)->get(),
            'ulasan' => Ulasan::where('tampil', true)->latest()->take(6)->get(),
            'sisaKuotaHariIni' => $this->kalender->sisaKuota(now()->addDay()),
        ]);
    }

    public function katalog()
    {
        $kategoriId = request('kategori');

        return view('user.services.katalog', [
            'kategori' => KategoriLayanan::orderBy('urutan')->get(),
            'paket' => PaketLayanan::with('kategori')
                ->where('aktif', true)
                ->when($kategoriId, fn ($q) => $q->where('kategori_id', $kategoriId))
                ->orderBy('urutan')
                ->get(),
            'kategoriTerpilih' => $kategoriId,
            'layananTambahan' => LayananTambahan::where('aktif', true)->orderBy('harga', 'desc')->get(),
        ]);
    }

    public function detailPaket(PaketLayanan $paket)
    {
        abort_unless($paket->aktif, 404);

        return view('user.services.detail', [
            'paket' => $paket->load('kategori'),
            'saranTanggal' => $this->kalender->saranTanggal(5),
            'serupa' => PaketLayanan::with('kategori')
                ->where('aktif', true)
                ->where('kategori_id', $paket->kategori_id)
                ->whereKeyNot($paket->id)
                ->take(3)
                ->get(),
        ]);
    }

    public function tentang()
    {
        return view('user.home.tentang', [
            'portofolio' => Portofolio::where('tampil', true)->where('unggulan', true)->take(6)->get(),
        ]);
    }
}
