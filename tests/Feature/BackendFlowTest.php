<?php

namespace Tests\Feature;

use App\Enums\StatusPemesanan;
use App\Models\KategoriLayanan;
use App\Models\Klien;
use App\Models\LayananTambahan;
use App\Models\PaketLayanan;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\PemesananLayanan;
use App\Models\PenataRias;
use App\Models\Pengaturan;
use App\Models\User;
use App\Services\KalenderService;
use App\Services\WhatsAppService;
use Database\Seeders\NabilaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BackendFlowTest extends TestCase
{
    use RefreshDatabase;

    private function buatPaket(bool $homeService = true): PaketLayanan
    {
        $kategori = KategoriLayanan::create([
            'nama' => 'Pengantin',
            'slug' => 'pengantin',
            'urutan' => 1,
        ]);

        return PaketLayanan::create([
            'kategori_id' => $kategori->id,
            'nama' => 'Paket Pengantin',
            'slug' => 'paket-pengantin',
            'deskripsi' => 'Paket rias pengantin.',
            'harga' => 100000,
            'durasi_menit' => 120,
            'kapasitas_per_slot' => 1,
            'home_service' => $homeService,
            'aktif' => true,
            'urutan' => 1,
        ]);
    }

    private function buatPemesanan(?PaketLayanan $paket = null): Pemesanan
    {
        $paket ??= $this->buatPaket();
        $klien = Klien::create([
            'nama' => 'Klien Uji',
            'no_hp' => '6281234567890',
            'email' => 'klien@example.test',
        ]);

        return Pemesanan::create([
            'kode_booking' => 'NM-ABC234',
            'token_akses' => str_repeat('a', 40),
            'klien_id' => $klien->id,
            'paket_id' => $paket->id,
            'tanggal_acara' => today()->addDays(5)->toDateString(),
            'jam_acara' => '09:00',
            'durasi_menit' => 120,
            'jumlah_orang' => 1,
            'lokasi' => 'Studio Nabila Make Up',
            'home_service' => false,
            'biaya_transport' => 0,
            'total_layanan' => 100000,
            'total' => 100000,
            'dp_dibayar' => 0,
            'status' => StatusPemesanan::MenungguPembayaran,
            'slot_dikunci_sampai' => now()->addMinutes(60),
        ]);
    }

    public function test_client_booking_saves_order_and_selected_extra_services(): void
    {
        $paket = $this->buatPaket();
        $layanan = LayananTambahan::create([
            'nama' => 'Hairdo',
            'harga' => 20000,
            'per_orang' => true,
            'aktif' => true,
        ]);

        Pengaturan::simpan('dp_persen', 30);
        Pengaturan::simpan('jam_buka', '08:00');
        Pengaturan::simpan('jam_tutup', '17:00');

        $tanggal = today()->addDays(4)->toDateString();

        $response = $this->post(route('booking.simpan'), [
            'paket_id' => $paket->id,
            'tanggal_acara' => $tanggal,
            'jam_acara' => '09:00',
            'nama' => 'Klien Booking',
            'no_hp' => '081234567890',
            'jumlah_orang' => 2,
            'layanan' => [$layanan->id],
        ]);

        $response->assertRedirect();
        $pemesanan = Pemesanan::with('layananTambahan')->firstOrFail();

        $this->assertSame(140000.0, (float) $pemesanan->total);
        $this->assertSame(StatusPemesanan::MenungguPembayaran, $pemesanan->status);
        $this->assertDatabaseHas('pemesanan_layanan', [
            'pemesanan_id' => $pemesanan->id,
            'layanan_tambahan_id' => $layanan->id,
            'jumlah' => 2,
            'harga' => 40000,
        ]);
        $this->assertTrue(session('akses_status.'.$pemesanan->kode_booking));
    }

    public function test_inactive_package_cannot_be_booked(): void
    {
        $paket = $this->buatPaket();
        $paket->update(['aktif' => false]);

        $response = $this->post(route('booking.simpan'), [
            'paket_id' => $paket->id,
            'tanggal_acara' => today()->addDays(4)->toDateString(),
            'jam_acara' => '09:00',
            'nama' => 'Klien Booking',
            'no_hp' => '081234567890',
            'jumlah_orang' => 1,
        ]);

        $response->assertNotFound();
        $this->assertDatabaseCount('pemesanan', 0);
    }

    public function test_client_can_upload_dp_and_admin_must_verify_it_before_confirming_order(): void
    {
        Storage::fake('public');
        Pengaturan::simpan('dp_persen', 30);
        $pemesanan = $this->buatPemesanan();

        $this->withSession(['akses_status.'.$pemesanan->kode_booking => true])
            ->post(route('status.bukti', $pemesanan->kode_booking), [
                'jenis' => 'dp',
                'jumlah' => 30000,
                'bukti' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect();

        $pembayaran = Pembayaran::firstOrFail();
        $this->assertSame('menunggu_verifikasi', $pembayaran->status);
        $this->assertSame(StatusPemesanan::MenungguVerifikasi, $pemesanan->fresh()->status);
        $this->assertNull($pemesanan->fresh()->slot_dikunci_sampai);

        $admin = User::factory()->create([
            'role' => 'admin',
            'aktif' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.pemesanan.status', $pemesanan), ['status' => 'terverifikasi'])
            ->assertStatus(422);

        $this->put(route('admin.pembayaran.verifikasi', $pembayaran), [])
            ->assertRedirect();

        $this->assertSame(StatusPemesanan::Terverifikasi, $pemesanan->fresh()->status);
        $this->assertSame(30000.0, (float) $pemesanan->fresh()->dp_dibayar);

        $this->put(route('admin.pembayaran.verifikasi', $pembayaran), [])
            ->assertStatus(409);
    }

    public function test_admin_can_manage_extra_services_and_used_services_are_archived(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'aktif' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.layanan-tambahan.store'), [
                'nama' => 'Sunting Melayu',
                'deskripsi' => 'Aksesori tambahan.',
                'harga' => 300000,
                'aktif' => 1,
            ])
            ->assertRedirect();

        $layanan = LayananTambahan::where('nama', 'Sunting Melayu')->firstOrFail();

        $this->put(route('admin.layanan-tambahan.update', $layanan), [
            'nama' => 'Sunting Melayu Premium',
            'deskripsi' => 'Paket aksesori premium.',
            'harga' => 350000,
            'aktif' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('layanan_tambahan', [
            'id' => $layanan->id,
            'nama' => 'Sunting Melayu Premium',
            'harga' => 350000,
        ]);

        $pemesanan = $this->buatPemesanan();
        PemesananLayanan::create([
            'pemesanan_id' => $pemesanan->id,
            'layanan_tambahan_id' => $layanan->id,
            'jumlah' => 1,
            'harga' => 350000,
        ]);

        $this->delete(route('admin.layanan-tambahan.destroy', $layanan))->assertRedirect();

        $this->assertDatabaseHas('layanan_tambahan', [
            'id' => $layanan->id,
            'aktif' => false,
        ]);
        $this->assertDatabaseHas('pemesanan_layanan', [
            'pemesanan_id' => $pemesanan->id,
            'layanan_tambahan_id' => $layanan->id,
        ]);
    }

    public function test_calendar_uses_saved_operating_hours(): void
    {
        Pengaturan::simpan('jam_buka', '09:30');
        Pengaturan::simpan('jam_tutup', '16:30');

        $jam = app(KalenderService::class)->jamOperasional();

        $this->assertSame('09:30', $jam[1]['buka']);
        $this->assertSame('16:30', $jam[6]['tutup']);
    }

    public function test_webhook_rejects_requests_without_configured_signature_secret(): void
    {
        config(['services.whatsapp.app_secret' => null]);

        $this->postJson('/webhook/whatsapp', ['entry' => []])
            ->assertStatus(503);
    }

    public function test_admin_package_crud_is_reflected_in_client_catalog(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'aktif' => true]);
        $kategori = KategoriLayanan::create(['nama' => 'Wisuda', 'slug' => 'wisuda', 'urutan' => 1]);

        $this->actingAs($admin)->post(route('admin.paket.store'), [
            'kategori_id' => $kategori->id,
            'nama' => 'Paket Wisuda',
            'deskripsi' => 'Riasan wisuda.',
            'harga' => 250000,
            'durasi_menit' => 90,
            'kapasitas_per_slot' => 1,
            'urutan' => 1,
            'aktif' => 1,
            'home_service' => 1,
        ])->assertRedirect(route('admin.paket.index'));

        $paket = PaketLayanan::where('nama', 'Paket Wisuda')->firstOrFail();
        $this->get(route('katalog'))->assertOk()->assertSee('Paket Wisuda');

        $this->put(route('admin.paket.update', $paket), [
            'kategori_id' => $kategori->id,
            'nama' => 'Paket Wisuda Premium',
            'deskripsi' => 'Riasan wisuda premium.',
            'harga' => 350000,
            'durasi_menit' => 120,
            'kapasitas_per_slot' => 1,
            'urutan' => 1,
            'aktif' => 1,
            'home_service' => 1,
        ])->assertRedirect(route('admin.paket.index'));

        $this->get(route('katalog'))->assertSee('Paket Wisuda Premium');

        $paket->refresh();
        $this->delete(route('admin.paket.destroy', $paket))->assertRedirect();
        $this->assertDatabaseMissing('paket_layanan', ['id' => $paket->id]);
    }

    public function test_assignment_updates_booking_status_and_can_be_released(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'aktif' => true]);
        $pemesanan = $this->buatPemesanan();
        $pemesanan->update(['status' => StatusPemesanan::Terverifikasi, 'slot_dikunci_sampai' => null]);

        $penata = PenataRias::create([
            'nama' => 'MUA Uji',
            'no_hp' => '628111111111',
            'spesialisasi' => 'Pengantin',
            'aktif' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.penugasan.tugaskan', $pemesanan), ['penata_rias_id' => $penata->id])
            ->assertRedirect();

        $this->assertSame(StatusPemesanan::PenataRiasDitugaskan, $pemesanan->fresh()->status);
        $this->assertSame($penata->id, $pemesanan->fresh()->penata_rias_id);

        $this->post(route('admin.penugasan.tugaskan', $pemesanan), ['penata_rias_id' => null])
            ->assertRedirect();

        $this->assertSame(StatusPemesanan::Terverifikasi, $pemesanan->fresh()->status);
        $this->assertNull($pemesanan->fresh()->penata_rias_id);
    }

    public function test_whatsapp_cancellation_requires_signature_and_registered_client_number(): void
    {
        $secret = 'secret-test-webhook';
        config(['services.whatsapp.app_secret' => $secret]);
        $pemesanan = $this->buatPemesanan();
        Pembayaran::create([
            'pemesanan_id' => $pemesanan->id,
            'jenis' => 'dp',
            'jumlah' => 30000,
            'bukti' => 'bukti-pembayaran/uji.pdf',
            'status' => 'menunggu_verifikasi',
        ]);

        $payload = [
            'entry' => [[
                'changes' => [[
                    'value' => [
                        'messages' => [[
                            'from' => '628999999999',
                            'id' => 'wamid.test-1',
                            'text' => ['body' => 'batal '.$pemesanan->kode_booking],
                        ]],
                    ],
                ]],
            ]],
        ];

        $body = json_encode($payload);
        $signature = 'sha256='.hash_hmac('sha256', $body, $secret);

        $this->call('POST', '/webhook/whatsapp', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_HUB_SIGNATURE_256' => $signature,
        ], $body)->assertOk();

        $this->assertSame(StatusPemesanan::MenungguPembayaran, $pemesanan->fresh()->status);
        $this->assertSame('menunggu_verifikasi', Pembayaran::firstOrFail()->status);

        $payload['entry'][0]['changes'][0]['value']['messages'][0]['from'] = '6281234567890';
        $body = json_encode($payload);
        $signature = 'sha256='.hash_hmac('sha256', $body, $secret);

        $this->call('POST', '/webhook/whatsapp', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_HUB_SIGNATURE_256' => $signature,
        ], $body)->assertOk();

        $this->assertSame(StatusPemesanan::Dibatalkan, $pemesanan->fresh()->status);
        $this->assertSame('ditolak', Pembayaran::firstOrFail()->status);
    }

    public function test_nabila_seeder_creates_real_admin_login_and_matching_sample_bookings(): void
    {
        $this->seed(NabilaSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'nabila@nabilamakeup.id',
            'role' => 'super_admin',
            'aktif' => true,
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'admin@nabilamakeup.id',
            'role' => 'admin',
            'aktif' => true,
        ]);
        $this->assertGreaterThanOrEqual(6, Pemesanan::count());
    }

    public function test_status_details_require_matching_booking_code_and_phone(): void
    {
        $pemesanan = $this->buatPemesanan();

        $this->get(route('status.detail', $pemesanan->kode_booking))->assertForbidden();

        $this->post(route('status.cari'), [
            'kode_booking' => $pemesanan->kode_booking,
            'no_hp' => '081234567890',
        ])->assertRedirect(route('status.detail', $pemesanan->kode_booking));

        $this->get(route('status.detail', $pemesanan->kode_booking))->assertOk();
    }

    public function test_inactive_admin_cannot_login(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
            'aktif' => false,
        ]);

        $this->post(route('login.proses'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_operational_admin_cannot_open_superadmin_user_management(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'aktif' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.pengguna.index'))
            ->assertForbidden();
    }

    public function test_last_superadmin_cannot_demote_or_disable_own_account(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'aktif' => true,
        ]);

        $this->actingAs($superAdmin)
            ->put(route('admin.pengguna.update', $superAdmin), [
                'name' => $superAdmin->name,
                'email' => $superAdmin->email,
                'role' => 'admin',
                'aktif' => 1,
            ])
            ->assertSessionHasErrors('pengguna');

        $this->assertDatabaseHas('users', [
            'id' => $superAdmin->id,
            'role' => 'super_admin',
            'aktif' => true,
        ]);
    }

    public function test_package_slot_capacity_and_selected_makeup_artist_are_respected(): void
    {
        $paket = $this->buatPaket();
        $paket->update(['kapasitas_per_slot' => 2]);
        $pemesanan = $this->buatPemesanan($paket);

        $kalender = app(KalenderService::class);
        $tanggal = $pemesanan->tanggal_acara;

        $this->assertContains('09:00', $kalender->jamTersedia($tanggal, 120, null, 2));
        $this->assertNotContains('09:00', $kalender->jamTersedia($tanggal, 120, null, 1));

        $penata = PenataRias::create([
            'nama' => 'MUA Slot',
            'no_hp' => '628111111112',
            'spesialisasi' => 'Pengantin',
            'aktif' => true,
        ]);
        $pemesanan->update(['penata_rias_id' => $penata->id]);

        $this->assertContains('09:00', $kalender->jamTersedia($tanggal, 120, null, 2));
        $this->assertNotContains('09:00', $kalender->jamTersedia($tanggal, 120, null, 2, $penata->id));
    }

    public function test_automatic_whatsapp_setting_disables_outgoing_messages(): void
    {
        Pengaturan::simpan('pesan_otomatis', 0);

        $terkirim = app(WhatsAppService::class)->kirim(
            '6281234567890',
            'Pesan uji nonaktif.'
        );

        $this->assertFalse($terkirim);
        $this->assertDatabaseHas('log_whatsapp', [
            'arah' => 'keluar',
            'status' => 'nonaktif',
            'pesan' => 'Pesan uji nonaktif.',
        ]);
    }

    public function test_admin_cancellation_rejects_pending_payment_and_releases_slot(): void
    {
        $pemesanan = $this->buatPemesanan();
        $pembayaran = Pembayaran::create([
            'pemesanan_id' => $pemesanan->id,
            'jenis' => 'dp',
            'jumlah' => 30000,
            'bukti' => 'bukti-pembayaran/pending.pdf',
            'status' => 'menunggu_verifikasi',
        ]);
        $pemesanan->update(['status' => StatusPemesanan::MenungguVerifikasi, 'slot_dikunci_sampai' => null]);

        $admin = User::factory()->create(['role' => 'admin', 'aktif' => true]);

        $this->actingAs($admin)
            ->put(route('admin.pemesanan.status', $pemesanan), [
                'status' => 'dibatalkan',
                'keterangan' => 'Klien membatalkan acara.',
            ])
            ->assertRedirect();

        $this->assertSame(StatusPemesanan::Dibatalkan, $pemesanan->fresh()->status);
        $this->assertSame('ditolak', $pembayaran->fresh()->status);
        $this->assertNull($pemesanan->fresh()->slot_dikunci_sampai);
    }
}
