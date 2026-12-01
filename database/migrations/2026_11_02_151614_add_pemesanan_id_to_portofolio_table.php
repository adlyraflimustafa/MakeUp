<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('portofolio', function (Blueprint $table) {
            // Galeri berasal dari pemesanan selesai dengan izin klien.
            $table->foreignId('pemesanan_id')->nullable()->after('id')
                ->constrained('pemesanan')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('portofolio', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pemesanan_id');
        });
    }
};
