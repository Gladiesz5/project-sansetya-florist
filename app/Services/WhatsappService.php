<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Pengiriman pesan WhatsApp Business API.
 *
 * Mode diatur di .env (WHATSAPP_MODE):
 *   simulasi        : pesan hanya ditulis ke storage/logs/laravel.log, dianggap terkirim (default, untuk pengembangan)
 *   simulasi_gagal  : selalu gagal, untuk menguji alur "notifikasi WhatsApp gagal terkirim"
 *   live            : kirim sungguhan ke WhatsApp Cloud API (butuh WHATSAPP_TOKEN dan WHATSAPP_PHONE_ID)
 */
class WhatsappService
{
    // Mengembalikan true jika pesan terkirim, false jika gagal
    public static function kirim($nomor, $isi)
    {
        $nomor = self::normalisasi($nomor);

        if (!$nomor || !$isi) {
            return false;
        }

        $mode = config('services.whatsapp.mode', 'simulasi');

        if ($mode === 'simulasi') {
            Log::info("[WhatsApp simulasi] ke {$nomor}: {$isi}");
            return true;
        }

        if ($mode === 'simulasi_gagal') {
            Log::info("[WhatsApp simulasi gagal] ke {$nomor}: {$isi}");
            return false;
        }

        try {
            $token   = config('services.whatsapp.token');
            $phoneId = config('services.whatsapp.phone_id');
            $versi   = config('services.whatsapp.version', 'v19.0');

            if (!$token || !$phoneId) {
                return false;
            }

            $respon = Http::withToken($token)
                ->timeout(10)
                ->post("https://graph.facebook.com/{$versi}/{$phoneId}/messages", [
                    'messaging_product' => 'whatsapp',
                    'to'                => $nomor,
                    'type'              => 'text',
                    'text'              => ['body' => $isi],
                ]);

            return $respon->successful();
        } catch (\Throwable $e) {
            Log::warning('Pengiriman WhatsApp gagal: ' . $e->getMessage());
            return false;
        }
    }

    // 08xxxx -> 628xxxx, hanya angka
    private static function normalisasi($nomor)
    {
        $nomor = preg_replace('/\D+/', '', (string) $nomor);

        if ($nomor === '') {
            return null;
        }

        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }

        return $nomor;
    }
}
