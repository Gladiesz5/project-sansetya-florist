<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\DetailKeranjang;
use App\Models\KelolaProduk;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    // Mengambil atau membuat keranjang pelanggan
    private function ambilKeranjang()
    {
        return Keranjang::firstOrCreate(
            [
                'IdPelanggan' => session('id_pelanggan')
            ],
            [
                'SessionId' => session()->getId()
            ]
        );
    }

    // Menampilkan isi keranjang
    public function index()
    {
        $keranjang = $this->ambilKeranjang();

        $detail = DetailKeranjang::with('produk')
            ->where('IdKeranjang', $keranjang->IdKeranjang)
            ->get();

        $total = 0;

        foreach ($detail as $item) {
            $total += $item->produk->Harga * $item->Jumlah;
        }

        return view('pelanggan.keranjang', compact(
            'keranjang',
            'detail',
            'total'
        ));
    }

    // Menambahkan produk ke keranjang
    public function tambah(Request $request)
    {
        $request->validate([
            'IdProduk' => 'required|integer|exists:produk,IdProduk',
            'Jumlah' => 'required|integer|min:1'
        ]);

        $produk = KelolaProduk::find($request->IdProduk);

        if (!$produk || $produk->StatusKetersediaan !== 'Tersedia') {
            return back()->with('error', 'Produk sedang tidak tersedia.');
        }

        $keranjang = $this->ambilKeranjang();

        $detail = DetailKeranjang::where(
            'IdKeranjang',
            $keranjang->IdKeranjang
        )->where(
            'IdProduk',
            $produk->IdProduk
        )->first();

        if ($detail) {
            $detail->Jumlah += $request->Jumlah;
            $detail->save();
        } else {
            DetailKeranjang::create([
                'IdKeranjang' => $keranjang->IdKeranjang,
                'IdProduk' => $produk->IdProduk,
                'Jumlah' => $request->Jumlah
            ]);
        }

        return redirect('/keranjang')
            ->with('sukses', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // Mengubah jumlah produk
    public function update(Request $request, $id)
    {
        $request->validate([
            'Jumlah' => 'required|integer|min:1'
        ]);

        $keranjang = $this->ambilKeranjang();

        $detail = DetailKeranjang::where(
            'IdDetailKeranjang',
            $id
        )->where(
            'IdKeranjang',
            $keranjang->IdKeranjang
        )->firstOrFail();

        $detail->Jumlah = $request->Jumlah;
        $detail->save();

        return redirect('/keranjang')
            ->with('sukses', 'Jumlah produk berhasil diperbarui.');
    }

    // Menghapus produk dari keranjang
    public function hapus($id)
    {
        $keranjang = $this->ambilKeranjang();

        $detail = DetailKeranjang::where(
            'IdDetailKeranjang',
            $id
        )->where(
            'IdKeranjang',
            $keranjang->IdKeranjang
        )->firstOrFail();

        $detail->delete();

        return redirect('/keranjang')
            ->with('sukses', 'Produk berhasil dihapus dari keranjang.');
    }

    public function hapusSemua()
{
    $keranjang = $this->ambilKeranjang();

    DetailKeranjang::where(
        'IdKeranjang',
        $keranjang->IdKeranjang
    )->delete();

    return redirect('/keranjang')
        ->with('sukses', 'Semua produk berhasil dihapus dari keranjang.');
}

}
