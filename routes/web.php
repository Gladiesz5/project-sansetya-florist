<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginAdminController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\KelolaProdukController;
use App\Http\Controllers\KatalogProdukController;

// Pelanggan (tanpa login)
Route::get('/', fn () => redirect('/katalog-produk'));
Route::get('/katalog-produk', [KatalogProdukController::class, 'index']);

// Login admin
Route::get('/admin/login', [LoginAdminController::class, 'index']);
Route::post('/admin/login', [LoginAdminController::class, 'login']);

// Halaman admin (wajib login)
Route::middleware('cek.admin')->prefix('admin')->group(function () {
    Route::post('/logout', [LoginAdminController::class, 'logout']);
    Route::get('/dashboard', [DashboardAdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/ganti-password', [LoginAdminController::class, 'formGantiPassword']);
    Route::post('/ganti-password', [LoginAdminController::class, 'gantiPassword']);

    Route::get('/produk', [KelolaProdukController::class, 'index']);
    Route::get('/produk/tambah', [KelolaProdukController::class, 'create']);
    Route::post('/produk', [KelolaProdukController::class, 'store']);
    Route::get('/produk/{id}/ubah', [KelolaProdukController::class, 'edit']);
    Route::put('/produk/{id}', [KelolaProdukController::class, 'update']);
    Route::patch('/produk/{id}/status', [KelolaProdukController::class, 'ubahStatus']);
    Route::delete('/produk/{id}', [KelolaProdukController::class, 'destroy']);
});
