<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class DashboardAdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'admin'          => Admin::find(session('id_admin')),
            'totalProduk'    => Produk::count(),
            'totalPesanan'   => DB::table('pesanan')->count(),
            'pesananBaru'    => DB::table('pesanan')->where('StatusPesanan', 'MenungguPembayaran')->count(),
            'totalPelanggan' => DB::table('pelanggan')->count(),
            'produkTerbaru'  => Produk::orderByDesc('IdProduk')->limit(5)->get(),
        ]);
    }
}
