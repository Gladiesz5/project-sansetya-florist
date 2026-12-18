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

    // Memproses tombol Tampilkan: validasi periode, hitung rentang, ambil data transaksi dan total
    public function filter_laporan(Request $request)
    {
        $jenis_periode = $request->input('jenis_periode');
        $acuan_periode = $request->input('acuan_periode');

        $data = [
            'jenis_periode' => $jenis_periode,
            'acuan_periode' => $acuan_periode,
        ];

        if (!$this->validasi_periode($jenis_periode, $acuan_periode)) {
            $pola = [
                'mingguan' => '/^\d{4}-\d{2}-\d{2}$/',
                'bulanan'  => '/^\d{4}-\d{2}$/',
                'tahunan'  => '/^\d{4}$/',
            ];

            $terisi = is_string($jenis_periode) && isset($pola[$jenis_periode])
                && is_string($acuan_periode) && preg_match($pola[$jenis_periode], trim($acuan_periode));

            $data['pesan_error'] = $terisi
                ? 'Periode tidak boleh melewati hari ini'
                : 'Pilih jenis periode dan isi acuan periode';

            return view('laporan_penjualan.index', $data);
        }

        [$tanggal_mulai, $tanggal_akhir] = $this->hitung_rentang($jenis_periode, $acuan_periode);

        $data['tanggal_mulai'] = $tanggal_mulai;
        $data['tanggal_akhir'] = $tanggal_akhir;

        $transaksi = LaporanPenjualanModel::get_transaksi($tanggal_mulai, $tanggal_akhir);

        if ($transaksi->isEmpty()) {
            $data['data_kosong'] = true;

            return view('laporan_penjualan.index', $data);
        }

        $data['transaksi']       = $transaksi;
        $data['total_penjualan'] = LaporanPenjualanModel::get_total_penjualan($tanggal_mulai, $tanggal_akhir);

        return view('laporan_penjualan.index', $data);
    }

    // true jika jenis_periode dan acuan_periode sudah diisi serta acuan_periode tidak melewati hari ini
    public function validasi_periode($jenis_periode, $acuan_periode)
    {
        $format = is_string($jenis_periode)
            ? (['mingguan' => 'Y-m-d', 'bulanan' => 'Y-m', 'tahunan' => 'Y'][$jenis_periode] ?? null)
            : null;

        if ($format === null || !is_string($acuan_periode) || trim($acuan_periode) === '') {
            return false;
        }

        try {
            $acuan = Carbon::createFromFormat('!' . $format, trim($acuan_periode));
        } catch (\Throwable $e) {
            return false;
        }

        // Menolak tanggal yang "meluber", misalnya 2026-02-31
        if (!$acuan || $acuan->format($format) !== trim($acuan_periode)) {
            return false;
        }

        return $acuan->lte(Carbon::today());
    }

    // Menghitung tanggal_mulai dan tanggal_akhir berdasarkan jenis_periode (mingguan, bulanan, tahunan)
    public function hitung_rentang($jenis_periode, $acuan_periode)
    {
        if ($jenis_periode === 'mingguan') {
            // 7 hari dihitung dari tanggal acuan
            $acuan = Carbon::createFromFormat('!Y-m-d', trim($acuan_periode));

            return [$acuan->copy()->startOfDay(), $acuan->copy()->addDays(6)->endOfDay()];
        }

        if ($jenis_periode === 'bulanan') {
            $acuan = Carbon::createFromFormat('!Y-m', trim($acuan_periode));

            return [$acuan->copy()->startOfMonth(), $acuan->copy()->endOfMonth()];
        }

        $acuan = Carbon::createFromFormat('!Y', trim($acuan_periode));

        return [$acuan->copy()->startOfYear(), $acuan->copy()->endOfYear()];
    }
}