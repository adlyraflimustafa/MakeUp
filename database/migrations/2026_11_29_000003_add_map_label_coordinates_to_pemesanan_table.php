<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->decimal('lokasi_nama_area_latitude', 10, 7)->nullable()->after('lokasi_nama_area');
            $table->decimal('lokasi_nama_area_longitude', 10, 7)->nullable()->after('lokasi_nama_area_latitude');
            $table->decimal('lokasi_nama_desa_latitude', 10, 7)->nullable()->after('lokasi_nama_desa');
            $table->decimal('lokasi_nama_desa_longitude', 10, 7)->nullable()->after('lokasi_nama_desa_latitude');
        });
    }

    public function down(): void
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->dropColumn([
                'lokasi_nama_area_latitude',
                'lokasi_nama_area_longitude',
                'lokasi_nama_desa_latitude',
                'lokasi_nama_desa_longitude',
            ]);
        });
    }
};
