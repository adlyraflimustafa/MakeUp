<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->string('lokasi_nama_jalan', 160)->nullable()->after('lokasi');
            $table->string('lokasi_nama_area', 160)->nullable()->after('lokasi_nama_jalan');
            $table->string('lokasi_nama_desa', 160)->nullable()->after('lokasi_nama_area');
            $table->string('lokasi_nama_kecamatan', 160)->nullable()->after('lokasi_nama_desa');
            $table->string('lokasi_nama_kabupaten', 160)->nullable()->after('lokasi_nama_kecamatan');
        });
    }

    public function down(): void
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->dropColumn([
                'lokasi_nama_jalan',
                'lokasi_nama_area',
                'lokasi_nama_desa',
                'lokasi_nama_kecamatan',
                'lokasi_nama_kabupaten',
            ]);
        });
    }
};
