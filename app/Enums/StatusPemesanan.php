<?php

namespace App\Enums;

enum StatusPemesanan: string
{
    case MenungguPembayaran = 'menunggu_pembayaran';
    case MenungguVerifikasi = 'menunggu_verifikasi';
    case Terverifikasi = 'terverifikasi';
    case PenataRiasDitugaskan = 'penata_rias_ditugaskan';
    case AcaraBerlangsung = 'acara_berlangsung';
    case AcaraSelesai = 'acara_selesai';
    case Lunas = 'lunas';
    case Selesai = 'selesai';
    case DijadwalkanUlang = 'dijadwalkan_ulang';
    case Kedaluwarsa = 'kedaluwarsa';
    case Dibatalkan = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::MenungguPembayaran => 'Menunggu Pembayaran DP',
            self::MenungguVerifikasi => 'Menunggu Verifikasi Bukti',
            self::Terverifikasi => 'Terverifikasi & Terjadwal',
            self::PenataRiasDitugaskan => 'Penata Rias Ditugaskan',
            self::AcaraBerlangsung => 'Acara Berlangsung',
            self::AcaraSelesai => 'Acara Selesai',
            self::Lunas => 'Lunas',
            self::Selesai => 'Selesai',
            self::DijadwalkanUlang => 'Dijadwalkan Ulang',
            self::Kedaluwarsa => 'Kedaluwarsa',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    /** Kelas warna Tailwind untuk badge status. */
    public function warna(): string
    {
        return match ($this) {
            self::MenungguPembayaran => 'bg-amber-100 text-amber-800 ring-amber-200',
            self::MenungguVerifikasi => 'bg-sky-100 text-sky-800 ring-sky-200',
            self::Terverifikasi, self::PenataRiasDitugaskan => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
            self::AcaraBerlangsung => 'bg-indigo-100 text-indigo-800 ring-indigo-200',
            self::AcaraSelesai, self::Selesai, self::Lunas => 'bg-maroon-100 text-maroon-800 ring-maroon-200',
            self::DijadwalkanUlang => 'bg-violet-100 text-violet-800 ring-violet-200',
            self::Kedaluwarsa, self::Dibatalkan => 'bg-stone-200 text-stone-700 ring-stone-300',
        };
    }

    /** Status yang mengunci slot jadwal (slot tidak boleh dipakai klien lain). */
    public function mengunciSlot(): bool
    {
        return in_array($this, [
            self::MenungguPembayaran,
            self::MenungguVerifikasi,
            self::Terverifikasi,
            self::PenataRiasDitugaskan,
            self::DijadwalkanUlang,
        ], true);
    }

    public function masihAktif(): bool
    {
        return ! in_array($this, [self::Kedaluwarsa, self::Dibatalkan], true);
    }
}
