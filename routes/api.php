<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::prefix('products')->group(function () {
        Route::post('/', [ProductController::class, 'store']);   // Tambah Produk
        Route::put('/{id}', [ProductController::class, 'update']); // Edit Produk
        Route::delete('/{id}', [ProductController::class, 'destroy']); // Hapus Produk
    });

    Route::prefix('orders')->group(function () {
        Route::post('/', [OrderController::class, 'store']); // Proses Checkout
        Route::get('/', [OrderController::class, 'index']);  // Lihat Riwayat Pesanan
    });

});