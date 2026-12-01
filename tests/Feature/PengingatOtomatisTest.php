<?php

namespace Tests\Feature;

use App\Enums\StatusPemesanan;
use App\Models\KategoriLayanan;
use App\Models\Klien;
use App\Models\PaketLayanan;
use App\Models\Pemesanan;
use App\Models\Pengaturan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PengingatOtomatisTest extends TestCase
{
    use RefreshDatabase;

    private function buatPemesanan(int $hari, StatusPemesanan $status = StatusPemesanan::Terverifikasi): Pemesanan
    {
        $suffix = substr(sha1((string) microtime(true)), 0, 8);

        $kategori = KategoriLayanan::create([
            'nama' => 'Pengantin '.$suffix,
            'slug' => 'pengantin-'.$suffix,
            'urutan' => 1,
        ]);

        $paket = PaketLayanan::create([
            'kategori_id' => $kategori->id,
            'nama' => 'Paket Pengantin '.$suffix,
            'slug' => 'paket-pengantin-'.$suffix,
            'harga' => 100000,
            'durasi_menit' => 120,
            'kapasitas_per_slot' => 1,
            'home_service' => true,
            'aktif' => true,
            'urutan' => 1,
        ]);

        $klien = Klien::create([
            'nama' => 'Klien Pengingat',
            'no_hp' => '6281234567890',
            'email' => 'pengingat-'.$suffix.'@example.test',
        ]);

        return Pemesanan::create([
            'kode_booking' => 'NM-'.strtoupper($suffix),
            'token_akses' => str_repeat('b', 40),
            'klien_id' => $klien->id,
            'paket_id' => $paket->id,
            'tanggal_acara' => today()->addDays($hari)->toDateString(),
            'jam_acara' => '09:00',
            'durasi_menit' => 120,
            'jumlah_orang' => 1,
            'lokasi' => 'Studio Nabila Make Up',
            'home_service' => false,
            'biaya_transport' => 0,
            'total_layanan' => 100000,
            'total' => 100000,
            'dp_dibayar' => 30000,
            'status' => $status,
        ]);
    }

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.whatsapp.token' => 'token-uji',
            'services.whatsapp.phone_number_id' => '123456789',
            'services.whatsapp.version' => 'v21.0',
        ]);

        Pengaturan::simpan('pesan_otomatis', 1);
        Pengaturan::simpan('pengingat_otomatis', 1);
        Pengaturan::simpan('jam_pengingat', '09:00');
    }

    public function test_h3_reminder_is_sent_once_for_confirmed_booking(): void
    {
        Http::fake([
            'graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.test']]], 200),
        ]);

        $pemesanan = $this->buatPemesanan(3);

        Artisan::call('pengingat:pemesanan', ['--paksa' => true]);

        $this->assertNotNull($pemesanan->fresh()->pengingat_h3_dikirim_pada);
        $this->assertDatabaseHas('log_whatsapp', [
            'pemesanan_id' => $pemesanan->id,
            'status' => 'terkirim',
        ]);

        Artisan::call('pengingat:pemesanan', ['--paksa' => true]);

        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request) => $request['type'] === 'template'
            && $request['template']['name'] === 'pengingat_acara'
            && count($request['template']['components'][0]['parameters']) === 7);
    }

    public function test_h1_reminder_is_sent_and_pending_booking_is_ignored(): void
    {
        Http::fake([
            'graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.test']]], 200),
        ]);

        $terkonfirmasi = $this->buatPemesanan(1);
        $menunggu = $this->buatPemesanan(1, StatusPemesanan::MenungguPembayaran);

        Artisan::call('pengingat:pemesanan', ['--paksa' => true]);

        $this->assertNotNull($terkonfirmasi->fresh()->pengingat_h1_dikirim_pada);
        $this->assertNull($menunggu->fresh()->pengingat_h1_dikirim_pada);
        Http::assertSentCount(1);
    }

    public function test_reminder_is_not_sent_when_automatic_reminder_is_disabled(): void
    {
        Http::fake();
        Pengaturan::simpan('pengingat_otomatis', 0);
        $pemesanan = $this->buatPemesanan(3);

        Artisan::call('pengingat:pemesanan', ['--paksa' => true]);

        $this->assertNull($pemesanan->fresh()->pengingat_h3_dikirim_pada);
        Http::assertNothingSent();
    }

    public function test_rescheduling_an_event_resets_previous_reminder_markers(): void
    {
        $pemesanan = $this->buatPemesanan(3);
        $pemesanan->update([
            'pengingat_h3_dicoba_pada' => now(),
            'pengingat_h3_dikirim_pada' => now(),
            'pengingat_h1_dicoba_pada' => now(),
            'pengingat_h1_dikirim_pada' => now(),
        ]);

        $admin = \App\Models\User::factory()->create([
            'role' => 'admin',
            'aktif' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.pemesanan.jadwal', $pemesanan), [
                'tanggal_acara' => today()->addDays(8)->toDateString(),
                'jam_acara' => '09:00',
            ])
            ->assertRedirect();

        $this->assertNull($pemesanan->fresh()->pengingat_h3_dikirim_pada);
        $this->assertNull($pemesanan->fresh()->pengingat_h1_dikirim_pada);
    }

    public function test_admin_can_configure_automatic_reminders(): void
    {
        $admin = \App\Models\User::factory()->create([
            'role' => 'admin',
            'aktif' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.pengaturan.index'))
            ->assertOk()
            ->assertSee('Pengingat acara otomatis');

        $this->actingAs($admin)
            ->put(route('admin.pengaturan.simpan'), [
                'kuota_harian' => 2,
                'menit_kunci_slot' => 60,
                'dp_persen' => 30,
                'jam_buka' => '08:00',
                'jam_tutup' => '17:00',
                'rekening' => '',
                'pesan_otomatis' => 1,
                'pengingat_otomatis' => 1,
                'jam_pengingat' => '10:30',
            ])
            ->assertRedirect();

        $this->assertSame('1', (string) Pengaturan::ambil('pengingat_otomatis'));
        $this->assertSame('10:30', Pengaturan::ambil('jam_pengingat'));
    }

    public function test_failed_reminder_is_not_marked_as_sent_and_is_retried_after_one_hour(): void
    {
        Http::fake([
            'graph.facebook.com/*' => Http::response(['error' => ['message' => 'temporary failure']], 500),
        ]);

        $pemesanan = $this->buatPemesanan(3);

        Artisan::call('pengingat:pemesanan', ['--paksa' => true]);

        $this->assertNull($pemesanan->fresh()->pengingat_h3_dikirim_pada);
        $this->assertNotNull($pemesanan->fresh()->pengingat_h3_dicoba_pada);

        Artisan::call('pengingat:pemesanan', ['--paksa' => true]);
        Http::assertSentCount(1);

        $this->travel(61)->minutes();
        Artisan::call('pengingat:pemesanan', ['--paksa' => true]);
        Http::assertSentCount(2);
    }
}
