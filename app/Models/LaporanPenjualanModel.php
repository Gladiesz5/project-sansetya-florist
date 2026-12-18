<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanPenjualanModel extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'IdPesanan';
    public $timestamps = false;

    protected $fillable = [
        'IdPelanggan',
        'NomorPesanan',
        'JenisPesanan',
        'Tanggal',
        'TotalHarga',
        'StatusPesanan',
        'MetodePenerimaan',
        'NamaPenerima',
        'NoTeleponPenerima',
        'AlamatPengiriman',
        'TanggalPenerimaan',
        'JamPenerimaan',
    ];

    // Mengambil id_pesanan, tanggal, total_harga, dan nama pelanggan pada pesanan
    // berstatus Dibayar, Diproses, Dikirim, atau Selesai di antara tanggal_mulai dan tanggal_akhir
    public static function get_transaksi($tanggal_mulai, $tanggal_akhir)
    {
        return self::join('pelanggan', 'pelanggan.IdPelanggan', '=', 'pesanan.IdPelanggan')
            ->whereIn('pesanan.StatusPesanan', ['Dibayar', 'Diproses', 'Dikirim', 'Selesai'])
            ->whereBetween('pesanan.Tanggal', [$tanggal_mulai, $tanggal_akhir])
            ->orderBy('pesanan.Tanggal')
            ->orderBy('pesanan.IdPesanan')
            ->get([
                'pesanan.IdPesanan',
                'pesanan.Tanggal',
                'pelanggan.Nama as NamaPelanggan',
                'pesanan.TotalHarga',
            ]);
    }

    // Menjumlahkan total_harga pada pesanan dengan status dan rentang yang sama
    public static function get_total_penjualan($tanggal_mulai, $tanggal_akhir)
    {
        return (float) self::whereIn('StatusPesanan', ['Dibayar', 'Diproses', 'Dikirim', 'Selesai'])
            ->whereBetween('Tanggal', [$tanggal_mulai, $tanggal_akhir])
            ->sum('TotalHarga');
    }
}