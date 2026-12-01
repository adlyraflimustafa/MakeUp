<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PemesananLayanan extends Model
{
    protected $table = 'pemesanan_layanan';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['harga' => 'decimal:2'];
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(LayananTambahan::class, 'layanan_tambahan_id');
    }
}
