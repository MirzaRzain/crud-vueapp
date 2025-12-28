<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\PaypalController;
use App\Http\Controllers\Auth\AuthController;

Route::get('/', function () {
    return view('app');
});
Route::resource('books', BookController::class);
Route::post('auth/login', [AuthController::class, 'login']);
Route::post('auth/verify-otp', [AuthController::class, 'verifyOTP']);
Route::post('auth/register', [AuthController::class, 'register']);
Route::post('auth/logout', [AuthController::class, 'logout']);
// route payment gateway api
Route::post('/paypal/create-payment', [PaypalController::class, 'createPayment'])->name('paypal.create');
Route::get('/paypal/success', [PaypalController::class, 'success'])->name('paypal.success');
Route::get('/paypal/cancel', [PaypalController::class, 'cancel'])->name('paypal.cancel');
Route::get('/{any}', function () {
    return view('app');  // Mengarahkan ke index.blade.php
})->where('any', '.*');
