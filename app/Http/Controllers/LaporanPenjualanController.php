<?php

namespace App\Http\Controllers;

use App\Models\LaporanPenjualanModel;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanPenjualanController extends Controller
{
    // Membuka halaman laporan penjualan (menampilkan pilihan periode)
    public function index()
    {
        return view('laporan_penjualan.index', [
            'jenis_periode' => null,
            'acuan_periode' => null,
        ]);
    }

    // Memproses tombol Tampilkan: validasi periode, hitung rentang, ambil data
    public function filter_laporan(Request $request)
    {
        $jenis_periode = $request->input('jenis_periode');
        $acuan_periode = $request->input('acuan_periode');

        $data = [
            'jenis_periode' => $jenis_periode,
            'acuan_periode' => $acuan_periode,
        ];

        if (!$this->validasi_periode($jenis_periode, $acuan_periode)) {
            $data['pesan_error'] = $this->acuan_ke_tanggal($jenis_periode, $acuan_periode) === null
                ? 'Pilih jenis periode dan isi acuan periode'
                : 'Periode tidak boleh melewati hari ini';

            return view('laporan_penjualan.index', $data);
        }

        [$tanggal_mulai, $tanggal_akhir] = $this->hitung_rentang($jenis_periode, $acuan_periode);

        $transaksi = LaporanPenjualanModel::get_transaksi($tanggal_mulai, $tanggal_akhir);

        $data['label_periode'] = $this->label_periode($jenis_periode, $tanggal_mulai, $tanggal_akhir);

        if ($transaksi->isEmpty()) {
            $data['data_kosong'] = true;

            return view('laporan_penjualan.index', $data);
        }

        $data['transaksi']       = $transaksi;
        $data['total_penjualan'] = LaporanPenjualanModel::get_total_penjualan($tanggal_mulai, $tanggal_akhir);

        return view('laporan_penjualan.index', $data);
    }

    // true jika jenis dan acuan periode terisi benar dan acuan tidak melewati hari ini
    public function validasi_periode($jenis_periode, $acuan_periode)
    {
        $tanggal = $this->acuan_ke_tanggal($jenis_periode, $acuan_periode);

        if ($tanggal === null) {
            return false;
        }

        return $tanggal->lte(Carbon::today());
    }

    // Menghitung tanggal_mulai dan tanggal_akhir berdasarkan jenis periode
    public function hitung_rentang($jenis_periode, $acuan_periode)
    {
        $acuan = $this->acuan_ke_tanggal($jenis_periode, $acuan_periode);

        if ($jenis_periode === 'mingguan') {
            // 7 hari dihitung dari tanggal acuan
            return [$acuan->copy()->startOfDay(), $acuan->copy()->addDays(6)->endOfDay()];
        }

        if ($jenis_periode === 'bulanan') {
            return [$acuan->copy()->startOfMonth(), $acuan->copy()->endOfMonth()];
        }

        return [$acuan->copy()->startOfYear(), $acuan->copy()->endOfYear()];
    }

    // Mengubah isian acuan menjadi tanggal awal acuan; null jika kosong atau formatnya salah
    private function acuan_ke_tanggal($jenis_periode, $acuan_periode)
    {
        $format = [
            'mingguan' => 'Y-m-d',
            'bulanan'  => 'Y-m',
            'tahunan'  => 'Y',
        ][$jenis_periode] ?? null;

        if ($format === null || !is_string($acuan_periode) || trim($acuan_periode) === '') {
            return null;
        }

        try {
            $tanggal = Carbon::createFromFormat('!' . $format, trim($acuan_periode));
        } catch (\Throwable $e) {
            return null;
        }

        // Menolak tanggal yang "meluber", misalnya 2026-02-31
        if (!$tanggal || $tanggal->format($format) !== trim($acuan_periode)) {
            return null;
        }

        return $tanggal;
    }

    private function label_periode($jenis_periode, $tanggal_mulai, $tanggal_akhir)
    {
        $mulai = $tanggal_mulai->copy()->locale('id');
        $akhir = $tanggal_akhir->copy()->locale('id');

        if ($jenis_periode === 'mingguan') {
            return $mulai->translatedFormat('d F Y') . ' - ' . $akhir->translatedFormat('d F Y');
        }

        if ($jenis_periode === 'bulanan') {
            return $mulai->translatedFormat('F Y');
        }

        return 'Tahun ' . $mulai->translatedFormat('Y');
    }
}