<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Botble\Setting\Models\Setting;

// Only essential settings - no complex arrays
$settings = [
    'payment_mpesa_name' => 'M-Pesa',
    'payment_mpesa_description' => 'Pay with M-Pesa mobile money',
    'payment_mpesa_status' => '0',  // Disabled by default
    'payment_mpesa_consumer_key' => 'sAB2U8S2AE5JXOuTYRg0Kf8JqfBceSrV7IUENi6CEvxa6lQW',
    'payment_mpesa_consumer_secret' => '0M5t598r9GVEDLA5cWGHv4uQMh8mdSTkjS7tkHPXonldM5jtaD0IHTdbYQSevCN9',
    'payment_mpesa_shortcode' => '174379',
    'payment_mpesa_passkey' => 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919',
    'payment_mpesa_environment' => 'sandbox',
];

foreach ($settings as $key => $value) {
    Setting::query()->updateOrCreate(
        ['key' => $key],
        ['value' => $value]
    );
}

echo "✅ Clean M-Pesa settings created\n";
