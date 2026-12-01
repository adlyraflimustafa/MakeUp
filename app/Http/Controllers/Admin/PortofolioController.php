<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriLayanan;
use App\Models\PenataRias;
use App\Models\Portofolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortofolioController extends Controller
{
    public function index()
    {
        return view('admin.portfolio.index', [
            'daftar' => Portofolio::with(['kategori', 'penataRias'])->latest()->paginate(12),
            'kategori' => KategoriLayanan::orderBy('urutan')->get(),
            'penata' => PenataRias::where('aktif', true)->get(),
        ]);
    }

    public function create()
    {
        return redirect()->route('admin.portfolio.index');
    }

    public function store(Request $request)
    {
        Portofolio::create($this->data($request, true));

        return back()->with('sukses', 'Karya portofolio ditambahkan.');
    }

    public function show(Portofolio $portfolio)
    {
        return redirect()->route('admin.portfolio.index');
    }

    public function edit(Portofolio $portfolio)
    {
        return redirect()->route('admin.portfolio.index');
    }

    public function update(Request $request, Portofolio $portfolio)
    {
        if ($portfolio->pemesanan_id && $request->boolean('tampil') && ! $portfolio->izin_klien) {
            return back()->withErrors(['izin_klien' => 'Foto dari pemesanan tidak dapat dipublikasikan tanpa catatan izin klien.']);
        }

        $data = $this->data($request, false);
        $gambarLama = $portfolio->gambar;
        $portfolio->update($data);

        if (! empty($data['gambar']) && $gambarLama && $gambarLama !== $data['gambar']
            && ! str_starts_with($gambarLama, 'img/') && Storage::disk('public')->exists($gambarLama)) {
            Storage::disk('public')->delete($gambarLama);
        }

        return back()->with('sukses', 'Portofolio diperbarui.');
    }

    public function destroy(Portofolio $portfolio)
    {
        $gambar = $portfolio->gambar;
        $portfolio->delete();

        if ($gambar && ! str_starts_with($gambar, 'img/') && Storage::disk('public')->exists($gambar)) {
            Storage::disk('public')->delete($gambar);
        }

        return back()->with('sukses', 'Portofolio dihapus.');
    }

    protected function data(Request $request, bool $wajibGambar): array
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:120'],
            'kategori_id' => ['nullable', 'exists:kategori_layanan,id'],
            'penata_rias_id' => ['nullable', 'exists:penata_rias,id'],
            'tema' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:400'],
            'gambar_file' => [$wajibGambar ? 'required' : 'nullable', 'image', 'max:4096'],
        ]);

        $data['tampil'] = $request->boolean('tampil');
        $data['unggulan'] = $request->boolean('unggulan');

        if ($request->hasFile('gambar_file')) {
            $data['gambar'] = $request->file('gambar_file')->store('portofolio', 'public');
        }
        unset($data['gambar_file']);

        return $data;
    }
}
