<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'IdPembayaran';
    public $timestamps = false;

    protected $fillable = [
        'IdPesanan',
        'OrderIdMidtrans',
        'Metode',
        'StatusPembayaran',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'IdPesanan', 'IdPesanan');
    }

    // Nilai di database (Pending/Success/Failed/Expired) ditampilkan sesuai SRS
    public function labelStatus()
    {
        return [
            'Pending' => 'Menunggu',
            'Success' => 'Berhasil',
            'Failed'  => 'Gagal',
            'Expired' => 'Kadaluwarsa',
        ][$this->StatusPembayaran] ?? $this->StatusPembayaran;
    }
}
