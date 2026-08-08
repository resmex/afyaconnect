<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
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

    'biasharapay' => [
        'api_url'      => env('BIASHARAPAY_API_URL', 'https://biasharapay.com/api/v1/initiate-payment'),
        'verify_url'   => env('BIASHARAPAY_VERIFY_URL', 'https://biasharapay.com/api/v1/verify-payment'),
        'environment'  => env('BIASHARAPAY_ENVIRONMENT', 'production'),
        'merchant_key' => env('BIASHARAPAY_MERCHANT_KEY'),
        'api_key'      => env('BIASHARAPAY_API_KEY'),
        'secret_key'   => env('BIASHARAPAY_SECRET_KEY'),
        'sandbox_fallback' => env('BIASHARAPAY_SANDBOX_FALLBACK', env('APP_ENV', 'production') === 'local'),
    ],

    'google_maps' => [
        'key' => env('GOOGLE_MAPS_API_KEY'),
    ],

];
