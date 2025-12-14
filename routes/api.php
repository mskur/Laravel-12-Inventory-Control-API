<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\StockMovementApiController;

// Auth API (login public)
Route::post('/login', [AuthApiController::class, 'login']);

// Group route yang butuh token
Route::name('api.')->middleware('api.token')->group(function () {
    Route::get('/me', [AuthApiController::class, 'me'])->name('me');
    Route::post('/logout', [AuthApiController::class, 'logout'])->name('logout');

    Route::get('/products/search', [ProductApiController::class, 'search']);


    // -> menghasilkan route name: api.products.index, api.products.store, dll
    Route::apiResource('products', ProductApiController::class);
    Route::get('/categories', [CategoryApiController::class, 'index']);

    Route::get('/stock-movements', [StockMovementApiController::class, 'index']);
    Route::get('/stock-movements-view', [StockMovementApiController::class, 'indexView']);
    
    Route::post('/stock-movements', [StockMovementApiController::class, 'store']);
    Route::get(
        '/stock-movements/{stockMovement}',
        [StockMovementApiController::class, 'show']
    );
    Route::put(
        '/stock-movements/{id}',
        [StockMovementApiController::class, 'update']
    );
    Route::delete('/stock-movements/{id}', [StockMovementApiController::class, 'destroy']);
});
