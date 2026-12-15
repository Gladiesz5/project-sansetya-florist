<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;

class RiwayatPesananController extends Controller
{
    // Lihat riwayat pesanan milik pelanggan yang sedang login
    public function index()
    {
        return view('pelanggan.riwayat_pesanan', [
            'pesanan' => Pesanan::riwayatPelanggan(session('id_pelanggan'), 10),
        ]);
    }

    // Lihat detail dan status pesanan; hanya pesanan milik pelanggan itu sendiri
    public function detail($id)
    {
        $pesanan = Pesanan::cariMilikPelanggan($id, session('id_pelanggan'));

        if (!$pesanan) {
            return redirect('/riwayat-pesanan')->with('error', 'Pesanan tidak ditemukan');
        }

        return view('pelanggan.detail_pesanan', [
            'pesanan' => $pesanan,
        ]);
    }
}