<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * KatalogProdukModel (SSF-001 Katalog Produk)
 * Atribut: table, id_produk, nama_produk, deskripsi, harga, gambar, status_ketersediaan
 * (kolom di database memakai PascalCase, di sini dipetakan ke nama atribut pada class diagram)
 */
class KatalogProdukModel extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'IdProduk';
    public $timestamps = false;

    // Mengambil semua produk dari tabel produk
    public static function get_semua_produk()
    {
        return self::select(
            'IdProduk as id_produk',
            'NamaProduk as nama_produk',
            'Kategori as kategori',
            'Deskripsi as deskripsi',
            'Harga as harga',
            'Gambar as gambar',
            'StatusKetersediaan as status_ketersediaan'
        )->orderBy('IdProduk', 'desc')->get();
    }

    // true jika produk ada dan status_ketersediaan = "Tersedia", selain itu false
    public static function cek_ketersediaan($id_produk)
    {
        return self::where('IdProduk', $id_produk)
            ->where('StatusKetersediaan', 'Tersedia')
            ->exists();
    }
}
