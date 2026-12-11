<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KelolaProduk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'IdProduk';
    public $timestamps = false;

    public static function ambilSemuaProduk()
    {
        return self::orderBy('IdProduk', 'desc')->get();
    }
}