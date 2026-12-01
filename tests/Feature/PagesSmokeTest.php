<?php

namespace Tests\Feature;

use App\Models\PaketLayanan;
use App\Models\User;
use Database\Seeders\NabilaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_and_admin_pages_render_with_seeded_data(): void
    {
        $this->withoutVite();
        $this->seed(NabilaSeeder::class);

        foreach ([
            'beranda',
            'katalog',
            'portofolio',
            'tentang',
            'booking.form',
            'status.form',
        ] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }

        $paket = PaketLayanan::where('aktif', true)->firstOrFail();
        $this->get(route('katalog.detail', $paket->slug))->assertOk();
        $this->get(route('booking.form', ['paket' => $paket->id]))->assertOk();

        $superAdmin = User::where('email', 'nabila@nabilamakeup.id')->firstOrFail();
        $this->actingAs($superAdmin);

        foreach ([
            'admin.dasbor',
            'admin.pemesanan.index',
            'admin.pembayaran.index',
            'admin.jadwal.index',
            'admin.penugasan.index',
            'admin.paket.index',
            'admin.layanan-tambahan.index',
            'admin.kategori.index',
            'admin.penata-rias.index',
            'admin.portfolio.index',
            'admin.galeri.index',
            'admin.ulasan.index',
            'admin.laporan.index',
            'admin.pendapatan.index',
            'admin.pengaturan.index',
            'admin.pengguna.index',
        ] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }
    }
}
