<?php

namespace Tests\Feature;

use App\Enums\StatusPemesanan;
use App\Models\BlokirJadwal;
use App\Models\KategoriLayanan;
use App\Models\Klien;
use App\Models\PaketLayanan;
use App\Models\Pemesanan;
use App\Models\PenataRias;
use App\Models\Pengaturan;
use App\Models\Portofolio;
use App\Models\Ulasan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudFlowsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'aktif' => true]);
    }

    public function test_category_crud_preserves_referenced_categories(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.kategori.store'), [
            'nama' => 'Acara Khusus',
            'deskripsi' => 'Kategori acara khusus.',
            'urutan' => 5,
        ])->assertRedirect();

        $kategori = KategoriLayanan::where('nama', 'Acara Khusus')->firstOrFail();

        $this->put(route('admin.kategori.update', $kategori), [
            'nama' => 'Acara Istimewa',
            'deskripsi' => 'Kategori acara istimewa.',
            'urutan' => 2,
        ])->assertRedirect();

        $this->assertDatabaseHas('kategori_layanan', [
            'id' => $kategori->id,
            'nama' => 'Acara Istimewa',
            'slug' => 'acara-istimewa',
        ]);

        $this->delete(route('admin.kategori.destroy', $kategori))->assertRedirect();
        $this->assertDatabaseMissing('kategori_layanan', ['id' => $kategori->id]);
    }

    public function test_makeup_artist_crud_respects_active_checkbox(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.penata-rias.store'), [
            'nama' => 'MUA CRUD',
            'no_hp' => '628111222333',
            'spesialisasi' => 'Pengantin',
            'bio' => 'Penata rias uji.',
        ])->assertRedirect();

        $penata = PenataRias::where('nama', 'MUA CRUD')->firstOrFail();
        $this->assertTrue($penata->aktif);

        $this->put(route('admin.penata-rias.update', $penata), [
            'nama' => 'MUA CRUD Diperbarui',
            'no_hp' => '628111222333',
            'spesialisasi' => 'Wisuda',
            'bio' => 'Profil diperbarui.',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertFalse($penata->fresh()->aktif);

        $this->delete(route('admin.penata-rias.destroy', $penata))->assertRedirect();
        $this->assertFalse($penata->fresh()->aktif);
    }

    public function test_portfolio_upload_update_and_delete_are_connected_to_public_gallery(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $kategori = KategoriLayanan::create([
            'nama' => 'Portofolio Uji',
            'slug' => 'portofolio-uji',
            'urutan' => 1,
        ]);

        $this->post(route('admin.portfolio.store'), [
            'judul' => 'Riasan Acara Uji',
            'kategori_id' => $kategori->id,
            'tema' => 'Natural',
            'deskripsi' => 'Karya uji.',
            'gambar_file' => UploadedFile::fake()->image('karya.jpg', 20, 20),
            'tampil' => 1,
        ])->assertRedirect();

        $portfolio = Portofolio::where('judul', 'Riasan Acara Uji')->firstOrFail();
        Storage::disk('public')->assertExists($portfolio->gambar);
        $this->get(route('portofolio'))->assertOk()->assertSee('Riasan Acara Uji');

        $this->put(route('admin.portfolio.update', $portfolio), [
            'judul' => 'Riasan Acara Diperbarui',
            'kategori_id' => $kategori->id,
            'tema' => 'Soft Glam',
            'deskripsi' => 'Karya yang diperbarui.',
        ])->assertRedirect();

        $portfolio->refresh();
        $this->assertFalse($portfolio->tampil);
        $this->get(route('portofolio'))->assertOk()->assertDontSee('Riasan Acara Diperbarui');

        $gambar = $portfolio->gambar;
        $this->delete(route('admin.portfolio.destroy', $portfolio))->assertRedirect();
        $this->assertDatabaseMissing('portofolio', ['id' => $portfolio->id]);
        Storage::disk('public')->assertMissing($gambar);
    }

    public function test_gallery_publication_requires_saved_client_consent(): void
    {
        $this->actingAs($this->admin());

        $kategori = KategoriLayanan::create([
            'nama' => 'Kategori Galeri',
            'slug' => 'kategori-galeri',
            'urutan' => 1,
        ]);

        $paket = PaketLayanan::create([
            'kategori_id' => $kategori->id,
            'nama' => 'Paket Galeri',
            'slug' => 'paket-galeri',
            'harga' => 100000,
            'durasi_menit' => 60,
            'kapasitas_per_slot' => 1,
            'home_service' => false,
            'aktif' => true,
            'urutan' => 1,
        ]);

        $klien = Klien::create([
            'nama' => 'Klien Galeri',
            'no_hp' => '6281222333444',
        ]);

        $pemesanan = Pemesanan::create([
            'kode_booking' => 'NM-GAL234',
            'token_akses' => str_repeat('b', 40),
            'klien_id' => $klien->id,
            'paket_id' => $paket->id,
            'tanggal_acara' => today()->addDays(2),
            'jam_acara' => '10:00',
            'durasi_menit' => 60,
            'jumlah_orang' => 1,
            'lokasi' => 'Studio Nabila Make Up',
            'home_service' => false,
            'total_layanan' => 100000,
            'total' => 100000,
            'status' => StatusPemesanan::AcaraSelesai,
        ]);

        $portfolio = Portofolio::create([
            'kategori_id' => $kategori->id,
            'pemesanan_id' => $pemesanan->id,
            'judul' => 'Foto Tanpa Izin',
            'gambar' => 'img/placeholder.jpg',
            'tampil' => false,
            'izin_klien' => false,
        ]);

        $this->post(route('admin.galeri.tampil', $portfolio))->assertForbidden();

        $portfolio->update(['izin_klien' => true, 'izin_diberikan_pada' => now()]);
        $this->post(route('admin.galeri.tampil', $portfolio))->assertRedirect();

        $this->assertTrue($portfolio->fresh()->tampil);
    }

    public function test_review_moderation_and_delete_flow(): void
    {
        $this->actingAs($this->admin());

        $kategori = KategoriLayanan::create([
            'nama' => 'Kategori Ulasan',
            'slug' => 'kategori-ulasan',
            'urutan' => 1,
        ]);
        $paket = PaketLayanan::create([
            'kategori_id' => $kategori->id,
            'nama' => 'Paket Ulasan',
            'slug' => 'paket-ulasan',
            'harga' => 100000,
            'durasi_menit' => 60,
            'kapasitas_per_slot' => 1,
            'home_service' => false,
            'aktif' => true,
            'urutan' => 1,
        ]);
        $klien = Klien::create(['nama' => 'Klien Ulasan', 'no_hp' => '6281222333555']);
        $pemesanan = Pemesanan::create([
            'kode_booking' => 'NM-ULS234',
            'token_akses' => str_repeat('c', 40),
            'klien_id' => $klien->id,
            'paket_id' => $paket->id,
            'tanggal_acara' => today()->subDay(),
            'jam_acara' => '10:00',
            'durasi_menit' => 60,
            'jumlah_orang' => 1,
            'lokasi' => 'Studio Nabila Make Up',
            'home_service' => false,
            'total_layanan' => 100000,
            'total' => 100000,
            'status' => StatusPemesanan::AcaraSelesai,
        ]);
        $ulasan = Ulasan::create([
            'pemesanan_id' => $pemesanan->id,
            'rating' => 5,
            'isi' => 'Pelayanan sangat baik.',
            'tampil' => false,
        ]);

        $this->put(route('admin.ulasan.moderasi', $ulasan), ['tampil' => 1])->assertRedirect();
        $this->assertTrue($ulasan->fresh()->tampil);

        $this->delete(route('admin.ulasan.destroy', $ulasan))->assertRedirect();
        $this->assertDatabaseMissing('ulasan', ['id' => $ulasan->id]);
    }

    public function test_admin_can_update_operating_hours_and_blocked_dates(): void
    {
        $this->actingAs($this->admin());

        $this->put(route('admin.pengaturan.simpan'), [
            'kuota_harian' => 3,
            'menit_kunci_slot' => 90,
            'dp_persen' => 35,
            'jam_buka' => '09:00',
            'jam_tutup' => '16:00',
            'rekening' => '1234567890',
            'pesan_otomatis' => 0,
        ])->assertRedirect();

        $this->assertSame('09:00', Pengaturan::ambil('jam_buka'));
        $this->assertSame('16:00', Pengaturan::ambil('jam_tutup'));
        $this->assertSame('0', (string) Pengaturan::ambil('pesan_otomatis'));

        $this->post(route('admin.jadwal.blokir'), [
            'tanggal' => today()->addDays(7)->toDateString(),
            'jam_mulai' => '10:00',
            'jam_selesai' => '12:00',
            'alasan' => 'Keperluan internal',
        ])->assertRedirect();

        $blokir = BlokirJadwal::firstOrFail();
        $this->delete(route('admin.jadwal.blokir.hapus', $blokir))->assertRedirect();
        $this->assertDatabaseMissing('blokir_jadwal', ['id' => $blokir->id]);
    }
}
