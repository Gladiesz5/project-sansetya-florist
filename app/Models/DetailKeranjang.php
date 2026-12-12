<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailKeranjang extends Model
{
    protected $table = 'detail_keranjang';

    protected $primaryKey = 'IdDetailKeranjang';

    public $timestamps = false;

    protected $fillable = [
        'IdKeranjang',
        'IdProduk',
        'Jumlah',
    ];

    public function keranjang()
    {
        return $this->belongsTo(
            Keranjang::class,
            'IdKeranjang',
            'IdKeranjang'
        );
    }

    public function produk()
    {
        return $this->belongsTo(
            KelolaProduk::class,
            'IdProduk',
            'IdProduk'
        );
    }
}