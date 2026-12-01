<?php

namespace App\Models;

use App\Enums\StatusPemesanan;
use Illuminate\Database\Eloquent\Model;

class RiwayatStatus extends Model
{
    protected $table = 'riwayat_status';

    protected $guarded = [];

    public function labelStatus(): string
    {
        $status = StatusPemesanan::tryFrom((string) $this->status_baru);

        return $status?->label() ?? (string) $this->status_baru;
    }
}
