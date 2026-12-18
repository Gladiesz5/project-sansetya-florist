<?php

namespace App\Http\Controllers;

use App\Models\Broadcast;
use App\Models\Pelanggan;
use App\Models\PenerimaBroadcast;
use App\Services\WhatsappService;
use Illuminate\Http\Request;

/**
 * SSF-011 Customer Relationship Management (admin harus login, dijaga middleware cek.admin)
 */
class CrmController extends Controller
{
    // Lihat daftar pelanggan (nama, email, nomor WhatsApp)
    public function index()
    {
        return view('crm.index', [
            'pelanggan' => Pelanggan::daftarCrm(10),
        ]);
    }

    // Lihat detail pelanggan beserta riwayat pesanannya
    public function detail($id)
    {
        $pelanggan = Pelanggan::cariDenganRiwayat($id);

        if (!$pelanggan) {
            return redirect('/admin/crm')->with('error', 'Pelanggan tidak ditemukan');
        }

        return view('crm.detail', [
            'pelanggan' => $pelanggan,
        ]);
    }

    // Formulir broadcast promosi beserta riwayat broadcast
    public function formBroadcast()
    {
        return view('crm.broadcast', [
            'pelanggan' => Pelanggan::semuaUntukBroadcast(),
            'riwayat'   => Broadcast::riwayat(10),
        ]);
    }

    // Validasi pesan dan penerima, kirim lewat WhatsApp, simpan broadcast dan status tiap penerima
    public function kirimBroadcast(Request $request)
    {
        $pesanPesan     = 'Pesan promosi wajib diisi, maksimal 1000 karakter';
        $pesanPenerima  = 'Pilih minimal satu penerima';

        $request->validate([
            'pesan'      => 'required|string|max:1000',
            'penerima'   => 'required|array|min:1',
            'penerima.*' => 'integer',
        ], [
            'pesan.required'     => $pesanPesan,
            'pesan.string'       => $pesanPesan,
            'pesan.max'          => $pesanPesan,
            'penerima.required'  => $pesanPenerima,
            'penerima.array'     => $pesanPenerima,
            'penerima.min'       => $pesanPenerima,
            'penerima.*.integer' => $pesanPenerima,
        ]);

        $daftar = Pelanggan::whereIn('IdPelanggan', $request->penerima)->get();

        if ($daftar->isEmpty()) {
            return back()->withInput()->withErrors(['penerima' => $pesanPenerima]);
        }

        $pesan = trim($request->pesan);

        // Pengiriman ke banyak penerima bisa memakan waktu
        @set_time_limit(300);

        try {
            $broadcast = Broadcast::create([
                'IdAdmin'      => session('id_admin'),
                'IsiPesan'     => $pesan,
                'TanggalKirim' => now(),
            ]);
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Pengiriman gagal, silakan coba lagi');
        }

        $terkirim = 0;
        $gagal    = 0;

        foreach ($daftar as $pelanggan) {
            $berhasil = WhatsappService::kirim($pelanggan->NoWhatsapp, $pesan, 'promo');

            try {
                PenerimaBroadcast::create([
                    'IdBroadcast' => $broadcast->IdBroadcast,
                    'IdPelanggan' => $pelanggan->IdPelanggan,
                    'StatusKirim' => $berhasil ? 'Terkirim' : 'Gagal',
                ]);
            } catch (\Throwable $e) {
                report($e);
            }

            $berhasil ? $terkirim++ : $gagal++;
        }

        if ($gagal > 0) {
            return redirect('/admin/crm/broadcast/' . $broadcast->IdBroadcast)
                ->with('error', 'Pengiriman gagal, silakan coba lagi');
        }

        return redirect('/admin/crm/broadcast/' . $broadcast->IdBroadcast)
            ->with('sukses', "Broadcast berhasil dikirim ke {$terkirim} pelanggan");
    }

    // Hasil pengiriman satu broadcast (status kirim tiap penerima)
    public function hasilBroadcast($id)
    {
        $broadcast = Broadcast::cariDenganPenerima($id);

        if (!$broadcast) {
            return redirect('/admin/crm/broadcast')->with('error', 'Broadcast tidak ditemukan');
        }

        return view('crm.hasil_broadcast', [
            'broadcast' => $broadcast,
        ]);
    }

    // Kirim ulang ke penerima yang berstatus Gagal
    public function kirimUlangBroadcast($id)
    {
        $broadcast = Broadcast::cariDenganPenerima($id);

        if (!$broadcast) {
            return redirect('/admin/crm/broadcast')->with('error', 'Broadcast tidak ditemukan');
        }

        $gagal = $broadcast->penerima->where('StatusKirim', 'Gagal');

        if ($gagal->isEmpty()) {
            return back()->with('sukses', 'Semua penerima sudah menerima pesan');
        }

        @set_time_limit(300);

        $masihGagal = 0;

        foreach ($gagal as $penerima) {
            $berhasil = WhatsappService::kirim($penerima->pelanggan->NoWhatsapp ?? null, $broadcast->IsiPesan, 'promo');

            $penerima->update(['StatusKirim' => $berhasil ? 'Terkirim' : 'Gagal']);

            if (!$berhasil) {
                $masihGagal++;
            }
        }

        if ($masihGagal > 0) {
            return back()->with('error', 'Pengiriman gagal, silakan coba lagi');
        }

        return back()->with('sukses', 'Pengiriman ulang berhasil');
    }
}