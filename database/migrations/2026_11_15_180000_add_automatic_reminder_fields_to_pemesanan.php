<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->timestamp('pengingat_h3_dicoba_pada')->nullable();
            $table->timestamp('pengingat_h3_dikirim_pada')->nullable();
            $table->timestamp('pengingat_h1_dicoba_pada')->nullable();
            $table->timestamp('pengingat_h1_dikirim_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->dropColumn([
                'pengingat_h3_dicoba_pada',
                'pengingat_h3_dikirim_pada',
                'pengingat_h1_dicoba_pada',
                'pengingat_h1_dikirim_pada',
            ]);
        });
    }
};
