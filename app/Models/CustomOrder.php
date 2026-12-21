<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomOrder extends Model
{
    protected $table = 'custom_order';
    protected $primaryKey = 'IdCustomOrder';
    public $timestamps = false;

    protected $fillable = [
        'IdPesanan',
        'Kategori',
        'DeskripsiRangkaian',
        'Warna',
        'Ucapan',
        'StatusCustom',
        'AlasanPenolakan',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'IdPesanan', 'IdPesanan');
    }
}
