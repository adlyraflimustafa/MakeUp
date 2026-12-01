<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Klien extends Model
{
    protected $table = 'klien';

    protected $guarded = [];

    public function pemesanan(): HasMany
    {
        return $this->hasMany(Pemesanan::class, 'klien_id');
    }
}
