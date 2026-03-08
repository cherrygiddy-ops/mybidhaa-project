<?php

require __DIR__ . '/vendor/autoload.php';

// Manually register the M-Pesa namespace
spl_autoload_register(function ($class) {
    $prefix = 'Botble\\Mpesa\\';
    $base_dir = __DIR__ . '/platform/plugins/mpesa/src/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

echo "✅ M-Pesa classes registered manually\n";
echo "Testing class loading:\n";
echo "- MpesaServiceProvider: " . (class_exists('Botble\\Mpesa\\Providers\\MpesaServiceProvider') ? '✓' : '✗') . "\n";
echo "- MpesaPaymentService: " . (class_exists('Botble\\Mpesa\\Services\\MpesaPaymentService') ? '✓' : '✗') . "\n";
