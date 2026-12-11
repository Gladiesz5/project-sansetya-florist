<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardAdminController extends Controller
{
    // Cari nama tabel yang benar (singular / plural)
    private function tabel(array $kandidat): ?string
    {
        foreach ($kandidat as $t) {
            if (Schema::hasTable($t)) return $t;
        }
        return null;
    }

    public function index()
    {
        $admin = Admin::find(session('id_admin'));

        $tProduk = $this->tabel(['produk', 'produks']);

        return view('admin.dashboard', [
            'admin'          => $admin,
            'totalProduk'    => $tProduk ? DB::table($tProduk)->count() : 0,
            'totalPesanan'   => 0,
            'pesananBaru'    => 0,
            'totalPelanggan' => 0,
            'produkTerbaru'  => $tProduk ? DB::table($tProduk)->get() : collect(),
        ]);
    }
}