<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->input('tampil', 'menunggu');
        abort_unless(in_array($filter, ['menunggu', 'tampil', 'semua'], true), 404);

        return view('admin.ulasan.index', [
            'daftar' => Ulasan::with(['pemesanan.klien', 'pemesanan.paket', 'pemesanan.penataRias'])
                ->when($filter === 'menunggu', fn ($q) => $q->where('tampil', false))
                ->when($filter === 'tampil', fn ($q) => $q->where('tampil', true))
                ->latest()->paginate(15)->withQueryString(),
            'filter' => $filter,
            'rata' => round((float) Ulasan::where('tampil', true)->avg('rating'), 1),
        ]);
    }

    public function moderasi(Request $request, Ulasan $ulasan)
    {
        $request->validate(['tampil' => ['required', 'boolean']]);
        $ulasan->update(['tampil' => $request->boolean('tampil')]);

        return back()->with('sukses', $ulasan->tampil ? 'Ulasan ditampilkan di website.' : 'Ulasan disembunyikan.');
    }

    public function destroy(Ulasan $ulasan)
    {
        $ulasan->delete();

        return back()->with('sukses', 'Ulasan dihapus.');
    }
}
