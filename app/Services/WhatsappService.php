<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Pengiriman pesan WhatsApp Business API (WhatsApp Cloud API).
 *
 * Mode diatur di .env (WHATSAPP_MODE):
 *   simulasi        : pesan hanya ditulis ke storage/logs/laravel.log, dianggap terkirim (default, untuk pengembangan)
 *   simulasi_gagal  : selalu gagal, untuk menguji alur "pengiriman gagal"
 *   live            : kirim sungguhan ke WhatsApp Cloud API (butuh WHATSAPP_TOKEN dan WHATSAPP_PHONE_ID)
 *
 * Pesan di luar jendela percakapan 24 jam wajib memakai template yang sudah disetujui Meta.
 * Jika nama template untuk $template diisi di .env, pesan dikirim sebagai template
 * dengan isi pesan sebagai parameter {{1}}; jika kosong, dikirim sebagai teks biasa.
 */
class WhatsappService
{
    // Mengembalikan true jika pesan terkirim, false jika gagal
    // $template: promo | permintaan_diterima | disetujui | ditolak (opsional)
    public static function kirim($nomor, $isi, $template = null)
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
                ->post("https://graph.facebook.com/{$versi}/{$phoneId}/messages", self::susunPayload($nomor, $isi, $template));

            if (!$respon->successful()) {
                Log::warning('WhatsApp API menolak pesan: ' . $respon->body());
            }

            return $respon->successful();
        } catch (\Throwable $e) {
            Log::warning('Pengiriman WhatsApp gagal: ' . $e->getMessage());
            return false;
        }
    }

    // Template jika namanya diisi di .env, selain itu teks biasa
    private static function susunPayload($nomor, $isi, $template)
    {
        $namaTemplate = $template ? config("services.whatsapp.templates.{$template}") : null;

        if ($namaTemplate) {
            return [
                'messaging_product' => 'whatsapp',
                'to'                => $nomor,
                'type'              => 'template',
                'template'          => [
                    'name'       => $namaTemplate,
                    'language'   => ['code' => config('services.whatsapp.language', 'id')],
                    'components' => [[
                        'type'       => 'body',
                        'parameters' => [['type' => 'text', 'text' => self::rapikanParameter($isi)]],
                    ]],
                ],
            ];
        }

        return [
            'messaging_product' => 'whatsapp',
            'to'                => $nomor,
            'type'              => 'text',
            'text'              => ['body' => $isi],
        ];
    }

    // Parameter template tidak boleh berisi baris baru, tab, atau 4 spasi berurutan
    private static function rapikanParameter($isi)
    {
        $isi = preg_replace('/\s+/', ' ', (string) $isi);

        return mb_substr(trim($isi), 0, 1000);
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