<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginAdminController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\KelolaProdukController;
use App\Http\Controllers\KatalogProdukController;
use App\Http\Controllers\LoginPelangganController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\KelolaPesananController;
use App\Http\Controllers\LaporanPenjualanController;
use App\Http\Controllers\CrmController;
use App\Http\Controllers\RiwayatPesananController;
use App\Http\Controllers\CustomOrderController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\LupaPasswordController;

// Halaman Beranda
Route::get('/', function () {
    $produk     = \App\Models\Produk::ambilSemuaProduk();
    $bestSeller = \App\Models\Produk::bestSeller(3);

    return view('welcome', compact('produk', 'bestSeller'));
})->name('beranda');

// Katalog Produk (SSF-001) - pelanggan, tanpa login
Route::get('/katalog', [KatalogProdukController::class, 'index'])
    ->name('katalog.index');

Route::get('/katalog/cek/{id_produk}', function ($id_produk) {
    return response()->json([
        'tersedia' => app(KatalogProdukController::class)->cek_produk($id_produk)
    ]);
})->name('katalog.cek');

// Detail Produk
Route::get('/katalog/detail/{id_produk}', [KatalogProdukController::class, 'detail'])
    ->whereNumber('id_produk')
    ->name('katalog.detail');

// Login Admin
Route::get('/admin/login', [LoginAdminController::class, 'index']);
Route::post('/admin/login', [LoginAdminController::class, 'login']);

// Halaman Admin (Wajib Login)
Route::middleware('cek.admin')->prefix('admin')->group(function () {

    Route::post('/logout', [LoginAdminController::class, 'logout']);

    Route::get('/dashboard', [DashboardAdminController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/ganti-password', [LoginAdminController::class, 'formGantiPassword']);
    Route::post('/ganti-password', [LoginAdminController::class, 'gantiPassword']);

    // Kelola Produk Admin
    Route::get('/produk', [KelolaProdukController::class, 'index']);
    Route::get('/produk/tambah', [KelolaProdukController::class, 'create']);
    Route::post('/produk', [KelolaProdukController::class, 'store']);
    Route::get('/produk/{id}/ubah', [KelolaProdukController::class, 'edit']);
    Route::put('/produk/{id}', [KelolaProdukController::class, 'update']);
    Route::patch('/produk/{id}/status', [KelolaProdukController::class, 'ubahStatus']);
    Route::delete('/produk/{id}', [KelolaProdukController::class, 'destroy']);

    // Kelola Pesanan Admin (SSF-009)
    Route::get('/pesanan', [KelolaPesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{id}', [KelolaPesananController::class, 'detail'])->whereNumber('id')->name('pesanan.detail');
    Route::post('/pesanan/{id}/keputusan', [KelolaPesananController::class, 'simpanKeputusan'])->whereNumber('id');
    Route::patch('/pesanan/{id}/status', [KelolaPesananController::class, 'ubahStatus'])->whereNumber('id');
    Route::post('/pesanan/{id}/notifikasi/{idNotifikasi}/kirim-ulang', [KelolaPesananController::class, 'kirimUlangNotifikasi'])
        ->whereNumber('id')->whereNumber('idNotifikasi');

    // Laporan Penjualan Admin (SSF-010)
    Route::get('/laporan-penjualan', [LaporanPenjualanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan-penjualan/tampilkan', [LaporanPenjualanController::class, 'filter_laporan'])->name('laporan.filter');

        // CRM Admin (SSF-011)
    Route::get('/crm', [CrmController::class, 'index'])->name('crm.index');
    Route::get('/crm/pelanggan/{id}', [CrmController::class, 'detail'])->whereNumber('id')->name('crm.detail');
    Route::get('/crm/broadcast', [CrmController::class, 'formBroadcast'])->name('crm.broadcast');
    Route::post('/crm/broadcast', [CrmController::class, 'kirimBroadcast'])->name('crm.broadcast.kirim');
    Route::get('/crm/broadcast/{id}', [CrmController::class, 'hasilBroadcast'])->whereNumber('id')->name('crm.broadcast.hasil');
    Route::post('/crm/broadcast/{id}/kirim-ulang', [CrmController::class, 'kirimUlangBroadcast'])->whereNumber('id')->name('crm.broadcast.ulang');

});

// Login dan Registrasi Pelanggan
Route::get('/login-pelanggan', [LoginPelangganController::class, 'index']);
Route::post('/login-pelanggan', [LoginPelangganController::class, 'login']);

// Lupa password (reset password) pelanggan (SSF-003)
Route::get('/lupa-password', [LupaPasswordController::class, 'formEmail']);
Route::post('/lupa-password', [LupaPasswordController::class, 'kirimTautan']);
Route::get('/reset-password/{token}', [LupaPasswordController::class, 'formReset']);
Route::post('/reset-password', [LupaPasswordController::class, 'simpan']);

Route::get('/register-pelanggan', [LoginPelangganController::class, 'formRegister']);
Route::post('/register-pelanggan', [LoginPelangganController::class, 'register']);

Route::post('/logout-pelanggan', [LoginPelangganController::class, 'logout'])
    ->middleware('cek.pelanggan');

// Riwayat dan Status Pesanan (SSF-006) - wajib login pelanggan
Route::middleware('cek.pelanggan')->group(function () {
    Route::get('/riwayat-pesanan', [RiwayatPesananController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat-pesanan/{id}', [RiwayatPesananController::class, 'detail'])
        ->whereNumber('id')->name('riwayat.detail');
});

// Custom Order (SSF-004) - wajib login pelanggan, lalu kembali ke formulir
Route::middleware('cek.pelanggan')->group(function () {
    Route::get('/custom-order', [CustomOrderController::class, 'index'])->name('custom-order.index');
    Route::post('/custom-order', [CustomOrderController::class, 'kirim'])->name('custom-order.kirim');
});

// Keranjang Pelanggan (Bisa Diakses Tanpa Login)
Route::get('/keranjang', [KeranjangController::class, 'index']);
Route::post('/keranjang/tambah', [KeranjangController::class, 'tambah']);
Route::post('/keranjang/update/{id}', [KeranjangController::class, 'update']);
Route::post('/keranjang/hapus/{id}', [KeranjangController::class, 'hapus']);
Route::post('/keranjang/hapus-semua', [KeranjangController::class, 'hapusSemua']);

// Persiapan Checkout (Bisa Diakses Tanpa Login)
Route::post('/keranjang/checkout', [KeranjangController::class, 'checkout'])
    ->name('keranjang.checkout');

// Checkout (Wajib Login Pelanggan)
Route::middleware('cek.pelanggan')->group(function () {

    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

});

// Pembayaran Midtrans (Wajib Login Pelanggan)
Route::middleware('cek.pelanggan')->group(function () {

    Route::post('/pembayaran/{id}/bayar', [
        PembayaranController::class,
        'bayar'
    ])
        ->whereNumber('id')
        ->name('pembayaran.bayar');

});

// Webhook notifikasi pembayaran Midtrans
Route::post(
    '/midtrans/webhook',
    [PembayaranController::class, 'webhook']
)->name('midtrans.webhook');