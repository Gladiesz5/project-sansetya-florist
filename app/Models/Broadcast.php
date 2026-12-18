<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Broadcast extends Model
{
    protected $table = 'broadcast';
    protected $primaryKey = 'IdBroadcast';
    public $timestamps = false;

    protected $fillable = [
        'IdAdmin',
        'IsiPesan',
        'TanggalKirim',
    ];

    protected $casts = [
        'TanggalKirim' => 'datetime',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'IdAdmin', 'IdAdmin');
    }

    public function penerima()
    {
        return $this->hasMany(PenerimaBroadcast::class, 'IdBroadcast', 'IdBroadcast');
    }

    // Riwayat broadcast terbaru beserta jumlah terkirim dan gagal
    public static function riwayat($jumlah = 10)
    {
        return self::with('admin')
            ->withCount([
                'penerima',
                'penerima as terkirim_count' => fn ($q) => $q->where('StatusKirim', 'Terkirim'),
                'penerima as gagal_count'    => fn ($q) => $q->where('StatusKirim', 'Gagal'),
            ])
            ->orderByDesc('IdBroadcast')
            ->limit($jumlah)
            ->get();
    }

    public static function cariDenganPenerima($id)
    {
        return self::with(['admin', 'penerima.pelanggan'])->find($id);
    }
}