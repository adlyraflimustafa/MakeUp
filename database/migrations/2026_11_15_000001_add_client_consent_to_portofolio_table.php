<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portofolio', function (Blueprint $table) {
            $table->boolean('izin_klien')->default(false)->after('pemesanan_id');
            $table->timestamp('izin_diberikan_pada')->nullable()->after('izin_klien');
        });
    }

    public function down(): void
    {
        Schema::table('portofolio', function (Blueprint $table) {
            $table->dropColumn(['izin_klien', 'izin_diberikan_pada']);
        });
    }
};
