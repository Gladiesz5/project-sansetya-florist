<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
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
    'MetodePenerimaan',
    'NamaPenerima',
    'NoTeleponPenerima',
    'AlamatPengiriman',
    'TanggalPenerimaan',
    'JamPenerimaan',
    'StatusPesanan',
    ];

    protected $casts = [
        'Tanggal' => 'datetime',
    ];

    // Status yang berarti pesanan sudah dibayar
    const STATUS_DIBAYAR = ['Dibayar', 'Diproses', 'Dikirim', 'Selesai'];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'IdPelanggan', 'IdPelanggan');
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'IdPesanan', 'IdPesanan');
    }

    public function customOrder()
    {
        return $this->hasOne(CustomOrder::class, 'IdPesanan', 'IdPesanan');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'IdPesanan', 'IdPesanan');
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'IdPesanan', 'IdPesanan');
    }

    // Angka ringkasan untuk kartu di atas halaman kelola pesanan
    public static function ringkasan()
    {
        $hitung = self::selectRaw('StatusPesanan, COUNT(*) as jumlah')
            ->groupBy('StatusPesanan')
            ->pluck('jumlah', 'StatusPesanan');

        return [
            'total'      => (int) $hitung->sum(),
            'dibatalkan' => (int) ($hitung['Dibatalkan'] ?? 0),
            'diproses'   => (int) ($hitung['Diproses'] ?? 0),
            'dikirim'    => (int) ($hitung['Dikirim'] ?? 0),
            'selesai'    => (int) ($hitung['Selesai'] ?? 0),
        ];
    }

    // Daftar pesanan untuk halaman admin (terbaru di atas)
    public static function ambilDaftar($perHalaman = 10)
    {
        return self::join('pelanggan', 'pelanggan.IdPelanggan', '=', 'pesanan.IdPelanggan')
            ->select('pesanan.*', 'pelanggan.Nama as NamaPelanggan')
            ->orderByDesc('pesanan.Tanggal')
            ->orderByDesc('pesanan.IdPesanan')
            ->paginate($perHalaman);
    }

    // Detail satu pesanan beserta relasinya, null jika tidak ditemukan
    public static function cariDetail($id)
    {
        return self::with(['pelanggan', 'detailPesanan.produk', 'customOrder', 'pembayaran', 'notifikasi'])
            ->find($id);
    }

    // Riwayat pesanan milik satu pelanggan (terbaru di atas)
    public static function riwayatPelanggan($idPelanggan, $perHalaman = 10)
    {
        return self::where('IdPelanggan', $idPelanggan)
            ->orderByDesc('Tanggal')
            ->orderByDesc('IdPesanan')
            ->paginate($perHalaman);
    }

    // Detail pesanan hanya jika milik pelanggan tersebut, selain itu null
    public static function cariMilikPelanggan($id, $idPelanggan)
    {
        return self::with(['detailPesanan.produk', 'customOrder', 'pembayaran'])
            ->where('IdPelanggan', $idPelanggan)
            ->find($id);
    }

    public static function sudahDibayar($status)
    {
        return in_array($status, self::STATUS_DIBAYAR, true);
    }

    // Pilihan status sesuai metode penerimaan
    public static function pilihanStatus($metodePenerimaan)
    {
        return $metodePenerimaan === 'Delivery'
            ? ['Diproses', 'Dikirim', 'Selesai']
            : ['Diproses', 'Selesai'];
    }

    // Teks dan warna badge untuk setiap status pesanan
    public static function labelStatus()
    {
        return [
            'MenungguPersetujuanAdmin' => ['Menunggu Persetujuan Admin', 'st-kuning'],
            'MenungguPembayaran'       => ['Menunggu Pembayaran', 'st-kuning'],
            'Dibatalkan'               => ['Dibatalkan', 'st-merah'],
            'Dibayar'                  => ['Dibayar', 'st-hijau'],
            'Diproses'                 => ['Diproses', 'st-pink'],
            'Dikirim'                  => ['Dikirim', 'st-kuning'],
            'Selesai'                  => ['Selesai', 'st-hijau'],
        ];
    }

    // Total harga pesanan custom yang belum disetujui tampil "Belum ditentukan"
    public function totalTampil()
    {
        if ($this->JenisPesanan === 'Custom' && (float) $this->TotalHarga <= 0) {
            return 'Belum ditentukan';
        }

        return 'Rp ' . number_format((float) $this->TotalHarga, 0, ',', '.');
    }
}