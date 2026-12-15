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

    // Hanya pesanan berstatus Dibayar sampai Selesai yang dihitung sebagai penjualan
    private static $statusTerhitung = ['Dibayar', 'Diproses', 'Dikirim', 'Selesai'];

    // Mengambil id_pesanan, tanggal, nama pelanggan, dan total_harga pada rentang tanggal
    public static function get_transaksi($tanggal_mulai, $tanggal_akhir)
    {
        return self::join('pelanggan', 'pelanggan.IdPelanggan', '=', 'pesanan.IdPelanggan')
            ->whereIn('pesanan.StatusPesanan', self::$statusTerhitung)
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

    // Menjumlahkan total_harga pada status dan rentang yang sama
    public static function get_total_penjualan($tanggal_mulai, $tanggal_akhir)
    {
        return (float) self::whereIn('StatusPesanan', self::$statusTerhitung)
            ->whereBetween('Tanggal', [$tanggal_mulai, $tanggal_akhir])
            ->sum('TotalHarga');
    }
}