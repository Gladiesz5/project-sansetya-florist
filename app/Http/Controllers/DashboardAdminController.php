<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Produk;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardAdminController extends Controller
{
    // Status pesanan yang dihitung sebagai penjualan (sudah dibayar)
    private $statusTerjual = ['Dibayar', 'Diproses', 'Dikirim', 'Selesai'];

    private function hitungPeriode($dari, $sampai)
    {
        $baris = DB::table('pesanan')
            ->whereIn('StatusPesanan', $this->statusTerjual)
            ->whereBetween('Tanggal', [$dari, $sampai])
            ->get(['TotalHarga']);

        $jumlah     = $baris->count();
        $pendapatan = (float) $baris->sum('TotalHarga');

        return [
            'pendapatan' => $pendapatan,
            'jumlah'     => $jumlah,
            'rata'       => $jumlah > 0 ? $pendapatan / $jumlah : 0,
        ];
    }

    private function persen($sekarang, $lalu)
    {
        if ($lalu <= 0) {
            return null;
        }
        return round((($sekarang - $lalu) / $lalu) * 100);
    }

    public function index()
    {
        // Grafik penjualan 7 hari terakhir
        $labelGrafik = [];
        $dataGrafik  = [];
        $mulai = Carbon::today()->subDays(6);

        $penjualan = DB::table('pesanan')
            ->whereIn('StatusPesanan', $this->statusTerjual)
            ->where('Tanggal', '>=', $mulai->copy()->startOfDay())
            ->get(['Tanggal', 'TotalHarga']);

        for ($i = 0; $i < 7; $i++) {
            $hari = $mulai->copy()->addDays($i);
            $labelGrafik[] = $hari->format('d M');
            $dataGrafik[]  = (float) $penjualan
                ->filter(fn ($p) => Carbon::parse($p->Tanggal)->isSameDay($hari))
                ->sum('TotalHarga');
        }

        // Ringkasan bulan ini dibanding bulan lalu
        $bulanIni  = $this->hitungPeriode(Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth());
        $bulanLalu = $this->hitungPeriode(
            Carbon::now()->subMonthNoOverflow()->startOfMonth(),
            Carbon::now()->subMonthNoOverflow()->endOfMonth()
        );

        return view('admin.dashboard', [
            'admin'          => Admin::find(session('id_admin')),
            'totalPenjualan' => (float) DB::table('pesanan')->whereIn('StatusPesanan', $this->statusTerjual)->sum('TotalHarga'),
            'totalPesanan'   => DB::table('pesanan')->count(),
            'totalProduk'    => Produk::count(),
            'totalPelanggan' => DB::table('pelanggan')->count(),
            'labelGrafik'    => $labelGrafik,
            'dataGrafik'     => $dataGrafik,
            'pesananTerbaru' => DB::table('pesanan')->orderByDesc('Tanggal')->limit(4)
                                  ->get(['NomorPesanan', 'Tanggal', 'StatusPesanan']),
            'bulanIni'       => $bulanIni,
            'persenPendapatan' => $this->persen($bulanIni['pendapatan'], $bulanLalu['pendapatan']),
            'persenPesanan'    => $this->persen($bulanIni['jumlah'], $bulanLalu['jumlah']),
            'persenRata'       => $this->persen($bulanIni['rata'], $bulanLalu['rata']),
        ]);
    }
}
