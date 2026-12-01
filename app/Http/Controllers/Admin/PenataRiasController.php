<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PenataRias;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PenataRiasController extends Controller
{
    public function index()
    {
        return view('admin.penata-rias.index', [
            'daftar' => PenataRias::withCount(['pemesanan' => fn ($q) => $q->whereIn('status', ['terverifikasi', 'penata_rias_ditugaskan', 'acara_selesai', 'lunas', 'selesai'])])
                ->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        PenataRias::create($this->data($request, true));

        return back()->with('sukses', 'Penata rias ditambahkan.');
    }

    public function update(Request $request, PenataRias $penataRias)
    {
        $data = $this->data($request, false);
        $data['aktif'] = in_array($request->input('aktif'), [true, 1, '1', 'on', 'yes'], true);
        $fotoLama = $penataRias->foto;
        $penataRias->update($data);

        if (! empty($data['foto']) && $fotoLama && $fotoLama !== $data['foto']
            && ! str_starts_with($fotoLama, 'img/') && Storage::disk('public')->exists($fotoLama)) {
            Storage::disk('public')->delete($fotoLama);
        }

        return back()->with('sukses', 'Data penata rias diperbarui.');
    }

    public function destroy(PenataRias $penataRias)
    {
        $penataRias->update(['aktif' => false]);

        return back()->with('sukses', 'Penata rias dinonaktifkan (data pemesanan lama tetap tersimpan).');
    }

    protected function data(Request $request, bool $defaultAktif): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:80'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'spesialisasi' => ['nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:400'],
            'foto_file' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['aktif'] = array_key_exists('aktif', $request->all()) ? $request->boolean('aktif') : $defaultAktif;

        if ($request->hasFile('foto_file')) {
            $data['foto'] = $request->file('foto_file')->store('penata-rias', 'public');
        }
        unset($data['foto_file']);

        return $data;
    }
}
