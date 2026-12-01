<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Portofolio extends Model
{
    protected $table = 'portofolio';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'tampil' => 'boolean',
            'unggulan' => 'boolean',
            'izin_klien' => 'boolean',
            'izin_diberikan_pada' => 'datetime',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriLayanan::class, 'kategori_id');
    }

    public function penataRias(): BelongsTo
    {
        return $this->belongsTo(PenataRias::class, 'penata_rias_id');
    }

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class, 'pemesanan_id');
    }
}
