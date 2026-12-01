<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaketLayanan extends Model
{
    protected $table = 'paket_layanan';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'home_service' => 'boolean',
            'aktif' => 'boolean',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriLayanan::class, 'kategori_id');
    }

    public function pemesanan(): HasMany
    {
        return $this->hasMany(Pemesanan::class, 'paket_id');
    }

    public function hargaRupiah(): string
    {
        return 'Rp '.number_format((float) $this->harga, 0, ',', '.');
    }

    public function durasiLabel(): string
    {
        $menit = (int) $this->durasi_menit;
        $jam = intdiv($menit, 60);
        $sisa = $menit % 60;

        return trim(($jam ? $jam.' jam ' : '').($sisa ? $sisa.' menit' : ''));
    }
}
