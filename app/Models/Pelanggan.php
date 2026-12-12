<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $primaryKey = 'IdPelanggan';

    public $timestamps = false;

    protected $fillable = [
        'Nama',
        'Email',
        'NoWhatsapp',
        'Password',
    ];

    protected $hidden = [
        'Password',
    ];
}
