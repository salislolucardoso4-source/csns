<?php

use App\Http\Controllers\Api\V1\PublicApiController;
use Illuminate\Support\Facades\Route;

// Fallback REST API v1 for environments where Go Fiber reverse-proxy is not running (e.g., cPanel shared hosting)
Route::prefix('v1')->group(function () {
    Route::get('/products', [PublicApiController::class, 'products']);
    Route::get('/products/{slug}', [PublicApiController::class, 'productShow']);
    Route::get('/categories', [PublicApiController::class, 'categories']);
    Route::get('/product-categories', [PublicApiController::class, 'categories']);
    Route::get('/services', [PublicApiController::class, 'services']);
    Route::get('/services/{slug}', [PublicApiController::class, 'serviceShow']);
    Route::get('/portfolios', [PublicApiController::class, 'portfolios']);
    Route::get('/testimonials', [PublicApiController::class, 'testimonials']);
    Route::post('/rfq', [PublicApiController::class, 'storeRfq'])->middleware('throttle:10,1');
});
