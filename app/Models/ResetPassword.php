<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResetPassword extends Model
{
    protected $table = 'reset_password';
    protected $primaryKey = 'IdReset';
    public $timestamps = false;

    protected $fillable = [
        'IdPelanggan',
        'Token',
        'ExpiredAt',
        'SudahDipakai',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'IdPelanggan', 'IdPelanggan');
    }
}
