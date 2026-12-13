<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\DetailKeranjang;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KeranjangController extends Controller
{
    // Penanda keranjang tamu (belum login), bertahan walau sesi diperbarui saat login
    private function tokenTamu()
    {
        if (!session()->has('token_keranjang')) {
            session(['token_keranjang' => Str::random(40)]);
        }
        return session('token_keranjang');
    }

    // Mengambil atau membuat keranjang (pelanggan login lewat IdPelanggan, tamu lewat SessionId)
    private function ambilKeranjang()
    {
        if (session()->has('id_pelanggan')) {
            return Keranjang::firstOrCreate(
                ['IdPelanggan' => session('id_pelanggan')],
                ['SessionId' => $this->tokenTamu()]
            );
        }

        return Keranjang::firstOrCreate(
            ['SessionId' => $this->tokenTamu(), 'IdPelanggan' => null]
        );
    }

    // Jumlah harus bilangan bulat minimal 1
    private function jumlahValid($jumlah)
    {
        return filter_var($jumlah, FILTER_VALIDATE_INT) !== false && (int) $jumlah >= 1;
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

        return view('pelanggan.keranjang', compact('keranjang', 'detail', 'total'));
    }

    // Menambahkan produk ke keranjang
    public function tambah(Request $request)
    {
        if (!$this->jumlahValid($request->Jumlah)) {
            return back()->with('error', 'Jumlah tidak valid');
        }

        $produk = Produk::find($request->IdProduk);

        if (!$produk || $produk->StatusKetersediaan !== 'Tersedia') {
            return back()->with('error', 'Produk tidak tersedia');
        }

        $keranjang = $this->ambilKeranjang();

        $detail = DetailKeranjang::where('IdKeranjang', $keranjang->IdKeranjang)
            ->where('IdProduk', $produk->IdProduk)
            ->first();

        if ($detail) {
            $detail->Jumlah += (int) $request->Jumlah;
            $detail->save();
        } else {
            DetailKeranjang::create([
                'IdKeranjang' => $keranjang->IdKeranjang,
                'IdProduk'    => $produk->IdProduk,
                'Jumlah'      => (int) $request->Jumlah,
            ]);
        }

        return redirect('/keranjang')
            ->with('sukses', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // Mengubah jumlah produk (jika tidak valid, jumlah kembali seperti semula)
    public function update(Request $request, $id)
    {
        if (!$this->jumlahValid($request->Jumlah)) {
            return redirect('/keranjang')->with('error', 'Jumlah tidak valid');
        }

        $keranjang = $this->ambilKeranjang();

        $detail = DetailKeranjang::where('IdDetailKeranjang', $id)
            ->where('IdKeranjang', $keranjang->IdKeranjang)
            ->firstOrFail();

        $detail->Jumlah = (int) $request->Jumlah;
        $detail->save();

        return redirect('/keranjang')
            ->with('sukses', 'Jumlah produk berhasil diperbarui.');
    }

    // Menghapus produk dari keranjang
    public function hapus($id)
    {
        $keranjang = $this->ambilKeranjang();

        $detail = DetailKeranjang::where('IdDetailKeranjang', $id)
            ->where('IdKeranjang', $keranjang->IdKeranjang)
            ->firstOrFail();

        $detail->delete();

        return redirect('/keranjang')
            ->with('sukses', 'Produk berhasil dihapus dari keranjang.');
    }

    public function hapusSemua()
    {
        $keranjang = $this->ambilKeranjang();

        DetailKeranjang::where('IdKeranjang', $keranjang->IdKeranjang)->delete();

        return redirect('/keranjang')
            ->with('sukses', 'Semua produk berhasil dihapus dari keranjang.');
    }
}
