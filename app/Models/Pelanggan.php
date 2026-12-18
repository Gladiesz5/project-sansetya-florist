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

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'IdPelanggan', 'IdPelanggan');
    }

    // Daftar pelanggan untuk CRM (nama, email, nomor WhatsApp)
    public static function daftarCrm($perHalaman = 10)
    {
        return self::orderBy('Nama')->paginate($perHalaman);
    }

    // Semua pelanggan untuk memilih penerima broadcast
    public static function semuaUntukBroadcast()
    {
        return self::orderBy('Nama')->get(['IdPelanggan', 'Nama', 'Email', 'NoWhatsapp']);
    }

    // Data pelanggan beserta riwayat pesanannya (terbaru di atas), null jika tidak ada
    public static function cariDenganRiwayat($id)
    {
        return self::with(['pesanan' => fn ($q) => $q->orderByDesc('Tanggal')->orderByDesc('IdPesanan')])
            ->find($id);
    }
}