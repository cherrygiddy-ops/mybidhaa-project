<?php

return [
    'name' => 'M-Pesa',
    'description' => 'Pay securely with M-Pesa mobile money',
    'consumer_key' => env('MPESA_CONSUMER_KEY', ''),
    'consumer_secret' => env('MPESA_CONSUMER_SECRET', ''),
    'shortcode' => env('MPESA_SHORTCODE', ''),
    'passkey' => env('MPESA_PASSKEY', ''),
    'environment' => env('MPESA_ENVIRONMENT', 'sandbox'),
    'callback_url' => env('MPESA_CALLBACK_URL', ''),
];
