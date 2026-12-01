<?php

/**
 * Gambar contoh (seed) tersimpan di public/img, sedangkan unggahan admin
 * tersimpan di storage/app/public. Helper ini memilih disk yang tepat
 * agar kedua jenis gambar tampil tanpa mengubah data seeder.
 */
if (! function_exists('url_gambar')) {
    function url_gambar(?string $path, ?string $cadangan = null): string
    {
        if (blank($path)) {
            return $cadangan ? asset($cadangan) : '';
        }

        $bersih = ltrim(str_replace('\\', '/', $path), '/');

        if (str_starts_with($bersih, 'img/')) {
            return asset($bersih);
        }

        return asset('storage/'.$bersih);
    }
}
