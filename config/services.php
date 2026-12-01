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

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'carto' => [
        'basemap_key' => env('CARTO_BASEMAP_KEY'),
    ],

    /*
    |--------------------------------------------------------------------------
    | WhatsApp Cloud API (notifikasi dua arah)
    |--------------------------------------------------------------------------
    | Kosongkan token bila belum ada; sistem otomatis memakai tautan wa.me.
    */
    'whatsapp' => [
        'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID'),
        'waba_id' => env('WHATSAPP_WABA_ID'),
        'token' => env('WHATSAPP_TOKEN'),
        'app_secret' => env('WHATSAPP_APP_SECRET'),
        'version' => env('WHATSAPP_API_VERSION', 'v21.0'),
        'reminder_template' => env('WHATSAPP_REMINDER_TEMPLATE', 'pengingat_acara'),
        'reminder_language' => env('WHATSAPP_REMINDER_LANGUAGE', 'id'),
        'nomor' => env('WHATSAPP_NUMBER', '6285360868689'),
        'webhook_verify_token' => env('WHATSAPP_VERIFY_TOKEN'),
    ],

    'nabila' => [
        'nomor_wa' => env('WHATSAPP_NUMBER', '6285360868689'),
        'instagram' => env('NABILA_INSTAGRAM', 'https://instagram.com/nabilamakeup'),
        'alamat' => env('NABILA_ALAMAT', 'Banda Aceh, Aceh'),
    ],

];
