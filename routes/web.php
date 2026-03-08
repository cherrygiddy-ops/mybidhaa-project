<?php


// M-Pesa Test Route (Remove in production)
Route::get('/test-mpesa', function() {
    $settings = [
        'status' => get_payment_setting('status', 'mpesa'),
        'name' => get_payment_setting('name', 'mpesa'),
        'consumer_key' => get_payment_setting('consumer_key', 'mpesa') ? '✓ Set' : '✗ Not set',
        'consumer_secret' => get_payment_setting('consumer_secret', 'mpesa') ? '✓ Set' : '✗ Not set',
        'shortcode' => get_payment_setting('shortcode', 'mpesa'),
        'passkey' => get_payment_setting('passkey', 'mpesa') ? '✓ Set' : '✗ Not set',
        'environment' => get_payment_setting('environment', 'mpesa'),
    ];
    
    return response()->json([
        'message' => 'M-Pesa Plugin Status',
        'plugin_exists' => file_exists(platform_path('plugins/mpesa')),
        'service_provider_exists' => class_exists('Botble\Mpesa\Providers\MpesaServiceProvider'),
        'payment_service_exists' => class_exists('Botble\Mpesa\Services\MpesaPaymentService'),
        'settings' => $settings,
    ], 200, [], JSON_PRETTY_PRINT);
});
