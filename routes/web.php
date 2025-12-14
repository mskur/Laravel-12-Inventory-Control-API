<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Session;

use App\Models\Product;
use App\Models\Category;
use App\Models\StockMovement;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\StockMovementController;

use App\Http\Middleware\IsSuperadmin;
use Illuminate\Foundation\Configuration\Middleware;

// tambahkan ini sementara
Route::get('/debug-img/{fn}', function($fn){
    $p = storage_path("app/public/products/{$fn}");
    if (! file_exists($p)) {
        return response()->json(['exists' => false, 'path' => $p], 404);
    }
    return response()->json([
        'exists' => true,
        'path' => $p,
        'size' => filesize($p),
        'mime' => mime_content_type($p),
    ]);
});



// Halaman login (GET)
Route::get('/', [AuthController::class, 'showLogin'])->name('login');

// Proses login (POST)
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Logout
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard sederhana
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role_user === 'superadmin') {
        // SUPERADMIN: lihat semua, termasuk yang id_user null
        $productCount  = Product::where('is_active', 1)->count();
        $categoryCount = Category::count();
        $movementCount = StockMovement::count();

        $recentMovements = StockMovement::with('product')
            ->orderBy('date_movement', 'desc')
            ->limit(5)
            ->get();
    } else {
        // USER BIASA: cuma yang milik sendiri
        $productCount  = Product::where('id_user', $user->id_user)->count();
        $categoryCount = Category::count(); // kategori bisa global
        $movementCount = StockMovement::where('id_user', $user->id_user)->count();

        $recentMovements = StockMovement::with('product')
            ->where('id_user', $user->id_user)
            ->orderBy('date_movement', 'desc')
            ->limit(5)
            ->get();
    }

    return view('dashboard', compact(
        'productCount',
        'categoryCount',
        'movementCount',
        'recentMovements'
    ));
})->middleware('auth')->name('dashboard');

Route::get('/users', function () {
    return 'Halaman manajemen user (khusus superadmin)';
})->middleware(['auth', 'superadmin']);

Route::middleware(['auth', 'superadmin'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');

    // 👉 Tambahan:
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});

Route::middleware(['auth'])->group(function () {
    // semua user boleh lihat kategori
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

    // khusus superadmin
    Route::middleware(['superadmin'])->group(function () {
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    });
});

Route::middleware(['auth'])->group(function () {
    // Produk – user biasa & superadmin
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
});

Route::middleware(['auth'])->group(function () {

    // ... route lain (products, categories, users, dll)

    // PERGERAKAN STOK
    Route::get('/stock-movements', [StockMovementController::class, 'index'])->name('stock-movements.index');
    Route::get('/stock-movements/create', [StockMovementController::class, 'create'])->name('stock-movements.create');
    Route::post('/stock-movements', [StockMovementController::class, 'store'])->name('stock-movements.store');
    Route::get('/stock-movements/{movement}/edit', [StockMovementController::class, 'edit'])->name('stock-movements.edit');
    Route::put('/stock-movements/{movement}', [StockMovementController::class, 'update'])->name('stock-movements.update');
    Route::delete('/stock-movements/{movement}', [StockMovementController::class, 'destroy'])->name('stock-movements.destroy');
});


