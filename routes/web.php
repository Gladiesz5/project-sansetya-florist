<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginAdminController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\KelolaProdukController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/login', [LoginAdminController::class, 'index']);
Route::post('/admin/login', [LoginAdminController::class, 'login']);

Route::middleware('cek.admin')->prefix('admin')->group(function () {
    Route::post('/logout', [LoginAdminController::class, 'logout']);
    Route::get('/produk', [KelolaProdukController::class, 'index']);
    Route::get('/dashboard', [DashboardAdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/ganti-password', [LoginAdminController::class, 'formGantiPassword']);
    Route::post('/ganti-password', [LoginAdminController::class, 'gantiPassword']);
});