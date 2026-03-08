<?php

use Botble\Mpesa\Http\Controllers\MpesaController;
use Illuminate\Support\Facades\Route;

Route::group(['namespace' => 'Botble\Mpesa\Http\Controllers', 'middleware' => ['web', 'core']], function () {
    Route::group(['prefix' => 'mpesa'], function () {
        Route::post('payment', [MpesaController::class, 'processPayment'])->name('mpesa.payment');
        Route::post('callback', [MpesaController::class, 'callback'])->name('mpesa.callback');
        Route::get('status/{orderId}', [MpesaController::class, 'checkStatus'])->name('mpesa.status');
    });
});
