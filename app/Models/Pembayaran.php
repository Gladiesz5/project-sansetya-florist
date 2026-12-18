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
        'SnapToken',
        'Metode',
        'StatusPembayaran',
    ];

    protected $hidden = [
        'SnapToken',
    ];

    public function pesanan()
    {
        return $this->belongsTo(
            Pesanan::class,
            'IdPesanan',
            'IdPesanan'
        );
    }

    public function labelStatus()
    {
        return [
            'Pending' => 'Menunggu',
            'Success' => 'Berhasil',
            'Failed' => 'Gagal',
            'Expired' => 'Kadaluwarsa',
        ][$this->StatusPembayaran] ?? $this->StatusPembayaran;
    }
}