<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPemesanan;
use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\PenataRias;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenugasanController extends Controller
{
    public function index(Request $request)
    {
        $aktif = [
            StatusPemesanan::Terverifikasi,
            StatusPemesanan::PenataRiasDitugaskan,
            StatusPemesanan::DijadwalkanUlang,
        ];
        $tanggal = $request->filled('tanggal') ? $request->input('tanggal') : null;

        return view('admin.penugasan.index', [
            'belumDitugaskan' => Pemesanan::with(['klien', 'paket'])
                ->whereIn('status', [StatusPemesanan::Terverifikasi, StatusPemesanan::DijadwalkanUlang])
                ->whereNull('penata_rias_id')
                ->when($tanggal, fn ($q) => $q->whereDate('tanggal_acara', $tanggal))
                ->orderBy('tanggal_acara')->get(),
            'sudahDitugaskan' => Pemesanan::with(['klien', 'paket', 'penataRias'])
                ->whereIn('status', [StatusPemesanan::PenataRiasDitugaskan, StatusPemesanan::DijadwalkanUlang])
                ->whereNotNull('penata_rias_id')
                ->when($tanggal, fn ($q) => $q->whereDate('tanggal_acara', $tanggal))
                ->orderBy('tanggal_acara')->get(),
            'penata' => PenataRias::where('aktif', true)
                ->withCount(['pemesanan' => fn ($q) => $q->whereIn('status', array_map(fn ($s) => $s->value, $aktif))])
                ->orderBy('nama')->get(),
            'tanggal' => $tanggal,
        ]);
    }

    public function tugaskan(Request $request, Pemesanan $pemesanan, WhatsAppService $wa)
    {
        $data = $request->validate([
            'penata_rias_id' => ['nullable', 'integer', 'exists:penata_rias,id'],
        ]);

        abort_unless(
            in_array($pemesanan->status, [
                StatusPemesanan::Terverifikasi,
                StatusPemesanan::PenataRiasDitugaskan,
                StatusPemesanan::DijadwalkanUlang,
            ], true),
            422,
            'Penugasan hanya dapat diubah untuk pemesanan yang sudah terverifikasi.'
        );

        $penataId = $data['penata_rias_id'] ?? null;
        $penata = $penataId ? PenataRias::where('aktif', true)->findOrFail($penataId) : null;

        if ($penata) {
            $mulaiBaru = Carbon::parse($pemesanan->tanggal_acara->toDateString().' '.$pemesanan->jam_acara);
            $selesaiBaru = $mulaiBaru->copy()->addMinutes((int) $pemesanan->durasi_menit);

            $bentrok = Pemesanan::where('penata_rias_id', $penata->id)
                ->where('id', '!=', $pemesanan->id)
                ->whereDate('tanggal_acara', $pemesanan->tanggal_acara)
                ->whereIn('status', array_map(fn ($s) => $s->value, [
                    StatusPemesanan::Terverifikasi,
                    StatusPemesanan::PenataRiasDitugaskan,
                    StatusPemesanan::AcaraBerlangsung,
                    StatusPemesanan::DijadwalkanUlang,
                ]))
                ->get()
                ->contains(function (Pemesanan $lain) use ($mulaiBaru, $selesaiBaru) {
                    $mulaiLain = Carbon::parse($lain->tanggal_acara->toDateString().' '.$lain->jam_acara);
                    $selesaiLain = $mulaiLain->copy()->addMinutes((int) $lain->durasi_menit);

                    return $mulaiBaru->lt($selesaiLain) && $selesaiBaru->gt($mulaiLain);
                });

            abort_if($bentrok, 422, 'Penata rias sudah memiliki acara pada jam yang bertumpang tindih.');
        }

        DB::transaction(function () use ($pemesanan, $penataId) {
            $pemesanan = Pemesanan::whereKey($pemesanan->id)->lockForUpdate()->firstOrFail();
            $pemesanan->update(['penata_rias_id' => $penataId]);

            if ($penataId && in_array($pemesanan->status, [StatusPemesanan::Terverifikasi, StatusPemesanan::DijadwalkanUlang], true)) {
                $pemesanan->ubahStatus(StatusPemesanan::PenataRiasDitugaskan, 'admin', 'Penata rias ditugaskan.');
            } elseif (! $penataId && $pemesanan->status === StatusPemesanan::PenataRiasDitugaskan) {
                $pemesanan->ubahStatus(StatusPemesanan::Terverifikasi, 'admin', 'Penugasan penata rias dilepas.');
            }
        });

        $pemesanan->refresh()->load(['klien', 'penataRias']);
        if ($pemesanan->penata_rias_id) {
            $wa->kirim(
                $pemesanan->klien->no_hp,
                "Penata rias untuk {$pemesanan->kode_booking} telah ditunjuk: *{$pemesanan->penataRias->nama}*. Sampai jumpa pada ".$pemesanan->tanggal_acara->translatedFormat('d F Y').'.',
                $pemesanan
            );
        }

        return back()->with('sukses', 'Penugasan disimpan.');
    }
}
