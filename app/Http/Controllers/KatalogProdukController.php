<?php

namespace App\Http\Controllers;

use App\Models\KatalogProdukModel;

class KatalogProdukController extends Controller
{
    // Menampilkan semua produk
    public function index()
    {
        $produk = KatalogProdukModel::get_semua_produk();

        return view('katalog_produk.index', compact('produk'));
    }

    // Menampilkan detail produk
    public function detail($id_produk)
    {
        $produk = KatalogProdukModel::get_detail_produk($id_produk);

        return view('katalog_produk.detail', compact('produk'));
    }

    // Mengecek ketersediaan produk
    public function cek_produk($id_produk)
    {
        return KatalogProdukModel::cek_ketersediaan($id_produk);
    }
}