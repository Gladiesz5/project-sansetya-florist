<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\DetailKeranjang;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function index()
    {
        $idPelanggan = session('id_pelanggan');

        $pelanggan = Pelanggan::findOrFail($idPelanggan);

        // Mengambil ID produk yang dipilih
        $produkDipilih = session('checkout_produk', []);

        if (empty($produkDipilih)) {
            return redirect('/keranjang')
                ->with('error', 'Pilih produk terlebih dahulu.');
        }

        // Mengambil keranjang milik pelanggan
        $keranjang = Keranjang::where(
            'IdPelanggan',
            $idPelanggan
        )->first();

        if (!$keranjang) {
            return redirect('/keranjang')
                ->with('error', 'Keranjang kosong atau ada produk tidak tersedia');
        }

        // Mengambil produk terpilih
        $detail = DetailKeranjang::with('produk')
            ->where('IdKeranjang', $keranjang->IdKeranjang)
            ->whereIn('IdProduk', $produkDipilih)
            ->get();

        // Memastikan semua produk pilihan masih ada
        if (
            $detail->isEmpty() ||
            $detail->pluck('IdProduk')->unique()->count()
                !== count($produkDipilih)
        ) {
            return redirect('/keranjang')
                ->with('error', 'Keranjang kosong atau ada produk tidak tersedia');
        }

        // Memastikan produk masih tersedia
        foreach ($detail as $item) {
            if (
                !$item->produk ||
                $item->produk->StatusKetersediaan !== 'Tersedia'
            ) {
                return redirect('/keranjang')
                    ->with('error', 'Keranjang kosong atau ada produk tidak tersedia');
            }
        }

        // Menghitung subtotal produk
        $total = 0;

        foreach ($detail as $item) {
            $total += $item->produk->Harga * $item->Jumlah;
        }

        return view('pelanggan.checkout', compact(
            'pelanggan',
            'keranjang',
            'detail',
            'total'
        ));
    }

    // Menyimpan pesanan reguler
    public function store(Request $request)
    {
        $idPelanggan = session('id_pelanggan');

        $produkDipilih = session('checkout_produk', []);

        if (empty($produkDipilih)) {
            return redirect('/keranjang')
                ->with('error', 'Pilih produk terlebih dahulu.');
        }

        $sekarang = now('Asia/Jakarta');

        // Validasi data checkout sesuai SRS
        $data = $request->validate([
            'metode_penerimaan' => [
                'required',
                'in:Self Pick Up,Delivery'
            ],

            'nama_penerima' => [
                'required',
                'string',
                'max:50',
                'regex:/^[\p{L} ]+$/u'
            ],

            'no_telepon_penerima' => [
                'required',
                'regex:/^(08|62)[0-9]{8,11}$/'
            ],

            'alamat_pengiriman' => [
                'exclude_unless:metode_penerimaan,Delivery',
                'required',
                'string',
                'max:255'
            ],

            'tanggal_penerimaan' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:' . $sekarang->toDateString()
            ],

            'jam_penerimaan' => [
                'required',
                'date_format:H:i'
            ],

        ], [
            'metode_penerimaan.required' =>
                'Pilih metode penerimaan',

            'metode_penerimaan.in' =>
                'Pilih metode penerimaan',

            'nama_penerima.required' =>
                'Nama dan nomor telepon wajib diisi dengan benar',

            'nama_penerima.string' =>
                'Nama harus berupa teks.',

            'nama_penerima.max' =>
                'Nama dan nomor telepon wajib diisi dengan benar',

            'nama_penerima.regex' =>
                'Nama dan nomor telepon wajib diisi dengan benar',

            'no_telepon_penerima.required' =>
                'Nama dan nomor telepon wajib diisi dengan benar',

            'no_telepon_penerima.regex' =>
                'Nama dan nomor telepon wajib diisi dengan benar',

            'alamat_pengiriman.required' =>
                'Alamat pengiriman wajib diisi',

            'alamat_pengiriman.string' =>
                'Alamat pengiriman harus berupa teks.',

            'alamat_pengiriman.max' =>
                'Alamat pengiriman maksimal 255 karakter.',

            'tanggal_penerimaan.required' =>
                'Tanggal dan jam wajib diisi dan tidak boleh sebelum waktu sekarang',

            'tanggal_penerimaan.date_format' =>
                'Format tanggal penerimaan tidak valid.',

            'tanggal_penerimaan.after_or_equal' =>
                'Tanggal dan jam wajib diisi dan tidak boleh sebelum waktu sekarang',

            'jam_penerimaan.required' =>
                'Tanggal dan jam wajib diisi dan tidak boleh sebelum waktu sekarang',

            'jam_penerimaan.date_format' =>
                'Format jam penerimaan harus HH:MM.',
        ]);

        // Validasi jam jika tanggal penerimaan hari ini
        if (
            $data['tanggal_penerimaan'] === $sekarang->toDateString() &&
            $data['jam_penerimaan'] < $sekarang->format('H:i')
        ) {
            return back()
                ->withErrors([
                    'jam_penerimaan' =>
                        'Tanggal dan jam wajib diisi dan tidak boleh sebelum waktu sekarang'
                ])
                ->withInput();
        }

        // Memastikan pelanggan masih terdaftar
        Pelanggan::findOrFail($idPelanggan);

        // Menyimpan pesanan menggunakan transaksi database
        $pesanan = DB::transaction(function () use (
            $idPelanggan,
            $produkDipilih,
            $data
        ) {

            // Mengambil dan mengunci keranjang pelanggan
            $keranjang = Keranjang::where(
                'IdPelanggan',
                $idPelanggan
            )->lockForUpdate()->first();

            if (!$keranjang) {
                throw ValidationException::withMessages([
                    'keranjang' => 'Keranjang kosong atau ada produk tidak tersedia'
                ]);
            }

            // Mengambil detail keranjang yang dipilih
            $detail = DetailKeranjang::where(
                'IdKeranjang',
                $keranjang->IdKeranjang
            )
                ->whereIn('IdProduk', $produkDipilih)
                ->lockForUpdate()
                ->get();

            // Memastikan produk pilihan masih ada
            if (
                $detail->isEmpty() ||
                $detail->pluck('IdProduk')->unique()->count()
                    !== count($produkDipilih)
            ) {
                throw ValidationException::withMessages([
                    'keranjang' =>
                        'Keranjang kosong atau ada produk tidak tersedia'
                ]);
            }

            // Mengambil dan mengunci data produk
            $produk = Produk::whereIn(
                'IdProduk',
                $produkDipilih
            )
                ->orderBy('IdProduk')
                ->lockForUpdate()
                ->get()
                ->keyBy('IdProduk');

            // Menghitung total harga dari database
            $totalSen = 0;

            foreach ($detail as $item) {

                $dataProduk = $produk->get($item->IdProduk);

                if (
                    !$dataProduk ||
                    $dataProduk->StatusKetersediaan !== 'Tersedia'
                ) {
                    throw ValidationException::withMessages([
                        'keranjang' =>
                            'Keranjang kosong atau ada produk tidak tersedia'
                    ]);
                }

                if ($item->Jumlah < 1) {
                    throw ValidationException::withMessages([
                        'keranjang' =>
                            'Jumlah produk tidak valid.'
                    ]);
                }

                $hargaSen = (int) round($dataProduk->Harga * 100);

                $totalSen += $hargaSen * $item->Jumlah;
            }

            // Memastikan total sesuai kapasitas kolom database
            if ($totalSen <= 0 || $totalSen > 9999999999) {
                throw ValidationException::withMessages([
                    'keranjang' => 'Total harga pesanan tidak valid.'
                ]);
            }

$total = number_format($totalSen / 100, 2, '.', '');

// Membuat nomor pesanan sementara
$nomorSementara = 'TMP-' . Str::uuid();

// Menyimpan data pesanan
$pesanan = Pesanan::create([
                'IdPelanggan' => $idPelanggan,

                'NomorPesanan' => $nomorSementara,

                'JenisPesanan' => 'Reguler',

                'Tanggal' => now('Asia/Jakarta'),

                'TotalHarga' => $total,

                'MetodePenerimaan' =>
                    $data['metode_penerimaan'],

                'NamaPenerima' =>
                    $data['nama_penerima'],

                'NoTeleponPenerima' =>
                    $data['no_telepon_penerima'],

                'AlamatPengiriman' =>
                    $data['metode_penerimaan'] === 'Delivery'
                        ? $data['alamat_pengiriman']
                        : null,

                'TanggalPenerimaan' =>
                    $data['tanggal_penerimaan'],

                'JamPenerimaan' =>
                    $data['jam_penerimaan'],

                'StatusPesanan' => 'MenungguPembayaran',
]);

// Membuat nomor pesanan sesuai ID database
$pesanan->NomorPesanan = $this->buatNomorPesanan();

$pesanan->save();

// Menyimpan setiap produk ke detail pesanan
foreach ($detail as $item) {

                $dataProduk = $produk->get($item->IdProduk);

                DetailPesanan::create([
                    'IdPesanan' => $pesanan->IdPesanan,

                    'IdProduk' => $item->IdProduk,

                    'Jumlah' => $item->Jumlah,

                    'HargaSatuan' => $dataProduk->Harga,
                ]);
            }

            // Menghapus produk yang berhasil dipesan
            // Produk lain yang tidak dipilih tetap di keranjang
            DetailKeranjang::where(
                'IdKeranjang',
                $keranjang->IdKeranjang
            )
                ->whereIn(
                    'IdDetailKeranjang',
                    $detail->pluck('IdDetailKeranjang')
                )
                ->delete();

            return $pesanan;
        });

        // Menghapus session pilihan checkout
        session()->forget('checkout_produk');

        // Mengarahkan pelanggan ke detail pesanan
        return redirect()
            ->route('riwayat.detail', [
                'id' => $pesanan->IdPesanan
            ])
            ->with(
                'sukses',
                'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran.'
            );
    }

    private function buatNomorPesanan()
{
    do {
        $nomor = 'SST-' .
            now()->format('ymd') .
            '-' .
            strtoupper(Str::random(4));

    } while (
        Pesanan::where('NomorPesanan', $nomor)->exists()
    );

    return $nomor;
}
}