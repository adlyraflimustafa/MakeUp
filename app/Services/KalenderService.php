<?php

namespace App\Services;

use App\Enums\StatusPemesanan;
use App\Models\BlokirJadwal;
use App\Models\PaketLayanan;
use App\Models\Pemesanan;
use App\Models\Pengaturan;
use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * Kalender master: satu sumber kebenaran ketersediaan slot.
 * Semua slot dihitung dari kuota harian, jam operasional, durasi paket,
 * jadwal yang diblokir, dan pemesanan yang masih mengunci slot.
 */
class KalenderService
{
    /** Konfigurasi jam operasional per hari (0=minggu ... 6=sabtu). */
    public function jamOperasional(): array
    {
        $jam = [
            'buka' => (string) Pengaturan::ambil('jam_buka', '08:00'),
            'tutup' => (string) Pengaturan::ambil('jam_tutup', '17:00'),
        ];

        return array_fill_keys(range(0, 6), $jam);
    }

    public function kuotaHarian(): int
    {
        return (int) Pengaturan::ambil('kuota_harian', 2);
    }

    public function menitKunciSlot(): int
    {
        return (int) Pengaturan::ambil('menit_kunci_slot', 60);
    }

    public function dpPersen(): int
    {
        return (int) Pengaturan::ambil('dp_persen', 30);
    }

    public function zonaTransport(): array
    {
        return [
            'Banda Aceh' => 0,
            'Aceh Besar' => 100000,
            'Pidie / Lhokseumawe' => 350000,
            'Luar kota (lainnya)' => 500000,
        ];
    }

    /** Apakah tanggal tutup (libur/blokir penuh atau di luar jam operasional). */
    public function tanggalDiblokir(CarbonInterface $tanggal): bool
    {
        return BlokirJadwal::whereDate('tanggal', $tanggal)
            ->whereNull('jam_mulai')
            ->exists();
    }

    public function slotTerpakai(CarbonInterface $tanggal, ?int $kecualiPemesananId = null): int
    {
        $this->lepasSlotKedaluwarsa();

        return Pemesanan::whereDate('tanggal_acara', $tanggal)
            ->when($kecualiPemesananId, fn ($q) => $q->where('id', '!=', $kecualiPemesananId))
            ->whereIn('status', collect(StatusPemesanan::cases())->filter->mengunciSlot()->map->value)
            ->where(function ($q) {
                $q->whereNull('slot_dikunci_sampai')
                    ->orWhere('slot_dikunci_sampai', '>', now());
            })
            ->count();
    }

    /** Sisa kuota pada suatu tanggal. */
    public function sisaKuota(CarbonInterface $tanggal, ?int $kecualiPemesananId = null): int
    {
        if ($this->tanggalDiblokir($tanggal)) {
            return 0;
        }

        return max(0, $this->kuotaHarian() - $this->slotTerpakai($tanggal, $kecualiPemesananId));
    }

    /**
     * Daftar jam mulai yang masih layak untuk paket tertentu pada tanggal tertentu.
     * Slot dianggap tidak layak bila bertumpang tindih dengan jadwal lain,
     * melewati jam operasional, atau kuota hari itu sudah penuh.
     */
    public function jamTersedia(
        CarbonInterface $tanggal,
        int $durasiMenit,
        ?int $kecualiPemesananId = null,
        int $kapasitasPerSlot = 1,
        ?int $penataRiasId = null
    ): array {
        if ($this->sisaKuota($tanggal, $kecualiPemesananId) <= 0) {
            return [];
        }

        $hari = (int) $tanggal->dayOfWeek;
        $operasional = $this->jamOperasional()[$hari];
        $buka = Carbon::parse($tanggal->toDateString().' '.$operasional['buka']);
        $tutup = Carbon::parse($tanggal->toDateString().' '.$operasional['tutup']);

        $terpakaiJam = Pemesanan::with('paket')
            ->whereDate('tanggal_acara', $tanggal)
            ->when($kecualiPemesananId, fn ($q) => $q->where('id', '!=', $kecualiPemesananId))
            ->whereIn('status', collect(StatusPemesanan::cases())->filter->mengunciSlot()->map->value)
            ->where(function ($q) {
                $q->whereNull('slot_dikunci_sampai')
                    ->orWhere('slot_dikunci_sampai', '>', now());
            })
            ->get();

        $blokirSebagian = BlokirJadwal::whereDate('tanggal', $tanggal)
            ->whereNotNull('jam_mulai')
            ->get();

        $hasil = [];
        for ($jam = $buka->copy(); $jam->copy()->addMinutes($durasiMenit)->lte($tutup); $jam->addMinutes(30)) {
            $selesai = $jam->copy()->addMinutes($durasiMenit);

            $tumpangTindih = $terpakaiJam->filter(function (Pemesanan $p) use ($tanggal, $jam, $selesai) {
                $mulaiLain = Carbon::parse($tanggal->toDateString().' '.$p->jam_acara);
                $selesaiLain = $mulaiLain->copy()->addMinutes((int) $p->durasi_menit);

                return $jam->lt($selesaiLain) && $selesai->gt($mulaiLain);
            });

            $penataBentrok = $penataRiasId && $tumpangTindih->contains(
                fn (Pemesanan $p) => (int) $p->penata_rias_id === $penataRiasId
            );

            $kapasitasEfektif = max(1, $kapasitasPerSlot);
            foreach ($tumpangTindih as $p) {
                $kapasitasEfektif = min($kapasitasEfektif, max(1, (int) ($p->paket?->kapasitas_per_slot ?? 1)));
            }

            $kapasitasPenuh = $tumpangTindih->count() >= $kapasitasEfektif;

            $kenaBlokir = $blokirSebagian->contains(function (BlokirJadwal $b) use ($tanggal, $jam, $selesai) {
                $bm = Carbon::parse($tanggal->toDateString().' '.$b->jam_mulai);
                $bs = Carbon::parse($tanggal->toDateString().' '.$b->jam_selesai);

                return $jam->lt($bs) && $selesai->gt($bm);
            });

            if (! $kapasitasPenuh && ! $penataBentrok && ! $kenaBlokir) {
                $hasil[] = $jam->format('H:i');
            }
        }

        return $hasil;
    }

    /** Tandai pemesanan yang batas kunci slotnya lewat sebagai kedaluwarsa (slot kembali tersedia). */
    public function lepasSlotKedaluwarsa(): int
    {
        $daftar = Pemesanan::where('status', StatusPemesanan::MenungguPembayaran)
            ->whereNotNull('slot_dikunci_sampai')
            ->where('slot_dikunci_sampai', '<', now())
            ->get();

        foreach ($daftar as $p) {
            $p->ubahStatus(StatusPemesanan::Kedaluwarsa, 'sistem', 'Batas waktu penguncian slot habis.');
        }

        return $daftar->count();
    }

    /** Tanggal-tanggal terdekat yang masih memiliki sisa kuota (untuk saran alternatif). */
    public function saranTanggal(int $jumlah = 5): array
    {
        $hasil = [];
        $tanggal = now()->addDay()->startOfDay();

        for ($i = 0; $i < 90 && count($hasil) < $jumlah; $i++, $tanggal->addDay()) {
            if ($this->sisaKuota($tanggal) > 0) {
                $hasil[] = $tanggal->copy();
            }
        }

        return $hasil;
    }

    /** Ringkasan ketersediaan untuk satu bulan (dipakai tampilan kalender). */
    public function ringkasanBulan(int $tahun, int $bulan): array
    {
        $hasil = [];
        $awal = Carbon::create($tahun, $bulan, 1)->startOfMonth();
        $akhir = $awal->copy()->endOfMonth();

        for ($d = $awal->copy(); $d->lte($akhir); $d->addDay()) {
            $tanggal = Carbon::parse($d->toDateString());
            $hasil[$tanggal->toDateString()] = [
                'layak' => $tanggal->isFuture() || $tanggal->isToday(),
                'sisa' => $this->sisaKuota($tanggal),
                'diblokir' => $this->tanggalDiblokir($tanggal),
            ];
        }

        return $hasil;
    }

    public function durasiPaket(?PaketLayanan $paket): int
    {
        return (int) ($paket->durasi_menit ?? 120);
    }
}
