<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriLayanan;
use App\Models\PaketLayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PaketController extends Controller
{
    public function index()
    {
        return view('admin.paket.index', [
            'daftar' => PaketLayanan::with('kategori')->orderBy('urutan')->paginate(15),
        ]);
    }

    public function create()
    {
        return view('admin.paket.form', [
            'paket' => new PaketLayanan(['aktif' => true, 'home_service' => true, 'durasi_menit' => 120, 'kapasitas_per_slot' => 1]),
            'kategori' => KategoriLayanan::orderBy('urutan')->get(),
        ]);
    }

    public function store(Request $request)
    {
        PaketLayanan::create($this->data($request));

        return redirect()->route('admin.paket.index')->with('sukses', 'Paket layanan ditambahkan.');
    }

    public function edit(PaketLayanan $paket)
    {
        return view('admin.paket.form', [
            'paket' => $paket,
            'kategori' => KategoriLayanan::orderBy('urutan')->get(),
        ]);
    }

    public function update(Request $request, PaketLayanan $paket)
    {
        $data = $this->data($request, $paket);
        $gambarLama = $paket->gambar;
        $paket->update($data);

        if (! empty($data['gambar']) && $gambarLama && $gambarLama !== $data['gambar']
            && ! str_starts_with($gambarLama, 'img/') && Storage::disk('public')->exists($gambarLama)) {
            Storage::disk('public')->delete($gambarLama);
        }

        return redirect()->route('admin.paket.index')->with('sukses', 'Paket layanan diperbarui.');
    }

    public function destroy(PaketLayanan $paket)
    {
        if ($paket->pemesanan()->exists()) {
            return back()->withErrors(['paket' => 'Paket tidak dapat dihapus karena sudah memiliki pemesanan. Nonaktifkan saja.']);
        }

        if ($paket->gambar && Storage::disk('public')->exists($paket->gambar) && ! str_starts_with($paket->gambar, 'img/')) {
            Storage::disk('public')->delete($paket->gambar);
        }
        $paket->delete();

        return back()->with('sukses', 'Paket layanan dihapus.');
    }

    protected function data(Request $request, ?PaketLayanan $paket = null): array
    {
        $data = $request->validate([
            'kategori_id' => ['required', 'exists:kategori_layanan,id'],
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:600'],
            'harga' => ['required', 'numeric', 'min:0'],
            'durasi_menit' => ['required', 'integer', 'min:30', 'max:600'],
            'kapasitas_per_slot' => ['required', 'integer', 'min:1', 'max:20'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'gambar_file' => ['nullable', 'image', 'max:3072'],
            'aktif' => ['nullable', 'boolean'],
            'home_service' => ['nullable', 'boolean'],
        ]);

        $data['aktif'] = $request->boolean('aktif');
        $data['home_service'] = $request->boolean('home_service');
        $data['urutan'] = $data['urutan'] ?? 0;
        $data['slug'] = Str::slug($data['nama']).($paket && $paket->exists ? '-'.$paket->id : '-'.Str::lower(Str::random(4)));

        if ($request->hasFile('gambar_file')) {
            $data['gambar'] = $request->file('gambar_file')->store('paket', 'public');
        }
        unset($data['gambar_file']);

        return $data;
    }
}
