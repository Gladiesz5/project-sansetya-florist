@extends('layouts.pelanggan')

@section('judul', 'Katalog')

@section('isi')

<style>
    .search-katalog { border: 1px solid #f1dce4; border-radius: 30px; padding: 12px 20px; background: white; }
    .search-katalog:focus { border-color: #b03a5b; box-shadow: none; }
    .card-produk { background: #fff5f7; border: none; border-radius: 15px; padding: 10px; height: 100%;
                   box-shadow: 0 2px 8px rgba(0,0,0,0.05); transition: 0.2s; }
    .card-produk:hover { transform: translateY(-4px); }
    .foto-produk { width: 100%; height: 230px; object-fit: cover; border-radius: 10px; }
    .placeholder-foto { height: 230px; background: #f8dfe9; border-radius: 10px; display: flex; flex-direction: column;
                        align-items: center; justify-content: center; color: #b88a9c; }
    .placeholder-foto i { font-size: 55px; }
    .nama-produk { font-size: 17px; font-weight: 600; margin-top: 12px; margin-bottom: 5px; }
    .deskripsi-produk { font-size: 13px; color: #7a6570; margin-bottom: 8px; }
    .harga-produk { color: #b03a5b; font-weight: 600; margin-bottom: 10px; }
    .btn-keranjang { background: #f8dfe9; color: #4b303b; border: none; border-radius: 8px; font-weight: 600; padding: 9px; width: 100%; }
    .btn-keranjang:hover { background: #b03a5b; color: white; }
    .btn-kategori {
    background: #f8dfe9;
    color: #4b303b;
    border: none;
    border-radius: 25px;
    padding: 9px 20px;
    font-size: 14px;
    font-weight: 500;
    transition: 0.2s;
}

.btn-kategori:hover,
.btn-kategori.active {
    background: #b03a5b;
    color: white;
}
    @media (max-width: 576px) {
        .foto-produk, .placeholder-foto { height: 150px; }
        .nama-produk { font-size: 14px; }
        .btn-keranjang { font-size: 12px; }
    }
</style>

<div id="katalog">

    <h3 class="mb-4">Katalog Produk</h3>

    @if ($produk->isEmpty())

        {{-- tampil_produk_kosong() --}}
        <div class="alert alert-info text-center">Produk belum tersedia</div>

    @else

        <div class="mb-4">
            <input type="text" id="cariProduk" class="form-control search-katalog" placeholder="Cari produk...">
        </div>


        <div class="d-flex flex-wrap gap-2 mb-4">

    <button type="button" class="btn-kategori active"
            data-kategori="Semua">
        Semua
    </button>

    @foreach (['Buket', 'Bunga Hias Mobil', 'Bloom Box', 'Artificial', 'Vas Bunga', 'Custom'] as $kategori)
        <button type="button" class="btn-kategori"
                data-kategori="{{ $kategori }}">
            {{ $kategori }}
        </button>
    @endforeach

</div>

        <div class="row g-3" id="daftarProduk">
        @foreach ($produk as $item)

            {{-- route_cek_produk(id_produk) -> cek_produk(id_produk) pada KatalogProdukController --}}
            @php
                $tersedia = app(\App\Http\Controllers\KatalogProdukController::class)->cek_produk($item->id_produk);
            @endphp

            <div class="col-6 col-md-4 produk-item"
                 data-nama="{{ strtolower($item->nama_produk) }}"
                 data-kategori="{{ $item->kategori }}"
                 data-cek="{{ route('katalog.cek', $item->id_produk) }}">
                <div class="card-produk d-flex flex-column">

                    @if ($item->gambar && file_exists(public_path('images/produk/' . $item->gambar)))
                        <img src="{{ asset('images/produk/' . $item->gambar) }}" alt="{{ $item->nama_produk }}" class="foto-produk">
                    @else
                        <div class="placeholder-foto">
                            <i class="bi bi-flower1"></i>
                            <small>Foto belum tersedia</small>
                        </div>
                    @endif

                    <div class="nama-produk">{{ $item->nama_produk }}</div>
                    <div class="deskripsi-produk">{{ $item->deskripsi }}</div>
                    <div class="harga-produk">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>

                    <div class="mt-auto">
                        @if ($tersedia)
                            {{-- tampil_produk_tersedia() --}}
                            <span class="badge bg-success mb-2">Tersedia</span>

                            <form action="{{ url('/keranjang/tambah') }}" method="POST">
                                @csrf
                                <input type="hidden" name="IdProduk" value="{{ $item->id_produk }}">
                                <input type="hidden" name="Jumlah" value="1">
                                <button type="submit" class="btn btn-keranjang">
                                    <i class="bi bi-cart-fill"></i> Tambah ke Keranjang
                                </button>
                            </form>
                        @else
                            {{-- tampil_produk_habis() --}}
                            <span class="badge bg-secondary">Tidak tersedia</span>
                        @endif
                    </div>

                </div>
            </div>

        @endforeach
        </div>

        <div id="produkKosong" class="text-center py-5 d-none">
            <i class="bi bi-search fs-1"></i>
            <p class="mt-2">Produk tidak ditemukan.</p>
        </div>

    @endif

</div>

<script>
    const kolomCari = document.getElementById('cariProduk');
    const tombolKategori = document.querySelectorAll('.btn-kategori');
    const daftarProduk = document.querySelectorAll('.produk-item');

    let kategoriAktif = 'Semua';

    function filterProduk() {
        const kata = kolomCari.value.toLowerCase().trim();
        let tampil = 0;

        daftarProduk.forEach(function (item) {

            const cocokNama = item.dataset.nama.includes(kata);

            const cocokKategori =
                kategoriAktif === 'Semua' ||
                item.dataset.kategori === kategoriAktif;

            const cocok = cocokNama && cocokKategori;

            item.classList.toggle('d-none', !cocok);

            if (cocok) tampil++;
        });

        document.getElementById('produkKosong')
            .classList.toggle('d-none', tampil > 0);
    }

    if (kolomCari) {

        kolomCari.addEventListener('input', filterProduk);

        tombolKategori.forEach(function (tombol) {

            tombol.addEventListener('click', function () {

                tombolKategori.forEach(function (btn) {
                    btn.classList.remove('active');
                });

                this.classList.add('active');

                kategoriAktif = this.dataset.kategori;

                filterProduk();
            });

        });

    }
</script>

@endsection
