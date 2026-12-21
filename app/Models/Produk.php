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
        'Harga',
        'Gambar',
        'StatusKetersediaan',
    ];

    public static function ambilSemuaProduk()
    {
        return self::orderBy('IdProduk', 'desc')->get();
    }

    // Best seller otomatis: produk tersedia dengan total jumlah terjual terbanyak
    // (hanya pesanan yang sudah dibayar). Kalau yang terjual kurang dari batas,
    // sisanya diisi produk tersedia terbaru.
    public static function bestSeller($batas = 3)
    {
        $terlaris = self::query()
            ->join('detail_pesanan', 'detail_pesanan.IdProduk', '=', 'produk.IdProduk')
            ->join('pesanan', 'pesanan.IdPesanan', '=', 'detail_pesanan.IdPesanan')
            ->whereIn('pesanan.StatusPesanan', Pesanan::STATUS_DIBAYAR)
            ->where('produk.StatusKetersediaan', 'Tersedia')
            ->groupBy('produk.IdProduk')
            ->orderByRaw('SUM(detail_pesanan.Jumlah) DESC')
            ->orderBy('produk.IdProduk', 'desc')
            ->select('produk.*')
            ->limit($batas)
            ->get();

        $kurang = $batas - $terlaris->count();

        if ($kurang > 0) {
            $tambahan = self::where('StatusKetersediaan', 'Tersedia')
                ->whereNotIn('IdProduk', $terlaris->pluck('IdProduk'))
                ->orderBy('IdProduk', 'desc')
                ->limit($kurang)
                ->get();

            $terlaris = $terlaris->concat($tambahan);
        }

        return $terlaris->values();
    }

    // Daftar produk untuk halaman admin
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