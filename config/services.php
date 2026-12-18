<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    // WhatsApp Business API (notifikasi custom order)
        'whatsapp' => [
        'mode'     => env('WHATSAPP_MODE', 'simulasi'),
        'token'    => env('WHATSAPP_TOKEN'),
        'phone_id' => env('WHATSAPP_PHONE_ID'),
        'version'  => env('WHATSAPP_API_VERSION', 'v19.0'),
        'language' => env('WHATSAPP_LANGUAGE', 'id'),
        'templates' => [
            'promo'               => env('WHATSAPP_TEMPLATE_PROMO'),
            'permintaan_diterima' => env('WHATSAPP_TEMPLATE_PERMINTAAN_DITERIMA'),
            'disetujui'           => env('WHATSAPP_TEMPLATE_DISETUJUI'),
            'ditolak'             => env('WHATSAPP_TEMPLATE_DITOLAK'),
        ],
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // Midtrans Payment Gateway
    'midtrans' => [
        'merchant_id' => env('MIDTRANS_MERCHANT_ID'),
        'client_key' => env('MIDTRANS_CLIENT_KEY'),
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'signature_secret_key' => env('MIDTRANS_SIGNATURE_SECRET_KEY'),
        'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
        'is_sanitized' => env('MIDTRANS_IS_SANITIZED', true),
        'is_3ds' => env('MIDTRANS_IS_3DS', true),
    ],

];