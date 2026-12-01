<?php

namespace App\Models;

use App\Enums\StatusPemesanan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'tanggal_acara' => 'date',
            'slot_dikunci_sampai' => 'datetime',
            'home_service' => 'boolean',
            'lokasi_latitude' => 'decimal:7',
            'lokasi_longitude' => 'decimal:7',
            'lokasi_akurasi' => 'decimal:2',
            'lokasi_diambil_pada' => 'datetime',
            'status' => StatusPemesanan::class,
            'total_layanan' => 'decimal:2',
            'biaya_transport' => 'decimal:2',
            'total' => 'decimal:2',
            'dp_dibayar' => 'decimal:2',
        ];
    }

    public function klien(): BelongsTo
    {
        return $this->belongsTo(Klien::class, 'klien_id');
    }

    public function paket(): BelongsTo
    {
        return $this->belongsTo(PaketLayanan::class, 'paket_id');
    }

    public function penataRias(): BelongsTo
    {
        return $this->belongsTo(PenataRias::class, 'penata_rias_id');
    }

    public function layananTambahan(): HasMany
    {
        return $this->hasMany(PemesananLayanan::class, 'pemesanan_id');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'pemesanan_id');
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatStatus::class, 'pemesanan_id')->latest();
    }

    public function ulasan()
    {
        return $this->hasOne(Ulasan::class, 'pemesanan_id');
    }

    /** Slot sudah terkunci oleh pemesanan ini dan batas waktunya belum lewat. */
    public function slotTerkunci(): bool
    {
        return $this->status->mengunciSlot()
            && ($this->slot_dikunci_sampai === null || $this->slot_dikunci_sampai->isFuture());
    }

    public function sisaBayar(): float
    {
        return max(0, (float) $this->total - (float) $this->dp_dibayar);
    }

    public function persenDp(): int
    {
        return (int) Pengaturan::ambil('dp_persen', 30);
    }

    public function jumlahDp(): float
    {
        return round((float) $this->total * $this->persenDp() / 100);
    }

    public function ubahStatus(StatusPemesanan $baru, string $oleh = 'admin', ?string $keterangan = null): void
    {
        $lama = $this->status;
        if ($lama === $baru) {
            return;
        }
        $this->update(['status' => $baru]);
        $this->riwayat()->create([
            'status_lama' => $lama->value,
            'status_baru' => $baru->value,
            'oleh' => $oleh,
            'keterangan' => $keterangan,
        ]);
    }
}
