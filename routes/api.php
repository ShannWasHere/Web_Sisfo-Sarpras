<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriBarangController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\LaporanController;

// Auth API
Route::post('/login', [AuthController::class, 'apiLogin']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/barang', [BarangController::class, 'getBarang']);

// Protected Routes
Route::middleware(['auth:sanctum'])->group(function () {
    // Routes for both admin and regular users
    Route::get('/user', [AuthController::class, 'profile']);
    Route::get('/barang/{id}', [BarangController::class, 'show']);
    Route::get('/kategori', [KategoriBarangController::class, 'index']);

    // User specific routes
    Route::middleware(['role:user'])->group(function () {
        Route::get('/peminjaman/user', [PeminjamanController::class, 'userPeminjaman']);
        Route::get('/peminjaman/riwayat', [PeminjamanController::class, 'riwayatPeminjaman']);
        Route::post('/peminjaman', [PeminjamanController::class, 'store']);
        Route::post('/pengembalian', [PengembalianController::class, 'store']);
    });

    // Admin only routes
    Route::middleware(['role:admin'])->group(function () {
        // Kategori Management
        Route::post('/kategori', [KategoriBarangController::class, 'store']);
        Route::put('/kategori/{id}', [KategoriBarangController::class, 'update']);
        Route::delete('/kategori/{id}', [KategoriBarangController::class, 'destroy']);

        // Barang Management
        Route::post('/barang', [BarangController::class, 'store']);
        Route::put('/barang/{id}', [BarangController::class, 'update']);
        Route::delete('/barang/{id}', [BarangController::class, 'destroy']);

        // Peminjaman Management
        Route::get('/peminjaman', [PeminjamanController::class, 'index']);
        Route::get('/peminjaman/{id}', [PeminjamanController::class, 'show']);

        // Pengembalian Management
        Route::get('/pengembalian', [PengembalianController::class, 'index']);
        Route::get('/pengembalian/{id}', [PengembalianController::class, 'show']);

        // Laporan
        Route::get('/laporan/stok', [LaporanController::class, 'stok']);
        Route::get('/laporan/peminjaman', [LaporanController::class, 'peminjaman']);
        Route::get('/laporan/pengembalian', [LaporanController::class, 'pengembalian']);
    });
});
