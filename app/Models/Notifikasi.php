<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';
    protected $primaryKey = 'IdNotifikasi';
    public $timestamps = false;

    protected $fillable = [
        'IdPesanan',
        'JenisNotifikasi',
        'IsiPesan',
        'TanggalKirim',
        'StatusKirim',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'IdPesanan', 'IdPesanan');
    }
}
