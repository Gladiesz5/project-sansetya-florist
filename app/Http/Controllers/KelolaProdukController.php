<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class KelolaProdukController extends Controller
{
    private function aturan($wajibFoto)
    {
        return [
            'nama_produk' => 'required|max:100',
            'kategori'    => 'required|in:Buket,Bunga Hias Mobil,Bloom Box,Artificial,Vas Bunga,Custom',
            'deskripsi'   => 'required',
            'jenis_bunga' => 'nullable|string|max:100',
            'warna'       => 'nullable|string|max:100',
            'cocok_untuk' => 'nullable|string|max:255',
            'harga'       => 'required|integer|min:1',
            'gambar'      => ($wajibFoto ? 'required|' : 'nullable|') . 'mimes:jpg,jpeg,png|max:2048',
        ];
    }

    private function pesan()
    {
        return [
            'nama_produk.required' => 'Nama produk wajib diisi',
            'kategori.required'    => 'Kategori wajib dipilih',
            'kategori.in'          => 'Kategori tidak valid',
            'nama_produk.max'      => 'Nama produk maksimal 100 karakter',
            'deskripsi.required'   => 'Deskripsi wajib diisi',

            'jenis_bunga.string'   => 'Jenis bunga harus berupa teks',
            'jenis_bunga.max'      => 'Jenis bunga maksimal 100 karakter',
            'warna.string'         => 'Warna harus berupa teks',
            'warna.max'            => 'Warna maksimal 100 karakter',
            'cocok_untuk.string'   => 'Cocok untuk harus berupa teks',
            'cocok_untuk.max'      => 'Cocok untuk maksimal 255 karakter',

            'harga.required'       => 'Harga wajib diisi',
            'harga.integer'        => 'Harga harus berupa bilangan bulat',
            'harga.min'            => 'Harga harus lebih dari 0',
            'gambar.required'      => 'Foto wajib diisi',
            'gambar.mimes'         => 'Foto harus JPG/JPEG/PNG, maksimal 2 MB',
            'gambar.max'           => 'Foto harus JPG/JPEG/PNG, maksimal 2 MB',
            'gambar.uploaded'      => 'Foto harus JPG/JPEG/PNG, maksimal 2 MB',
        ];
    }

    private function simpanFoto($file)
    {
        $nama = time() . '_' . uniqid() . '.' . strtolower($file->getClientOriginalExtension());

        $file->move(public_path('images/produk'), $nama);

        return $nama;
    }

    private function hapusFoto($nama)
    {
        if ($nama && file_exists(public_path('images/produk/' . $nama))) {
            @unlink(public_path('images/produk/' . $nama));
        }
    }

    public function index(Request $request)
    {
        $produk = Produk::cariDanFilter($request->q, $request->status, 6);

        return view('admin.kelola_produk.index', [
            'produk'         => $produk,
            'totalProduk'    => Produk::count(),
            'totalTersedia'  => Produk::hitungPerStatus('Tersedia'),
            'totalHabis'     => Produk::hitungPerStatus('Habis'),
        ]);
    }

    public function create()
    {
        return view('admin.kelola_produk.create');
    }

    public function store(Request $request)
    {
        $request->validate($this->aturan(true), $this->pesan());

        Produk::tambahProduk([
            'NamaProduk'         => $request->nama_produk,
            'Kategori'           => $request->kategori,
            'Deskripsi'          => $request->deskripsi,
            'JenisBunga'         => $request->jenis_bunga,
            'Warna'              => $request->warna,
            'CocokUntuk'         => $request->cocok_untuk,
            'Harga'              => $request->harga,
            'Gambar'             => $this->simpanFoto($request->file('gambar')),
            'StatusKetersediaan' => 'Tersedia',
        ]);

        return redirect('/admin/produk')->with('sukses', 'Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $produk = Produk::cariProduk($id);

        return view('admin.kelola_produk.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        $produk = Produk::cariProduk($id);

        $request->validate($this->aturan(false), $this->pesan());

        $data = [
            'NamaProduk' => $request->nama_produk,
            'Kategori'   => $request->kategori,
            'Deskripsi'  => $request->deskripsi,
            'JenisBunga' => $request->input('jenis_bunga', $produk->JenisBunga),
            'Warna'      => $request->input('warna', $produk->Warna),
            'CocokUntuk' => $request->input('cocok_untuk', $produk->CocokUntuk),
            'Harga'      => $request->harga,
        ];

        if ($request->hasFile('gambar')) {
            $data['Gambar'] = $this->simpanFoto($request->file('gambar'));

            $this->hapusFoto($produk->Gambar);
        }

        Produk::ubahProduk($id, $data);

        return redirect('/admin/produk')->with('sukses', 'Produk berhasil diubah');
    }

    public function ubahStatus(Request $request, $id)
    {
        if (!Produk::ubahStatus($id, $request->status)) {
            return back()->with('error', 'Status gagal disimpan');
        }

        return back()->with('sukses', 'Status ketersediaan berhasil diperbarui');
    }

    public function destroy($id)
    {
        $produk = Produk::cariProduk($id);

        try {
            Produk::hapusProduk($id);
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Produk tidak dapat dihapus karena sudah dipakai pada pesanan');
        }

        $this->hapusFoto($produk->Gambar);

        return redirect('/admin/produk')->with('sukses', 'Produk berhasil dihapus');
    }
}