<?php

namespace App\Http\Controllers;

use App\Enums\StatusPemesanan;
use App\Models\LogWhatsapp;
use App\Models\Pemesanan;
use App\Services\KodeBookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class WhatsappWebhookController extends Controller
{
    public function verifikasi(Request $request)
    {
        $mode = $request->query('hub.mode', $request->query('hub_mode'));
        $token = $request->query('hub.verify_token', $request->query('hub_verify_token'));
        $challenge = $request->query('hub.challenge', $request->query('hub_challenge'));
        $tokenBenar = config('services.whatsapp.webhook_verify_token');

        if (filled($tokenBenar) && $mode === 'subscribe' && hash_equals((string) $tokenBenar, (string) $token)) {
            return response((string) $challenge, 200)->header('Content-Type', 'text/plain');
        }

        return response('Token verifikasi tidak cocok atau belum dikonfigurasi.', 403);
    }

    public function terima(Request $request)
    {
        $appSecret = config('services.whatsapp.app_secret');
        $signature = (string) $request->header('X-Hub-Signature-256', '');

        if (blank($appSecret)) {
            Log::warning('Webhook WhatsApp ditolak: WHATSAPP_APP_SECRET belum dikonfigurasi.');

            return response()->json(['status' => 'webhook belum dikonfigurasi'], 503);
        }

        $signatureBenar = 'sha256='.hash_hmac('sha256', $request->getContent(), $appSecret);
        if (! $signature || ! hash_equals($signatureBenar, $signature)) {
            return response()->json(['status' => 'signature tidak valid'], 403);
        }

        $payload = $request->json()->all();
        $pesan = data_get($payload, 'entry.0.changes.0.value.messages.0');

        if (! $pesan) {
            return response()->json(['status' => 'diabaikan']);
        }

        $nomor = KodeBookingService::normalisasiNomor((string) ($pesan['from'] ?? ''));
        $teks = trim((string) data_get($pesan, 'text.body', ''));

        $pemesanan = null;
        if (preg_match('/NM-?[A-Z0-9]{6}/i', $teks, $match)) {
            $pemesanan = Pemesanan::with('klien')
                ->where('kode_booking', KodeBookingService::dinormalisasi($match[0]))
                ->first();
        }

        LogWhatsapp::create([
            'pemesanan_id' => $pemesanan?->id,
            'nomor' => $nomor,
            'arah' => 'masuk',
            'pesan' => $teks !== '' ? $teks : '[Pesan tanpa teks]',
            'status' => 'diterima',
            'respons' => json_encode(['message_id' => data_get($pesan, 'id')]),
        ]);

        $perintah = Str::lower(Str::before($teks, ' '));
        $nomorCocok = $pemesanan && hash_equals(
            KodeBookingService::normalisasiNomor($pemesanan->klien->no_hp),
            $nomor
        );

        $bolehBatal = $nomorCocok
            && $perintah === 'batal'
            && in_array($pemesanan->status, [
                StatusPemesanan::MenungguPembayaran,
                StatusPemesanan::MenungguVerifikasi,
            ], true);

        if ($bolehBatal) {
            DB::transaction(function () use ($pemesanan) {
                $terkunci = Pemesanan::whereKey($pemesanan->id)->lockForUpdate()->firstOrFail();
                if (in_array($terkunci->status, [StatusPemesanan::MenungguPembayaran, StatusPemesanan::MenungguVerifikasi], true)) {
                    $terkunci->ubahStatus(StatusPemesanan::Dibatalkan, 'klien', 'Pembatalan dikonfirmasi melalui WhatsApp dari nomor terdaftar.');
                    $terkunci->pembayaran()->where('status', 'menunggu_verifikasi')->update([
                        'status' => 'ditolak',
                        'catatan_admin' => 'Pemesanan dibatalkan oleh klien melalui WhatsApp.',
                    ]);
                    $terkunci->update(['slot_dikunci_sampai' => null]);
                }
            });
        }

        Log::info('Pesan WhatsApp masuk diproses', [
            'nomor_terdaftar' => (bool) $nomorCocok,
            'ada_kode_booking' => (bool) $pemesanan,
        ]);

        return response()->json(['status' => 'ok']);
    }
}
