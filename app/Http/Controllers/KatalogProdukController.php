<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class KatalogProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::ambilSemuaProduk();
        return view('katalog_produk.index', compact('produk'));
    }
}
