<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use App\Services\KalenderService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function __construct(protected KalenderService $kalender, protected WhatsAppService $wa) {}

    public function index()
    {
        return view('admin.pengaturan.index', [
            'nilai' => Pengaturan::pluck('nilai', 'kunci'),
            'waAktif' => $this->wa->terkonfigurasi(),
            'nomorWa' => config('services.nabila.nomor_wa'),
        ]);
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'kuota_harian' => ['required', 'integer', 'min:1', 'max:20'],
            'menit_kunci_slot' => ['required', 'integer', 'min:5', 'max:1440'],
            'dp_persen' => ['required', 'integer', 'min:10', 'max:100'],
            'jam_buka' => ['required', 'date_format:H:i'],
            'jam_tutup' => ['required', 'date_format:H:i', 'after:jam_buka'],
            'rekening' => ['nullable', 'string', 'max:150'],
            'pesan_otomatis' => ['nullable', 'boolean'],
        ]);

        foreach (['kuota_harian', 'menit_kunci_slot', 'dp_persen', 'jam_buka', 'jam_tutup', 'rekening'] as $kunci) {
            Pengaturan::simpan($kunci, $data[$kunci] ?? '');
        }

        Pengaturan::simpan('pesan_otomatis', $request->boolean('pesan_otomatis') ? 1 : 0);


        return back()->with('sukses', 'Pengaturan sistem disimpan.');
    }
}
