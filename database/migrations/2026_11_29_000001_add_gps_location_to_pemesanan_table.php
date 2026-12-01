<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->decimal('lokasi_latitude', 10, 7)->nullable()->after('lokasi');
            $table->decimal('lokasi_longitude', 10, 7)->nullable()->after('lokasi_latitude');
            $table->decimal('lokasi_akurasi', 10, 2)->nullable()->after('lokasi_longitude');
            $table->timestamp('lokasi_diambil_pada')->nullable()->after('lokasi_akurasi');
        });
    }

    public function down(): void
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->dropColumn([
                'lokasi_latitude',
                'lokasi_longitude',
                'lokasi_akurasi',
                'lokasi_diambil_pada',
            ]);
        });
    }
};
