<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LayananTambahan extends Model
{
    protected $table = 'layanan_tambahan';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['harga' => 'decimal:2', 'per_orang' => 'boolean', 'aktif' => 'boolean'];
    }

    public function pemesanan(): HasMany
    {
        return $this->hasMany(PemesananLayanan::class, 'layanan_tambahan_id');
    }
}
