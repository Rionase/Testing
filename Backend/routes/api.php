<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\OrderController;

Route::get('landing', [Controller::class, 'getLanding']);

Route::prefix('auth')->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('google', [AuthController::class, 'google']);
    Route::post('admin/login', [AuthController::class, 'adminLogin']);
    Route::post('logout', [AuthController::class, 'logout']);
});

Route::prefix('product')->group(function () {
    Route::get('', [ProductController::class, 'getProduct']);
    Route::get('{id}', [ProductController::class, 'getProductDetail']);
    Route::post('', [ProductController::class, 'insertProduct']);
});

Route::prefix('order')->group(function () {
    Route::get('', [OrderController::class, 'getOrder']);
    Route::get('{id}', [OrderController::class, 'getOrderDetail']);
    Route::post('', [OrderController::class, 'insertOrder']);
});

Route::prefix('midtrans')->group(function() {
    Route::get('payment/{id_order}', [MidtransController::class, 'getPayment']);
    Route::post('payment-notification', [MidtransController::class, 'insertPaymentNotification']);

    if (app()->isLocal()) {
        Route::post('transaction', [MidtransController::class, 'insertTransaction']);
    }
});
