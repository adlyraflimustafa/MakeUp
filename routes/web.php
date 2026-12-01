<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PortofolioController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\WhatsappWebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Sisi Klien (tanpa akun / tanpa login)
|--------------------------------------------------------------------------
*/
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/katalog', [BerandaController::class, 'katalog'])->name('katalog');
Route::get('/katalog/{paket:slug}', [BerandaController::class, 'detailPaket'])->name('katalog.detail');
Route::get('/portofolio', [PortofolioController::class, 'index'])->name('portofolio');
Route::get('/tentang', [BerandaController::class, 'tentang'])->name('tentang');

// Pemesanan mandiri tanpa login
Route::get('/pesan', [BookingController::class, 'form'])->name('booking.form');
Route::post('/pesan', [BookingController::class, 'simpan'])->name('booking.simpan');
Route::get('/pesan/jadwal', [BookingController::class, 'jam'])->name('booking.jam');
Route::get('/pesan/selesai/{kode}', [BookingController::class, 'selesai'])->name('booking.selesai');

// Cek status & unggah bukti via kode booking + nomor HP
Route::get('/status', [StatusController::class, 'form'])->name('status.form');
Route::post('/status', [StatusController::class, 'cari'])->name('status.cari');
Route::get('/status/{kode}', [StatusController::class, 'detail'])->name('status.detail');
Route::post('/status/{kode}/bukti', [StatusController::class, 'unggahBukti'])->name('status.bukti');
Route::post('/status/{kode}/ulasan', [StatusController::class, 'kirimUlasan'])->name('status.ulasan');

// Webhook WhatsApp Cloud API (verifikasi + pesan masuk)
Route::get('/webhook/whatsapp', [WhatsappWebhookController::class, 'verifikasi'])->name('whatsapp.verifikasi');
Route::post('/webhook/whatsapp', [WhatsappWebhookController::class, 'terima'])->name('whatsapp.terima');

/*
|--------------------------------------------------------------------------
| Dasbor Admin (login)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'form'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DasborController::class, 'index'])->name('dasbor');

    Route::resource('paket', Admin\PaketController::class)->except(['show']);
    Route::resource('kategori', Admin\KategoriController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('layanan-tambahan', Admin\LayananTambahanController::class)->parameters(['layanan-tambahan' => 'layananTambahan'])->only(['index', 'store', 'update', 'destroy']);
    Route::resource('penata-rias', Admin\PenataRiasController::class)->parameters(['penata-rias' => 'penataRias'])->only(['index', 'store', 'update', 'destroy']);
    Route::get('penugasan', [Admin\PenugasanController::class, 'index'])->name('penugasan.index');
    Route::post('penugasan/{pemesanan}', [Admin\PenugasanController::class, 'tugaskan'])->name('penugasan.tugaskan');

    Route::get('jadwal', [Admin\JadwalController::class, 'index'])->name('jadwal.index');
    Route::post('jadwal/blokir', [Admin\JadwalController::class, 'simpanBlokir'])->name('jadwal.blokir');
    Route::delete('jadwal/blokir/{blokir}', [Admin\JadwalController::class, 'hapusBlokir'])->name('jadwal.blokir.hapus');
    Route::put('jadwal/pengaturan', [Admin\JadwalController::class, 'simpanPengaturan'])->name('jadwal.pengaturan');

    Route::get('pemesanan', [Admin\PemesananController::class, 'index'])->name('pemesanan.index');
    Route::get('pemesanan/{pemesanan}', [Admin\PemesananController::class, 'show'])->name('pemesanan.show');
    Route::put('pemesanan/{pemesanan}/status', [Admin\PemesananController::class, 'ubahStatus'])->name('pemesanan.status');
    Route::put('pemesanan/{pemesanan}/jadwal', [Admin\PemesananController::class, 'ubahJadwal'])->name('pemesanan.jadwal');

    Route::get('pembayaran', [Admin\PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::put('pembayaran/{pembayaran}/verifikasi', [Admin\PembayaranController::class, 'verifikasi'])->name('pembayaran.verifikasi');
    Route::put('pembayaran/{pembayaran}/tolak', [Admin\PembayaranController::class, 'tolak'])->name('pembayaran.tolak');

    Route::resource('portfolio', Admin\PortofolioController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('galeri-pemesanan', [Admin\GaleriController::class, 'index'])->name('galeri.index');
    Route::post('galeri-pemesanan/{pemesanan}', [Admin\GaleriController::class, 'simpan'])->name('galeri.simpan');
    Route::post('galeri-pemesanan/{portofolio}/tampilkan', [Admin\GaleriController::class, 'tampilkan'])->name('galeri.tampil');
    Route::delete('galeri-pemesanan/{portofolio}', [Admin\GaleriController::class, 'hapus'])->name('galeri.hapus');

    Route::get('ulasan', [Admin\UlasanController::class, 'index'])->name('ulasan.index');
    Route::put('ulasan/{ulasan}/moderasi', [Admin\UlasanController::class, 'moderasi'])->name('ulasan.moderasi');
    Route::delete('ulasan/{ulasan}', [Admin\UlasanController::class, 'destroy'])->name('ulasan.destroy');

    Route::get('laporan', [Admin\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('pendapatan', [Admin\PendapatanController::class, 'index'])->name('pendapatan.index');
    Route::get('pengaturan', [Admin\PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('pengaturan', [Admin\PengaturanController::class, 'simpan'])->name('pengaturan.simpan');
});

Route::middleware(['auth', 'admin.super'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('pengguna', Admin\PenggunaController::class)->except(['show']);
});
