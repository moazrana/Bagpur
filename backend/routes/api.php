<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/settings', [ShopController::class, 'settings']);
Route::get('/products', [ShopController::class, 'products']);
Route::get('/products/{slug}', [ShopController::class, 'product']);
Route::post('/coupons/check', [ShopController::class, 'checkCoupon'])->middleware('throttle:20,1');
Route::post('/orders', [OrderController::class, 'store'])->middleware('throttle:10,1');
Route::post('/orders/track', [OrderController::class, 'track'])->middleware('throttle:20,1');

Route::prefix('admin')->group(function () {
    Route::post('/login', [Admin\AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [Admin\AuthController::class, 'me']);
        Route::post('/logout', [Admin\AuthController::class, 'logout']);
        Route::post('/password', [Admin\AuthController::class, 'password']);
        Route::get('/dashboard', Admin\DashboardController::class);
        Route::apiResource('products', Admin\ProductController::class);
        Route::post('/products/{product}/images', [Admin\ProductController::class, 'uploadImages']);
        Route::delete('/products/{product}/images/{image}', [Admin\ProductController::class, 'deleteImage']);
        Route::post('/products/{product}/images/{image}/cover', [Admin\ProductController::class, 'coverImage']);
        Route::get('/orders', [Admin\OrderController::class, 'index']);
        Route::get('/orders/{order}', [Admin\OrderController::class, 'show']);
        Route::patch('/orders/{order}', [Admin\OrderController::class, 'update']);
        Route::apiResource('coupons', Admin\CouponController::class)->except('show');
        Route::get('/settings', [Admin\SettingController::class, 'show']);
        Route::put('/settings', [Admin\SettingController::class, 'update']);
    });
});
