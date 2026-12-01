<?php

namespace Tests\Feature;

use App\Models\KategoriLayanan;
use App\Models\PaketLayanan;
use App\Models\Pemesanan;
use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeServiceGpsTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_service_gps_coordinates_are_saved_and_visible_to_admin(): void
    {
        $kategori = KategoriLayanan::create([
            'nama' => 'Pengantin',
            'slug' => 'pengantin',
            'urutan' => 1,
        ]);

        $paket = PaketLayanan::create([
            'kategori_id' => $kategori->id,
            'nama' => 'Paket Home Service',
            'slug' => 'paket-home-service',
            'harga' => 100000,
            'durasi_menit' => 120,
            'kapasitas_per_slot' => 1,
            'home_service' => true,
            'aktif' => true,
            'urutan' => 1,
        ]);

        Pengaturan::simpan('dp_persen', 30);
        Pengaturan::simpan('jam_buka', '08:00');
        Pengaturan::simpan('jam_tutup', '17:00');

        $this->post(route('booking.simpan'), [
            'paket_id' => $paket->id,
            'tanggal_acara' => today()->addDays(5)->toDateString(),
            'jam_acara' => '09:00',
            'nama' => 'Klien GPS Uji',
            'no_hp' => '081234567890',
            'jumlah_orang' => 1,
            'home_service' => 1,
            'lokasi' => 'Jalan Uji Nomor 10, Banda Aceh',
            'zona_transport' => 'Banda Aceh',
            'lokasi_latitude' => '5.5482901',
            'lokasi_longitude' => '95.3237500',
            'lokasi_akurasi' => '23.50',
            'lokasi_nama_area' => 'Meunasah Kaway',
            'lokasi_nama_area_latitude' => '5.5374547',
            'lokasi_nama_area_longitude' => '95.2669194',
            'lokasi_nama_desa' => 'Lamkeumok',
            'lokasi_nama_desa_latitude' => '5.5357970',
            'lokasi_nama_desa_longitude' => '95.2699250',
            'lokasi_nama_kecamatan' => 'Peukan Bada',
            'lokasi_nama_kabupaten' => 'Aceh Besar',
        ])->assertRedirect();

        $pemesanan = Pemesanan::firstOrFail();

        $this->assertSame('5.5482901', $pemesanan->lokasi_latitude);
        $this->assertSame('95.3237500', $pemesanan->lokasi_longitude);
        $this->assertSame('23.50', $pemesanan->lokasi_akurasi);
        $this->assertNotNull($pemesanan->lokasi_diambil_pada);

        $admin = User::factory()->create(['role' => 'admin', 'aktif' => true]);

        $this->actingAs($admin)
            ->get(route('admin.pemesanan.show', $pemesanan))
            ->assertOk()
            ->assertSee('peta-lokasi-pelanggan')
            ->assertSee('Koordinat GPS tersedia')
            ->assertSee('Meunasah Kaway')
            ->assertSee('Lamkeumok')
            ->assertSee('Peukan Bada')
            ->assertSee('Aceh Besar')
            ->assertSee('data-nama-area-lat="5.5374547"', false)
            ->assertSee('data-nama-desa-lat="5.535797"', false)
            ->assertSee('label-peta-dusun')
            ->assertSee('label-peta-desa')
            ->assertSee('Cari rute tercepat dari lokasi saya');
    }
}
