<?php

return [
    /*
    |--------------------------------------------------------------------------
    | PhonePe Payment Gateway Configuration
    |--------------------------------------------------------------------------
    | Client ID     : HELONLINE_26032017463902
    | Client Version: 1
    | Set your Client Secret in .env as PHONEPE_CLIENT_SECRET
    */

    'client_id'      => env('PHONEPE_CLIENT_ID', 'HELONLINE_26032017463902'),
    'client_secret'  => env('PHONEPE_CLIENT_SECRET', ''),
    'client_version' => env('PHONEPE_CLIENT_VERSION', 1),
    'env'            => env('PHONEPE_ENV', 'UAT'), // UAT or PRODUCTION

    // PhonePe API Base URLs
    'base_url' => [
        'UAT'        => 'https://api-preprod.phonepe.com/apis/pg-sandbox',
        'PRODUCTION' => 'https://api.phonepe.com/apis/hermes',
    ],

    // OAuth Token URL
    'token_url' => [
        'UAT'        => 'https://api-preprod.phonepe.com/apis/pg-sandbox/v1/oauth/token',
        'PRODUCTION' => 'https://api.phonepe.com/apis/hermes/v1/oauth/token',
    ],

    // Redirect & Callback URLs (set these in .env)
    'redirect_url' => env('PHONEPE_REDIRECT_URL', 'http://localhost:8000/payment/callback'),
    'callback_url'  => env('PHONEPE_CALLBACK_URL', 'http://localhost:8000/payment/webhook'),

    'currency' => 'INR',
];
