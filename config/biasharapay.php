<?php

return [
    'api_url'      => env('BIASHARAPAY_API_URL', 'https://biasharapay.com/api/v1/initiate-payment'),
    'verify_url'   => env('BIASHARAPAY_VERIFY_URL', 'https://biasharapay.com/api/v1/verify-payment'),
    'environment'  => env('BIASHARAPAY_ENVIRONMENT', 'production'),
    'merchant_key' => env('BIASHARAPAY_MERCHANT_KEY', ''),
    'api_key'      => env('BIASHARAPAY_API_KEY', ''),
    'secret_key'   => env('BIASHARAPAY_SECRET_KEY', ''),
];
