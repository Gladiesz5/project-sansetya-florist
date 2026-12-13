<?php

namespace App\Http\Controllers;

use App\Models\KatalogProdukModel;

class KatalogProdukController extends Controller
{
    // Menampilkan halaman katalog beserta data semua produk
    public function index()
    {
        $produk = KatalogProdukModel::get_semua_produk();
        return view('katalog_produk.index', compact('produk'));
    }

    // Meneruskan pengecekan ketersediaan satu produk ke model (true / false)
    public function cek_produk($id_produk)
    {
        return KatalogProdukModel::cek_ketersediaan($id_produk);
    }
}
