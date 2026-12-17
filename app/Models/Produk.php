<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'IdProduk';
    public $timestamps = false;
    protected $fillable = [
    'NamaProduk',
    'Kategori',
    'Deskripsi',
    'JenisBunga',
    'Warna',
    'CocokUntuk',
    'Harga',
    'Gambar',
    'StatusKetersediaan'
];

    public static function ambilSemuaProduk()
    {
        return self::orderBy('IdProduk', 'desc')->get();
    }

    // Daftar produk untuk halaman admin (pencarian nama + filter status + halaman)
    public static function cariDanFilter($kataKunci, $status, $perHalaman = 6)
    {
        $query = self::orderBy('IdProduk', 'desc');

        if ($kataKunci) {
            $query->where('NamaProduk', 'like', '%' . $kataKunci . '%');
        }
        if (in_array($status, ['Tersedia', 'Habis'], true)) {
            $query->where('StatusKetersediaan', $status);
        }

        return $query->paginate($perHalaman)->withQueryString();
    }

    public static function hitungPerStatus($status)
    {
        return self::where('StatusKetersediaan', $status)->count();
    }

    public static function cariProduk($id)
    {
        return self::findOrFail($id);
    }

    public static function tambahProduk(array $data)
    {
        return self::create($data);
    }

    public static function ubahProduk($id, array $data)
    {
        $produk = self::findOrFail($id);
        $produk->update($data);
        return $produk;
    }

    public static function ubahStatus($id, $status)
    {
        if (!in_array($status, ['Tersedia', 'Habis'], true)) {
            return false;
        }
        $produk = self::findOrFail($id);
        $produk->StatusKetersediaan = $status;
        $produk->save();
        return true;
    }

    public static function hapusProduk($id)
    {
        return self::findOrFail($id)->delete();
    }
}
