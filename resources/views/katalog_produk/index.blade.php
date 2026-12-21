
@extends('layouts.pelanggan')

@section('judul', 'Katalog')

@section('isi')

<style>
    #katalog {
        max-width: 1100px;
        margin: 0 auto;
        padding: 35px 20px 65px;
        color: #38252d;
    }

    /* JUDUL KATALOG */

    .label-katalog {
        color: #b03a5b;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 1.5px;
        margin-bottom: 8px;
    }

    .judul-katalog {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .subjudul-katalog {
        font-size: 14px;
        color: #8a7780;
        margin-bottom: 24px;
    }

    /* PENCARIAN */

    .search-wrapper {
        position: relative;
        margin-bottom: 18px;
    }

    .search-wrapper i {
        position: absolute;
        top: 50%;
        left: 18px;
        transform: translateY(-50%);
        color: #a58a96;
        font-size: 15px;
    }

    .search-katalog {
        border: 1px solid #efdee5;
        border-radius: 30px;
        padding: 12px 20px 12px 45px;
        background: white;
        font-size: 13px;
    }

    .search-katalog:focus {
        border-color: #dba6ba;
        box-shadow: none;
    }

    /* FILTER KATEGORI */

    .filter-katalog {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 25px;
    }

    .daftar-kategori {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .btn-kategori {
        background: white;
        color: #4b303b;
        border: 1px solid #efdee5;
        border-radius: 30px;
        padding: 8px 18px;
        font-size: 12px;
        font-weight: 500;
        transition: 0.2s;
    }

    .btn-kategori:hover {
        background: #fff5f7;
        border-color: #edbfd0;
    }

    .btn-kategori.active {
        background: #f8dfe9;
        border-color: #f8dfe9;
        color: #4b303b;
        font-weight: 600;
    }

    .jumlah-produk {
        font-size: 12px;
        color: #8a7780;
    }

    /* CARD PRODUK */

    .card-produk {
        background: white;
        border: 1px solid #f1e5ea;
        border-radius: 14px;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 3px 10px rgba(70, 35, 50, 0.06);
        transition: 0.25s;
    }

    .card-produk:hover {
        transform: translateY(-4px);
        box-shadow: 0 7px 18px rgba(70, 35, 50, 0.10);
    }

    .foto-produk {
        width: 100%;
        height: 210px;
        object-fit: cover;
        display: block;
    }

    .placeholder-foto {
        width: 100%;
        height: 210px;
        background: #fff5f7;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #b88a9c;
    }

    .placeholder-foto i {
        font-size: 45px;
    }

    .placeholder-foto small {
        font-size: 11px;
    }

    .isi-card {
        padding: 14px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .nama-produk {
        font-size: 15px;
        font-weight: 600;
        color: #38252d;
        margin-bottom: 5px;
    }

    .harga-produk {
        color: #b03a5b;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .deskripsi-produk {
        font-size: 12px;
        color: #8a7780;
        line-height: 1.6;
        margin-bottom: 10px;
    }

    /* STATUS PRODUK */

    .status-produk {
        font-size: 11px;
        display: flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 12px;
    }

    .status-tersedia {
        color: #54836a;
    }

    .status-habis {
        color: #999;
    }

    /* TOMBOL KERANJANG */

    .btn-keranjang {
        background: #f8dfe9;
        color: #4b303b;
        border: none;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
        padding: 11px 8px;
        width: 100%;
        transition: 0.2s;
    }

    .btn-keranjang:hover {
        background: #edbfd0;
        color: #4b303b;
    }

    .btn-keranjang:disabled {
        background: #eeeeee;
        color: #999;
        cursor: not-allowed;
        opacity: 1;
    }

    /* PRODUK KOSONG */


/* TOMBOL DETAIL PRODUK */

.btn-detail-produk {
    display: block;
    width: 100%;
    background: white;
    color: #b03a5b;
    border: 1px solid #dfbecb;
    border-radius: 30px;
    padding: 10px 8px;
    font-size: 12px;
    font-weight: 600;
    text-align: center;
    text-decoration: none;
    margin-top: 8px;
    transition: 0.2s;
}

.btn-detail-produk:hover {
    background: #fff5f7;
    color: #922e4a;
    border-color: #b03a5b;
}

@media (max-width: 576px) {
    .btn-detail-produk {
        font-size: 10px;
        padding: 10px 5px;
    }
}

    #produkKosong {
        color: #a58a96;
    }

    /* RESPONSIVE HP */

    @media (max-width: 576px) {

        #katalog {
            padding: 25px 15px 40px;
        }

        .judul-katalog {
            font-size: 27px;
        }

        .subjudul-katalog {
            font-size: 12px;
        }

        .foto-produk,
        .placeholder-foto {
            height: 155px;
        }

        .isi-card {
            padding: 10px;
        }

        .nama-produk {
            font-size: 13px;
        }

        .harga-produk {
            font-size: 12px;
        }

        .deskripsi-produk {
            font-size: 11px;
        }

        .btn-keranjang {
            font-size: 10px;
            padding: 10px 5px;
        }

        .btn-kategori {
            font-size: 11px;
            padding: 7px 12px;
        }
    }
</style>

<div id="katalog">

    <!-- JUDUL KATALOG -->

    <div class="baris-kembali">
        @include('partials.tombol_kembali', ['url' => url('/'), 'teks' => 'Kembali'])
        <div class="label-katalog">KOLEKSI BUNGA</div>
    </div>

    <h1 class="judul-katalog">Katalog</h1>

    <p class="subjudul-katalog">
        Temukan bunga yang tepat untuk setiap momen.
    </p>

    @if ($produk->isEmpty())

        <div class="alert alert-info text-center">
            Produk belum tersedia
        </div>

    @else

        <!-- PENCARIAN -->

        <div class="search-wrapper">
            <i class="bi bi-search"></i>

            <input type="text"
                   id="cariProduk"
                   class="form-control search-katalog"
                   placeholder="Cari produk...">
        </div>

        <!-- FILTER KATEGORI -->

        <div class="filter-katalog">

            <div class="daftar-kategori">

                <button type="button"
                        class="btn-kategori active"
                        data-kategori="Semua">
                    Semua
                </button>

                @foreach (array_keys(config('toko.kategori')) as $kategori)

                    <button type="button"
                            class="btn-kategori"
                            data-kategori="{{ $kategori }}">
                        {{ $kategori }}
                    </button>

                @endforeach

            </div>

            <div class="jumlah-produk">
                <span id="jumlahProduk">{{ $produk->count() }}</span>
                produk
            </div>

        </div>

        <!-- DAFTAR PRODUK -->

        <div class="row g-3" id="daftarProduk">

            @foreach ($produk as $item)

                @php
                    $tersedia = app(\App\Http\Controllers\KatalogProdukController::class)
                        ->cek_produk($item->id_produk);
                @endphp

                <div class="col-6 col-md-4 col-lg-3 produk-item"
                     data-nama="{{ strtolower($item->nama_produk) }}"
                     data-kategori="{{ $item->kategori }}"
                     data-cek="{{ route('katalog.cek', $item->id_produk) }}">

                    <div class="card-produk d-flex flex-column">

                        <!-- FOTO PRODUK -->

                        @if ($item->gambar && file_exists(public_path('images/produk/' . $item->gambar)))

                            <img src="{{ asset('images/produk/' . $item->gambar) }}"
     alt="{{ $item->nama_produk }}"
     class="foto-produk"
     id="gambarProduk-{{ $item->id_produk }}">

                        @else

                            <div class="placeholder-foto">
                                <i class="bi bi-flower1"></i>
                                <small>Foto belum tersedia</small>
                            </div>

                        @endif

                        <!-- INFORMASI PRODUK -->

                        <div class="isi-card">

                            <div class="nama-produk">
                                {{ $item->nama_produk }}
                            </div>

                            <div class="harga-produk">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </div>

                            <div class="deskripsi-produk">
                                {{ $item->deskripsi }}
                            </div>

                            <div class="mt-auto">

                                @if ($tersedia)

                                    <div class="status-produk status-tersedia">
                                        <i class="bi bi-check-circle"></i>
                                        Tersedia
                                    </div>

                                    <form action="{{ url('/keranjang/tambah') }}"
      method="POST"
      class="form-tambah-keranjang"
      data-gambar="#gambarProduk-{{ $item->id_produk }}">

                                        @csrf

                                        <input type="hidden"
                                               name="IdProduk"
                                               value="{{ $item->id_produk }}">

                                        <input type="hidden"
                                               name="Jumlah"
                                               value="1">

                                        <button type="submit"
                                                class="btn btn-keranjang">
                                            Tambah Keranjang
                                        </button>

                                    </form>

                                @else

                                    <div class="status-produk status-habis">
                                        <i class="bi bi-x-circle"></i>
                                        Tidak tersedia
                                    </div>

                                                                        <button type="button"
                                            class="btn btn-keranjang"
                                            disabled>
                                        Produk Habis
                                    </button>

                                                               @endif

                                <a href="{{ route('katalog.detail', $item->id_produk) }}"
                                   class="btn-detail-produk">
                                    Detail Produk
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

        <!-- PRODUK TIDAK DITEMUKAN -->

        <div id="produkKosong" class="text-center py-5 d-none">

            <i class="bi bi-search fs-1"></i>

            <p class="mt-2">
                Produk tidak ditemukan.
            </p>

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

            const cocokNama =
                item.dataset.nama.includes(kata);

            const cocokKategori =
                kategoriAktif === 'Semua' ||
                item.dataset.kategori === kategoriAktif;

            const cocok = cocokNama && cocokKategori;

            item.classList.toggle('d-none', !cocok);

            if (cocok) tampil++;

        });

        document.getElementById('jumlahProduk')
            .textContent = tampil;

        document.getElementById('produkKosong')
            .classList.toggle('d-none', tampil > 0);
    }

    function pilihKategori(kategori) {

        kategoriAktif = kategori;

        tombolKategori.forEach(function (btn) {

            btn.classList.toggle(
                'active',
                btn.dataset.kategori === kategori
            );

        });

        filterProduk();
    }

    if (kolomCari) {

        kolomCari.addEventListener('input', filterProduk);

        tombolKategori.forEach(function (tombol) {

            tombol.addEventListener('click', function () {

                pilihKategori(this.dataset.kategori);

            });

        });

        // Mengaktifkan kategori yang dipilih dari beranda

        const parameter = new URLSearchParams(window.location.search);

        const kategoriBeranda = parameter.get('kategori');

        const kategoriValid = Array.from(tombolKategori).some(
            btn => btn.dataset.kategori === kategoriBeranda
        );

        if (kategoriBeranda && kategoriValid) {

            pilihKategori(kategoriBeranda);

        } else {

            filterProduk();

        }

    }
</script>

@endsection
