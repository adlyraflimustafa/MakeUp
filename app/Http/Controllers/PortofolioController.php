<?php

namespace App\Http\Controllers;

use App\Models\KategoriLayanan;
use App\Models\PenataRias;
use App\Models\Portofolio;

class PortofolioController extends Controller
{
    public function index()
    {
        $kategoriId = request('kategori');

        return view('user.portfolio.index', [
            'kategori' => KategoriLayanan::orderBy('urutan')->get(),
            'daftar' => Portofolio::with(['kategori', 'penataRias'])
                ->where('tampil', true)
                ->when($kategoriId, fn ($q) => $q->where('kategori_id', $kategoriId))
                ->latest()
                ->paginate(12)
                ->withQueryString(),
            'kategoriTerpilih' => $kategoriId,
            'penata' => PenataRias::where('aktif', true)->get(),
        ]);
    }
}
