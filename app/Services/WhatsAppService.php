<?php

namespace App\Services;

use App\Models\LogWhatsapp;
use App\Models\Pemesanan;
use App\Models\Pengaturan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * WhatsApp Cloud API (dua arah) untuk konfirmasi pemesanan, verifikasi bukti pembayaran,
 * dan permintaan ulasan.
 * Bila token belum diisi, sistem jatuh ke mode tautan wa.me sehingga demo tetap berjalan.
 */
class WhatsAppService
{
    public function terkonfigurasi(): bool
    {
        return filled(config('services.whatsapp.token')) && filled(config('services.whatsapp.phone_number_id'));
    }

    /**
     * Buat tautan WhatsApp dengan nomor yang dinormalisasi.
     * Digunakan sebagai alternatif saat Cloud API belum dikonfigurasi.
     */
    public function tautan(string $nomor, string $pesan): string
    {
        $nomor = preg_replace('/\D+/', '', $nomor) ?? '';
        if (str_starts_with($nomor, '0')) {
            $nomor = '62'.substr($nomor, 1);
        }

        return 'https://wa.me/'.$nomor.'?text='.rawurlencode($pesan);
    }

    /**
     * Kirim notifikasi melalui WhatsApp Cloud API.
     * Dalam mode testing dan saat API belum siap, pesan dicatat sebagai mode tautan
     * agar test tidak pernah mengirim pesan sungguhan.
     */
    public function kirim(string $nomor, string $pesan, ?Pemesanan $pemesanan = null): bool
    {
        $nomor = preg_replace('/\D+/', '', $nomor) ?? '';
        if (str_starts_with($nomor, '0')) {
            $nomor = '62'.substr($nomor, 1);
        }

        if (! (bool) Pengaturan::ambil('pesan_otomatis', 1)) {
            $this->catatPesan($nomor, $pesan, 'nonaktif', null, $pemesanan);

            return false;
        }

        if (! $this->terkonfigurasi() || app()->environment('testing')) {
            $this->catatPesan($nomor, $pesan, 'mode_tautan', null, $pemesanan);

            return false;
        }

        try {
            $url = 'https://graph.facebook.com/'
                .config('services.whatsapp.version', 'v21.0')
                .'/'.config('services.whatsapp.phone_number_id').'/messages';

            $response = Http::withToken(config('services.whatsapp.token'))
                ->acceptJson()
                ->timeout(15)
                ->post($url, [
                    'messaging_product' => 'whatsapp',
                    'recipient_type' => 'individual',
                    'to' => $nomor,
                    'type' => 'text',
                    'text' => [
                        'preview_url' => false,
                        'body' => $pesan,
                    ],
                ]);

            $berhasil = $response->successful();
            $this->catatPesan(
                $nomor,
                $pesan,
                $berhasil ? 'terkirim' : 'gagal',
                $response->body(),
                $pemesanan
            );

            if (! $berhasil) {
                Log::warning('WhatsApp Cloud API gagal mengirim pesan.', [
                    'status' => $response->status(),
                    'respons' => $response->body(),
                ]);
            }

            return $berhasil;
        } catch (\Throwable $e) {
            $this->catatPesan($nomor, $pesan, 'gagal', $e->getMessage(), $pemesanan);
            Log::warning('WhatsApp Cloud API tidak dapat dihubungi.', [
                'exception' => $e->getMessage(),
            ]);

            return false;
        }
    }

    private function catatPesan(
        string $nomor,
        string $pesan,
        string $status,
        ?string $respons,
        ?Pemesanan $pemesanan
    ): void {
        LogWhatsapp::create([
            'pemesanan_id' => $pemesanan?->id,
            'nomor' => $nomor,
            'arah' => 'keluar',
            'pesan' => $pesan,
            'status' => $status,
            'respons' => $respons,
        ]);
    }

    // ---------- Template pesan ----------

    public function pesanPemesananDibuat(Pemesanan $p): string
    {
        return implode("\n", [
            '*Nabila Make Up — Pemesanan Diterima*',
            'Kode Booking: *'.$p->kode_booking.'*',
            'Paket: '.$p->paket->nama,
            'Tanggal: '.$p->tanggal_acara->translatedFormat('l, d F Y').' pukul '.substr($p->jam_acara, 0, 5),
            'Lokasi: '.($p->home_service ? 'Home service — '.$p->lokasi : 'Studio Nabila Make Up'),
            'Total: Rp '.number_format((float) $p->total, 0, ',', '.'),
            'DP ('.$p->persenDp().'%): Rp '.number_format($p->jumlahDp(), 0, ',', '.'),
            '',
            'Mohon unggah bukti pembayaran DP sebelum '.optional($p->slot_dikunci_sampai)->translatedFormat('d M Y H:i').' agar jadwal tidak dilepas.',
            'Pantau status: '.route('status.form').' (masukkan kode booking).',
            '*Jangan membagikan kode booking & token kepada orang lain.*',
        ]);
    }

    public function pesanBuktiDiterima(Pemesanan $p, float $jumlah): string
    {
        return implode("\n", [
            '*Nabila Make Up*',
            'Bukti pembayaran atas kode *'.$p->kode_booking.'* telah kami terima (Rp '.number_format($jumlah, 0, ',', '.').').',
            'Bukti sedang diperiksa admin. Status pemesanan saat ini: *'.$p->status->label().'*.',
        ]);
    }

    public function pesanStatusBaru(Pemesanan $p): string
    {
        return implode("\n", [
            '*Nabila Make Up — Perubahan Status*',
            'Kode Booking: *'.$p->kode_booking.'*',
            'Status terbaru: *'.$p->status->label().'*',
            'Tanggal acara: '.$p->tanggal_acara->translatedFormat('d F Y').' pukul '.substr($p->jam_acara, 0, 5),
            'Sisa pembayaran: Rp '.number_format($p->sisaBayar(), 0, ',', '.'),
        ]);
    }

    public function pesanPermintaanUlasan(Pemesanan $p): string
    {
        return implode("\n", [
            '*Terima kasih sudah merias bersama Nabila Make Up*',
            'Kode: '.$p->kode_booking,
            'Bagaimana pengalaman Anda? Beri ulasan di '.route('status.form').' agar kami bisa terus meningkatkan layanan.',
        ]);
    }
}
