<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Pesanan;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KelolaPesananController extends Controller
{
    // Lihat daftar pesanan
    public function index()
    {
        return view('kelola_pesanan.index', [
            'pesanan'   => Pesanan::ambilDaftar(10),
            'ringkasan' => Pesanan::ringkasan(),
        ]);
    }

    // Lihat detail pesanan (termasuk custom order jika ada)
    public function detail($id)
    {
        $pesanan = Pesanan::cariDetail($id);

        if (!$pesanan) {
            return redirect('/admin/pesanan')->with('error', 'Pesanan tidak ditemukan');
        }

        return view('kelola_pesanan.detail', [
            'pesanan'       => $pesanan,
            'pilihanStatus' => Pesanan::pilihanStatus($pesanan->MetodePenerimaan),
        ]);
    }

    // Tinjau custom order: setuju (isi harga) atau tolak (isi alasan)
    public function simpanKeputusan(Request $request, $id)
    {
        $pesanan = Pesanan::cariDetail($id);

        if (!$pesanan || !$pesanan->customOrder) {
            return redirect('/admin/pesanan')->with('error', 'Pesanan tidak ditemukan');
        }

        if ($pesanan->customOrder->StatusCustom !== 'Menunggu') {
            return back()->with('error', 'Keputusan custom order ini sudah disimpan');
        }

        $request->validate([
            'keputusan'        => 'required|in:Setuju,Tolak',
            'harga'            => 'required_if:keputusan,Setuju|nullable|integer|min:1',
            'alasan_penolakan' => 'required_if:keputusan,Tolak|nullable|string',
        ], [
            'keputusan.required'            => 'Pilih keputusan setuju atau tolak',
            'keputusan.in'                  => 'Pilih keputusan setuju atau tolak',
            'harga.required_if'             => 'Harga harus lebih dari 0',
            'harga.integer'                 => 'Harga harus lebih dari 0',
            'harga.min'                     => 'Harga harus lebih dari 0',
            'alasan_penolakan.required_if'  => 'Alasan penolakan wajib diisi',
        ]);

        $setuju = $request->keputusan === 'Setuju';
        $alasan = $setuju ? null : trim($request->alasan_penolakan);

        // Simpan keputusan, total harga, dan status pesanan sekaligus
        try {
            DB::transaction(function () use ($pesanan, $request, $setuju, $alasan) {
                $pesanan->customOrder->update([
                    'StatusCustom'    => $setuju ? 'Disetujui' : 'Ditolak',
                    'AlasanPenolakan' => $alasan,
                ]);

                $pesanan->update([
                    'TotalHarga'    => $setuju ? (int) $request->harga : $pesanan->TotalHarga,
                    'StatusPesanan' => $setuju ? 'MenungguPembayaran' : 'Dibatalkan',
                ]);
            });
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Perubahan gagal disimpan');
        }

        // Notifikasi WhatsApp; jika gagal, keputusan tetap tersimpan
        $terkirim = $this->kirimNotifikasiKeputusan($pesanan, $setuju, $alasan);

        if (!$terkirim) {
            return redirect('/admin/pesanan/' . $id)
                ->with('error', 'Keputusan tersimpan, tetapi notifikasi WhatsApp gagal terkirim');
        }

        return redirect('/admin/pesanan/' . $id)->with('sukses', 'Keputusan custom order berhasil disimpan');
    }

    // Ubah status pesanan (hanya untuk pesanan yang sudah dibayar)
    public function ubahStatus(Request $request, $id)
    {
        $pesanan = Pesanan::find($id);

        if (!$pesanan) {
            return redirect('/admin/pesanan')->with('error', 'Pesanan tidak ditemukan');
        }

        if (!Pesanan::sudahDibayar($pesanan->StatusPesanan)) {
            return back()->with('error', 'Status pesanan belum dapat diubah');
        }

        if (!in_array($request->status, Pesanan::pilihanStatus($pesanan->MetodePenerimaan), true)) {
            return back()->with('error', 'Pilihan status tidak sesuai metode penerimaan');
        }

        try {
            $pesanan->update(['StatusPesanan' => $request->status]);
        } catch (\Throwable $e) {
            return back()->with('error', 'Perubahan gagal disimpan');
        }

        return back()->with('sukses', 'Status pesanan berhasil diperbarui menjadi ' . $request->status);
    }

    // Kirim ulang notifikasi WhatsApp yang berstatus Gagal
    public function kirimUlangNotifikasi($id, $idNotifikasi)
    {
        $pesanan = Pesanan::cariDetail($id);

        if (!$pesanan) {
            return redirect('/admin/pesanan')->with('error', 'Pesanan tidak ditemukan');
        }

        $notif = $pesanan->notifikasi->firstWhere('IdNotifikasi', (int) $idNotifikasi);

        if (!$notif || $notif->StatusKirim !== 'Gagal') {
            return back()->with('error', 'Notifikasi tidak ditemukan');
        }

            $templateNotif = [
            'Permintaan Diterima' => 'permintaan_diterima',
            'Disetujui'           => 'disetujui',
            'Ditolak'             => 'ditolak',
        ][$notif->JenisNotifikasi] ?? null;

        $berhasil = WhatsappService::kirim($pesanan->pelanggan->NoWhatsapp ?? null, $notif->IsiPesan, $templateNotif);

        $notif->update([
            'StatusKirim'  => $berhasil ? 'Terkirim' : 'Gagal',
            'TanggalKirim' => now(),
        ]);

        return $berhasil
            ? back()->with('sukses', 'Notifikasi WhatsApp berhasil dikirim ulang')
            : back()->with('error', 'Pengiriman gagal, silakan coba lagi');
    }

    // Menyusun, mengirim, dan mencatat notifikasi keputusan custom order
    private function kirimNotifikasiKeputusan($pesanan, $setuju, $alasan)
    {
        $nama = $pesanan->pelanggan->Nama ?? 'Kak';

        if ($setuju) {
            $isi = "Halo {$nama}, custom order Anda dengan nomor pesanan {$pesanan->NomorPesanan} telah disetujui "
                 . 'dengan total harga Rp ' . number_format((int) $pesanan->TotalHarga, 0, ',', '.') . '. '
                 . 'Silakan lakukan pembayaran melalui website Sansetya Florist.';

            if ($pesanan->MetodePenerimaan === 'Delivery') {
                $isi .= ' Ongkos kirim akan dibahas melalui WhatsApp.';
            }
        } else {
            $isi = "Halo {$nama}, mohon maaf, custom order Anda dengan nomor pesanan {$pesanan->NomorPesanan} "
                 . "belum dapat kami terima. Alasan: {$alasan}.";
        }

            $berhasil = WhatsappService::kirim($pesanan->pelanggan->NoWhatsapp ?? null, $isi, $setuju ? 'disetujui' : 'ditolak');

        try {
            Notifikasi::create([
                'IdPesanan'       => $pesanan->IdPesanan,
                'JenisNotifikasi' => $setuju ? 'Disetujui' : 'Ditolak',
                'IsiPesan'        => $isi,
                'TanggalKirim'    => now(),
                'StatusKirim'     => $berhasil ? 'Terkirim' : 'Gagal',
            ]);
        } catch (\Throwable $e) {
            // pencatatan gagal tidak boleh membatalkan keputusan yang sudah tersimpan
        }

        return $berhasil;
    }
}