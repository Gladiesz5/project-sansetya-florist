<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keranjang extends Model
{
    protected $table = 'keranjang';

    protected $primaryKey = 'IdKeranjang';

    public $timestamps = false;

    protected $fillable = [
        'SessionId',
        'IdPelanggan',
    ];

    public function detailKeranjang()
    {
        return $this->hasMany(
            DetailKeranjang::class,
            'IdKeranjang',
            'IdKeranjang'
        );
    }
}