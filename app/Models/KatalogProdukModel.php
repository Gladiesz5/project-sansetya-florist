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
            'Kategori as kategori',
            'Deskripsi as deskripsi',
            'JenisBunga as jenis_bunga',
            'Warna as warna',
            'CocokUntuk as cocok_untuk',
            'Harga as harga',
            'Gambar as gambar',
            'StatusKetersediaan as status_ketersediaan'
        )->orderBy('IdProduk', 'desc')->get();
    }

    // Mengambil detail satu produk berdasarkan ID
    public static function get_detail_produk($id_produk)
    {
        return self::select(
            'IdProduk as id_produk',
            'NamaProduk as nama_produk',
            'Kategori as kategori',
            'Deskripsi as deskripsi',
            'JenisBunga as jenis_bunga',
            'Warna as warna',
            'CocokUntuk as cocok_untuk',
            'Harga as harga',
            'Gambar as gambar',
            'StatusKetersediaan as status_ketersediaan'
        )->where('IdProduk', $id_produk)->firstOrFail();
    }

    // Mengecek ketersediaan produk
    public static function cek_ketersediaan($id_produk)
    {
        return self::where('IdProduk', $id_produk)
            ->where('StatusKetersediaan', 'Tersedia')
            ->exists();
    }
}