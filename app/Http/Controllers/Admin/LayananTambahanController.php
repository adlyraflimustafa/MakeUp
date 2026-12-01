<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LayananTambahan;
use Illuminate\Http\Request;

class LayananTambahanController extends Controller
{
    public function index()
    {
        return view('admin.layanan-tambahan.index', [
            'daftar' => LayananTambahan::withCount('pemesanan')->orderByDesc('aktif')->orderBy('nama')->paginate(15),
        ]);
    }

    public function store(Request $request)
    {
        LayananTambahan::create($this->data($request));

        return back()->with('sukses', 'Layanan tambahan berhasil ditambahkan.');
    }

    public function update(Request $request, LayananTambahan $layananTambahan)
    {
        $layananTambahan->update($this->data($request));

        return back()->with('sukses', 'Layanan tambahan berhasil diperbarui.');
    }

    public function destroy(LayananTambahan $layananTambahan)
    {
        if ($layananTambahan->pemesanan()->exists()) {
            $layananTambahan->update(['aktif' => false]);

            return back()->with('sukses', 'Layanan dinonaktifkan karena sudah digunakan pada riwayat pemesanan.');
        }

        $layananTambahan->delete();

        return back()->with('sukses', 'Layanan tambahan berhasil dihapus.');
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:400'],
            'harga' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'per_orang' => ['nullable', 'boolean'],
            'aktif' => ['nullable', 'boolean'],
        ]);
        $data['per_orang'] = $request->boolean('per_orang');
        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }
}
