<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/orders/{order:invoice_number}', [OrderController::class, 'show'])->name('orders.show');

Route::get('/payment/success', function () {
    echo 'sukses, tunggu aktivasi';
});

Route::post('/payment/callback', [PaymentController::class, 'handdleCallback'])->name('payment.callback');