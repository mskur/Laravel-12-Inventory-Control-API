<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ProductApiController;

// Auth API (login public)
Route::post('/login', [AuthApiController::class, 'login']);

// Group route yang butuh token
Route::name('api.')->middleware('api.token')->group(function () {
    Route::get('/me', [AuthApiController::class, 'me'])->name('me');
    Route::post('/logout', [AuthApiController::class, 'logout'])->name('logout');

    // -> menghasilkan route name: api.products.index, api.products.store, dll
    Route::apiResource('products', ProductApiController::class);
});
