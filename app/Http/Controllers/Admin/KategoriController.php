<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriLayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index()
    {
        return view('admin.kategori.index', [
            'daftar' => KategoriLayanan::withCount(['paket', 'portofolio'])->orderBy('urutan')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:60', 'unique:kategori_layanan,nama'],
            'deskripsi' => ['nullable', 'string', 'max:300'],
            'urutan' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = Str::slug($data['nama']);
        if (KategoriLayanan::where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(4));
        }

        $data['slug'] = $slug;
        $data['urutan'] = $data['urutan'] ?? 0;
        KategoriLayanan::create($data);

        return back()->with('sukses', 'Kategori ditambahkan.');
    }

    public function update(Request $request, KategoriLayanan $kategori)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:60', 'unique:kategori_layanan,nama,'.$kategori->id],
            'deskripsi' => ['nullable', 'string', 'max:300'],
            'urutan' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = Str::slug($data['nama']);
        if (KategoriLayanan::where('slug', $slug)->where('id', '!=', $kategori->id)->exists()) {
            $slug .= '-'.$kategori->id;
        }

        $data['slug'] = $slug;
        $data['urutan'] = $data['urutan'] ?? 0;
        $kategori->update($data);

        return back()->with('sukses', 'Kategori diperbarui.');
    }

    public function destroy(KategoriLayanan $kategori)
    {
        if ($kategori->paket()->exists() || $kategori->portofolio()->exists()) {
            return back()->withErrors(['kategori' => 'Kategori masih digunakan oleh paket layanan atau portofolio.']);
        }

        $kategori->delete();

        return back()->with('sukses', 'Kategori dihapus.');
    }
}
