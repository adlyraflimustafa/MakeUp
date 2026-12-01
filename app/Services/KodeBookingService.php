<?php

namespace App\Services;

use App\Models\Pemesanan;
use Illuminate\Support\Str;

/** Kode booking unik (NM-XXXXXX) + token akses sebagai pengaman penelusuran status. */
class KodeBookingService
{
    protected const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // tanpa I/O/0/1

    public function buat(): string
    {
        do {
            $kode = 'NM-'.collect(range(1, 6))
                ->map(fn () => self::ALPHABET[random_int(0, strlen(self::ALPHABET) - 1)])
                ->implode('');
        } while (Pemesanan::where('kode_booking', $kode)->exists());

        return $kode;
    }

    public function token(): string
    {
        return Str::random(40);
    }

    public static function dinormalisasi(string $kode): string
    {
        $kode = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $kode));

        return str_starts_with($kode, 'NM') ? 'NM-'.substr($kode, 2) : $kode;
    }

    /** Normalisasi nomor HP Indonesia: 0812... / +62812... -> 62812... */
    public static function normalisasiNomor(string $nomor): string
    {
        $nomor = preg_replace('/[^0-9]/', '', $nomor);

        if (str_starts_with($nomor, '0')) {
            return '62'.substr($nomor, 1);
        }

        if (str_starts_with($nomor, '8')) {
            return '62'.$nomor;
        }

        return $nomor;
    }
}
