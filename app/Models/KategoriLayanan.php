<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriLayanan extends Model
{
    protected $table = 'kategori_layanan';

    protected $guarded = [];

    public function paket(): HasMany
    {
        return $this->hasMany(PaketLayanan::class, 'kategori_id')->orderBy('urutan');
    }

    public function portofolio(): HasMany
    {
        return $this->hasMany(Portofolio::class, 'kategori_id');
    }
}
