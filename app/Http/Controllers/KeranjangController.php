<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\DetailKeranjang;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KeranjangController extends Controller
{
    // Penanda keranjang tamu (belum login)
    private function tokenTamu()
    {
        if (!session()->has('token_keranjang')) {
            session(['token_keranjang' => Str::random(40)]);
        }

        return session('token_keranjang');
    }

    // Mengambil atau membuat keranjang
    private function ambilKeranjang()
    {
        if (session()->has('id_pelanggan')) {
            return Keranjang::firstOrCreate(
                ['IdPelanggan' => session('id_pelanggan')],
                ['SessionId' => $this->tokenTamu()]
            );
        }

        return Keranjang::firstOrCreate(
            [
                'SessionId' => $this->tokenTamu(),
                'IdPelanggan' => null
            ]
        );
    }

    // Jumlah harus bilangan bulat minimal 1
    private function jumlahValid($jumlah)
    {
        return filter_var($jumlah, FILTER_VALIDATE_INT) !== false
            && (int) $jumlah >= 1;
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
        // Validasi jumlah produk
        if (!$this->jumlahValid($request->Jumlah)) {

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Jumlah tidak valid.'
                ], 422);
            }

            return back()->with('error', 'Jumlah tidak valid');
        }

        // Validasi ID produk
        if (!$this->jumlahValid($request->IdProduk)) {

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak valid.'
                ], 422);
            }

            return back()->with('error', 'Produk tidak valid');
        }

        $produk = Produk::find($request->IdProduk);

        // Memastikan produk tersedia
        if (!$produk || $produk->StatusKetersediaan !== 'Tersedia') {

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak tersedia.'
                ], 422);
            }

            return back()->with('error', 'Produk tidak tersedia');
        }

        $keranjang = $this->ambilKeranjang();

        $detail = DetailKeranjang::where(
            'IdKeranjang',
            $keranjang->IdKeranjang
        )
            ->where('IdProduk', $produk->IdProduk)
            ->first();

        // Jika produk sudah ada, tambahkan jumlahnya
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

        // Menghitung total jumlah barang dalam keranjang
        $jumlahKeranjang = DetailKeranjang::where(
            'IdKeranjang',
            $keranjang->IdKeranjang
        )->sum('Jumlah');

        // Respons untuk penambahan produk melalui AJAX
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil ditambahkan ke keranjang.',
                'jumlah_keranjang' => (int) $jumlahKeranjang,
                'nama_produk' => $produk->NamaProduk,
            ]);
        }

        // Tetap berada di halaman sebelumnya
        return back()->with(
            'sukses',
            'Produk berhasil ditambahkan ke keranjang.'
        );
    }

    // Mengubah jumlah produk
    public function update(Request $request, $id)
    {
        if (!$this->jumlahValid($request->Jumlah)) {
            return redirect('/keranjang')
                ->with('error', 'Jumlah tidak valid');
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

    // Menghapus seluruh produk dari keranjang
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

    // Menyiapkan produk yang dipilih untuk checkout
    public function checkout(Request $request)
    {
        $request->validate([
            'produk_dipilih'   => 'required|array|min:1',
            'produk_dipilih.*' => 'required|integer|distinct',
        ], [
            'produk_dipilih.required' => 'Pilih minimal satu produk untuk checkout.',
            'produk_dipilih.min'      => 'Pilih minimal satu produk untuk checkout.',
        ]);

        $keranjang = $this->ambilKeranjang();

        $detail = DetailKeranjang::with('produk')
            ->where('IdKeranjang', $keranjang->IdKeranjang)
            ->whereIn('IdDetailKeranjang', $request->produk_dipilih)
            ->get();

        // Memastikan produk yang dipilih milik keranjang pelanggan
        if ($detail->count() !== count($request->produk_dipilih)) {
            return redirect('/keranjang')
                ->with('error', 'Produk yang dipilih tidak valid.');
        }

        // Memastikan semua produk masih tersedia
        foreach ($detail as $item) {
            if (
                !$item->produk ||
                $item->produk->StatusKetersediaan !== 'Tersedia'
            ) {
                return redirect('/keranjang')
                    ->with('error', 'Terdapat produk yang sudah tidak tersedia.');
            }
        }

        // Menyimpan ID produk terpilih ke session
        session([
            'checkout_produk' => $detail->pluck('IdProduk')
                ->unique()
                ->values()
                ->all()
        ]);

        // Jika belum login, arahkan ke halaman login pelanggan
        if (!session()->has('id_pelanggan')) {
            session(['url.intended' => url('/checkout')]);

            return redirect('/login-pelanggan')
                ->with(
                    'error',
                    'Silakan login terlebih dahulu untuk melanjutkan checkout.'
                );
        }

        return redirect('/checkout');
    }
}
