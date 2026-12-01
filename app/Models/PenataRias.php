<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PenataRias extends Model
{
    protected $table = 'penata_rias';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function pemesanan(): HasMany
    {
        return $this->hasMany(Pemesanan::class, 'penata_rias_id');
    }
}
