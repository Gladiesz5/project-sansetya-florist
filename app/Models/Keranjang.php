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

    // Setelah login: keranjang tamu (dikenali lewat SessionId) dihubungkan ke akun pelanggan
    public static function hubungkanKeAkun($sessionId, $idPelanggan)
    {
        if (!$sessionId) {
            return;
        }

        $tamu = self::where('SessionId', $sessionId)->whereNull('IdPelanggan')->first();
        if (!$tamu) {
            return;
        }

        $milik = self::where('IdPelanggan', $idPelanggan)->first();

        if (!$milik) {
            $tamu->IdPelanggan = $idPelanggan;
            $tamu->save();
            return;
        }

        // Pelanggan sudah punya keranjang: gabungkan isi keranjang tamu ke dalamnya
        foreach (DetailKeranjang::where('IdKeranjang', $tamu->IdKeranjang)->get() as $item) {
            $ada = DetailKeranjang::where('IdKeranjang', $milik->IdKeranjang)
                ->where('IdProduk', $item->IdProduk)->first();

            if ($ada) {
                $ada->Jumlah += $item->Jumlah;
                $ada->save();
            } else {
                DetailKeranjang::create([
                    'IdKeranjang' => $milik->IdKeranjang,
                    'IdProduk'    => $item->IdProduk,
                    'Jumlah'      => $item->Jumlah,
                ]);
            }
        }

        DetailKeranjang::where('IdKeranjang', $tamu->IdKeranjang)->delete();
        $tamu->delete();
    }
}
