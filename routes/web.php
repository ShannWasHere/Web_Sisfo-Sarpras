<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriBarangController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\LaporanController;

// Autentikasi
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'admin'])->middleware(['auth', 'role:admin']);
Route::get('/user/home', [DashboardController::class, 'user'])->middleware(['auth', 'role:user']);

// Manajemen SARPRAS (Admin Only)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('kategori', KategoriBarangController::class);
    Route::resource('barang', BarangController::class);
    Route::resource('peminjaman', PeminjamanController::class);
    Route::resource('pengembalian', PengembalianController::class);
    Route::get('/barang', [BarangController::class, 'index']);
    
    Route::get('/peminjaman', [PeminjamanController::class, 'index']);
    Route::get('/pengembalian', [PengembalianController::class, 'index']);
    
    Route::get('/laporan/stok', [LaporanController::class, 'stok']);
    Route::get('/laporan/peminjaman', [LaporanController::class, 'peminjaman']);
    Route::get('/laporan/pengembalian', [LaporanController::class, 'pengembalian']);
});
