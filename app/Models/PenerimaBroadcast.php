<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenerimaBroadcast extends Model
{
    protected $table = 'penerima_broadcast';
    protected $primaryKey = 'IdPenerima';
    public $timestamps = false;

    protected $fillable = [
        'IdBroadcast',
        'IdPelanggan',
        'StatusKirim',
    ];

    public function broadcast()
    {
        return $this->belongsTo(Broadcast::class, 'IdBroadcast', 'IdBroadcast');
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'IdPelanggan', 'IdPelanggan');
    }
}