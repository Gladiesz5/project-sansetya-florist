<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * KatalogProdukModel (SSF-001 Katalog Produk)
 */
class KatalogProdukModel extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'IdProduk';
    public $timestamps = false;

    // Mengambil semua produk
    public static function get_semua_produk()
    {
        return self::select(
            'IdProduk as id_produk',
            'NamaProduk as nama_produk',
            'Deskripsi as deskripsi',
            'Harga as harga',
            'Gambar as gambar',
            'StatusKetersediaan as status_ketersediaan'
        )->orderBy('IdProduk', 'desc')->get();
    }

    // Mengecek ketersediaan produk
    public static function cek_ketersediaan($id_produk)
    {
        return self::where('IdProduk', $id_produk)
            ->where('StatusKetersediaan', 'Tersedia')
            ->exists();
    }
}