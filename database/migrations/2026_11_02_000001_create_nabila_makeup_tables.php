<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Peran pengguna: super_admin/pemilik, admin operasional, penata rias (opsional login)
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('admin')->after('email');
            $table->string('no_hp', 20)->nullable()->after('role');
            $table->boolean('aktif')->default(true)->after('no_hp');
        });

        // Kategori layanan: Pengantin, Wisuda, Acara Formal, Sesi Foto, Acara Keluarga
        Schema::create('kategori_layanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->text('deskripsi')->nullable();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });

        // Paket riasan
        Schema::create('paket_layanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategori_layanan')->cascadeOnDelete();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 12, 2);
            $table->unsignedSmallInteger('durasi_menit')->default(120);
            $table->unsignedTinyInteger('kapasitas_per_slot')->default(1);
            $table->boolean('home_service')->default(true);
            $table->boolean('aktif')->default(true);
            $table->string('gambar')->nullable();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });

        // Layanan tambahan (hair do, aksesori, transportasi...)
        Schema::create('layanan_tambahan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 12, 2)->default(0);
            $table->boolean('per_orang')->default(false);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // Penata rias (dikelola sebagai data penugasan)
        Schema::create('penata_rias', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('no_hp', 20)->nullable();
            $table->string('spesialisasi')->nullable();
            $table->text('bio')->nullable();
            $table->string('foto')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // Portofolio dokumentasi hasil riasan
        Schema::create('portofolio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->nullable()->constrained('kategori_layanan')->nullOnDelete();
            $table->foreignId('penata_rias_id')->nullable()->constrained('penata_rias')->nullOnDelete();
            $table->string('judul');
            $table->string('tema')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('gambar');
            $table->boolean('tampil')->default(true);   // hasil moderasi ulasan/publikasi
            $table->boolean('unggulan')->default(false);
            $table->timestamps();
        });

        // Pengaturan sistem: kuota harian, jam operasional, DP, batas kunci slot, dsb.
        Schema::create('pengaturan', function (Blueprint $table) {
            $table->id();
            $table->string('kunci')->unique();
            $table->text('nilai')->nullable();
            $table->timestamps();
        });

        // Blokir tanggal (libur / keperluan pribadi)
        Schema::create('blokir_jadwal', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->string('alasan')->nullable();
            $table->timestamps();
        });

        // Klien (terbentuk otomatis dari formulir, tanpa akun)
        Schema::create('klien', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('no_hp', 20)->index();
            $table->string('email')->nullable();
            $table->text('catatan_khusus')->nullable();   // kondisi kulit / alergi
            $table->timestamps();
        });

        // Pemesanan tanpa akun + kode booking
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking', 16)->unique();
            $table->string('token_akses', 64)->index();   // pengaman penelusuran status
            $table->foreignId('klien_id')->constrained('klien');
            $table->foreignId('paket_id')->constrained('paket_layanan');
            $table->foreignId('penata_rias_id')->nullable()->constrained('penata_rias')->nullOnDelete();
            $table->date('tanggal_acara')->index();
            $table->time('jam_acara');
            $table->unsignedSmallInteger('durasi_menit')->default(120);
            $table->unsignedTinyInteger('jumlah_orang')->default(1);
            $table->string('lokasi')->nullable();
            $table->boolean('home_service')->default(false);
            $table->string('zona_transport')->nullable();
            $table->decimal('biaya_transport', 12, 2)->default(0);
            $table->decimal('total_layanan', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->decimal('dp_dibayar', 12, 2)->default(0);
            $table->string('status')->default('menunggu_pembayaran')->index();
            $table->text('catatan')->nullable();
            $table->timestamp('slot_dikunci_sampai')->nullable();   // batas waktu kunci slot
            $table->timestamps();
        });

        // Rincian layanan tambahan per pemesanan
        Schema::create('pemesanan_layanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemesanan_id')->constrained('pemesanan')->cascadeOnDelete();
            $table->foreignId('layanan_tambahan_id')->constrained('layanan_tambahan');
            $table->unsignedTinyInteger('jumlah')->default(1);
            $table->decimal('harga', 12, 2)->default(0);
            $table->timestamps();
        });

        // Pembayaran: DP & pelunasan, verifikasi admin berdasarkan bukti WhatsApp
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemesanan_id')->constrained('pemesanan')->cascadeOnDelete();
            $table->string('jenis')->default('dp');        // dp / pelunasan
            $table->decimal('jumlah', 12, 2);
            $table->string('bukti')->nullable();           // path file bukti
            $table->string('status')->default('menunggu_verifikasi'); // menunggu_verifikasi / terverifikasi / ditolak
            $table->text('catatan_admin')->nullable();
            $table->timestamp('diverifikasi_pada')->nullable();
            $table->timestamps();
        });

        // Riwayat perubahan status pemesanan
        Schema::create('riwayat_status', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemesanan_id')->constrained('pemesanan')->cascadeOnDelete();
            $table->string('status_lama')->nullable();
            $table->string('status_baru');
            $table->string('oleh')->default('sistem');     // sistem / admin / klien
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // Ulasan klien (setelah acara selesai)
        Schema::create('ulasan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemesanan_id')->unique()->constrained('pemesanan')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('isi')->nullable();
            $table->boolean('tampil')->default(false);
            $table->timestamps();
        });

        // Log notifikasi WhatsApp
        Schema::create('log_whatsapp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemesanan_id')->nullable()->constrained('pemesanan')->nullOnDelete();
            $table->string('nomor', 20);
            $table->string('arah')->default('keluar');     // keluar / masuk
            $table->text('pesan');
            $table->string('status')->default('menunggu'); // menunggu / terkirim / gagal / mode_tautan
            $table->text('respons')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_whatsapp');
        Schema::dropIfExists('ulasan');
        Schema::dropIfExists('riwayat_status');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('pemesanan_layanan');
        Schema::dropIfExists('pemesanan');
        Schema::dropIfExists('klien');
        Schema::dropIfExists('blokir_jadwal');
        Schema::dropIfExists('pengaturan');
        Schema::dropIfExists('portofolio');
        Schema::dropIfExists('penata_rias');
        Schema::dropIfExists('layanan_tambahan');
        Schema::dropIfExists('paket_layanan');
        Schema::dropIfExists('kategori_layanan');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'no_hp', 'aktif']);
        });
    }
};
