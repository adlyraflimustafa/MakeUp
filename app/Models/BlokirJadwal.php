<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlokirJadwal extends Model
{
    protected $table = 'blokir_jadwal';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }
}
