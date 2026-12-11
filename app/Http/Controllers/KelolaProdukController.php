<?php

namespace App\Http\Controllers;

use App\Models\KelolaProduk;

class KelolaProdukController extends Controller
{
    public function index()
    {
        $produk = KelolaProduk::ambilSemuaProduk();
        return view('kelola_produk.index', compact('produk'));
    }
}