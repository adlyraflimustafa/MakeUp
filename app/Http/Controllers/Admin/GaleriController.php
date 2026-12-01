<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPemesanan;
use App\Http\Controllers\Controller;
use App\Models\KategoriLayanan;
use App\Models\Pemesanan;
use App\Models\Portofolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index()
    {
        return view('admin.galeri.index', [
            'pemesanan' => Pemesanan::with(['klien', 'paket.kategori'])
                ->whereIn('status', [StatusPemesanan::AcaraSelesai, StatusPemesanan::Lunas, StatusPemesanan::Selesai])
                ->latest('tanggal_acara')->paginate(12),
            'terbit' => Portofolio::with('pemesanan')->whereNotNull('pemesanan_id')->latest()->get(),
            'kategori' => KategoriLayanan::orderBy('urutan')->get(),
        ]);
    }

    public function simpan(Request $request, Pemesanan $pemesanan)
    {
        abort_unless(
            in_array($pemesanan->status, [StatusPemesanan::AcaraSelesai, StatusPemesanan::Lunas, StatusPemesanan::Selesai], true),
            422,
            'Dokumentasi hanya dapat ditambahkan untuk acara yang sudah selesai.'
        );

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:120'],
            'gambar_file' => ['required', 'image', 'max:4096'],
            'izin_klien' => ['required', 'accepted'],
        ]);

        $portofolio = Portofolio::firstOrNew(['pemesanan_id' => $pemesanan->id]);
        $pathBaru = $request->file('gambar_file')->store('portofolio', 'public');
        $gambarLama = $portofolio->gambar;

        $portofolio->fill([
            'kategori_id' => $pemesanan->paket->kategori_id,
            'penata_rias_id' => $pemesanan->penata_rias_id,
            'judul' => $data['judul'],
            'tema' => $pemesanan->paket->nama,
            'deskripsi' => 'Dokumentasi acara '.$pemesanan->tanggal_acara->translatedFormat('d F Y').'.',
            'gambar' => $pathBaru,
            'izin_klien' => true,
            'izin_diberikan_pada' => now(),
            'tampil' => false,
            'unggulan' => false,
        ])->save();

        if ($gambarLama && $gambarLama !== $pathBaru && Storage::disk('public')->exists($gambarLama)) {
            Storage::disk('public')->delete($gambarLama);
        }

        return back()->with('sukses', 'Foto ditambahkan ke portofolio. Bukti izin tersimpan dan foto menunggu peninjauan admin.');
    }

    public function tampilkan(Portofolio $portofolio)
    {
        abort_if($portofolio->pemesanan_id && ! $portofolio->izin_klien, 403, 'Foto pemesanan belum memiliki catatan izin klien.');

        $portofolio->update(['tampil' => ! $portofolio->tampil]);

        return back()->with('sukses', $portofolio->tampil ? 'Foto ditampilkan di portofolio publik.' : 'Foto disembunyikan dari portofolio.');
    }

    public function hapus(Portofolio $portofolio)
    {
        $gambar = $portofolio->gambar;
        $portofolio->delete();

        if ($gambar && Storage::disk('public')->exists($gambar) && ! str_starts_with($gambar, 'img/')) {
            Storage::disk('public')->delete($gambar);
        }

        return back()->with('sukses', 'Foto dihapus.');
    }
}
