
@extends('layouts.pelanggan')

@section('judul', $produk->nama_produk)

@push('styles')

<style>
    #detailProduk {
        max-width: 1100px;
        margin: 0 auto;
        padding: 20px 20px 65px;
        color: #38252d;
    }

    /* BREADCRUMB */

    .breadcrumb-produk {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 12px;
        color: #8a7780;
        margin-bottom: 25px;
    }

    .breadcrumb-produk a {
        color: #8a7780;
        text-decoration: none;
    }

    .breadcrumb-produk a:hover {
        color: #b03a5b;
    }

    /* FOTO PRODUK */

    .foto-detail {
        width: 100%;
        height: 490px;
        object-fit: cover;
        border-radius: 18px;
        display: block;
    }

    .placeholder-detail {
        width: 100%;
        height: 490px;
        background: #fff5f7;
        border-radius: 18px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #b88a9c;
    }

    .placeholder-detail i {
        font-size: 85px;
    }

    /* INFORMASI PRODUK */

    .informasi-detail {
        padding: 12px 0 12px 15px;
    }

    .kategori-detail {
        color: #b03a5b;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .nama-detail {
        font-size: 32px;
        font-weight: 700;
        line-height: 1.3;
        margin-bottom: 10px;
    }

    .harga-detail {
        font-size: 25px;
        font-weight: 600;
        color: #b03a5b;
        margin-bottom: 20px;
    }

    .garis-detail {
        border: 0;
        border-top: 1px solid #efdee5;
        opacity: 1;
        margin: 20px 0;
    }

    .deskripsi-detail {
        color: #8a7780;
        font-size: 14px;
        line-height: 1.9;
        white-space: pre-line;
        margin-bottom: 25px;
    }

    /* INFORMASI TAMBAHAN */

    .atribut-detail {
        display: grid;
        grid-template-columns: 130px 1fr;
        gap: 12px;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .label-atribut {
        color: #8a7780;
    }

    .nilai-atribut {
        font-weight: 500;
    }

    .tersedia-detail {
        color: #54836a;
    }

    .habis-detail {
        color: #999;
    }

    /* JUMLAH DAN SUBTOTAL */

    .jumlah-subtotal {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 35px;
        margin-bottom: 25px;
    }

    .label-jumlah {
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 10px;
    }

    .kontrol-jumlah {
        display: flex;
        align-items: center;
        border: 1px solid #efdee5;
        border-radius: 30px;
        overflow: hidden;
        width: fit-content;
    }

    .btn-jumlah {
        border: none;
        background: white;
        color: #4b303b;
        width: 38px;
        height: 40px;
        font-size: 17px;
        transition: 0.2s;
    }

    .btn-jumlah:hover:not(:disabled) {
        background: #f8dfe9;
    }

    .btn-jumlah:disabled {
        color: #bbb;
        cursor: not-allowed;
    }

    .input-jumlah {
        width: 45px;
        height: 40px;
        border: none;
        outline: none;
        text-align: center;
        font-size: 14px;
        color: #38252d;
        background: white;
    }

    .label-subtotal {
        color: #8a7780;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .harga-subtotal {
        font-size: 19px;
        font-weight: 700;
    }

    /* TOMBOL */

    .aksi-detail {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .btn-tambah-detail,
    .btn-lihat-keranjang {
        flex: 1;
        border-radius: 30px;
        padding: 13px 16px;
        font-size: 12px;
        font-weight: 600;
        text-align: center;
        text-decoration: none;
        transition: 0.2s;
    }

    .btn-tambah-detail {
        background: #f8dfe9;
        color: #4b303b;
        border: 1px solid #f8dfe9;
    }

    .btn-tambah-detail:hover:not(:disabled) {
        background: #edbfd0;
        border-color: #edbfd0;
    }

    .btn-tambah-detail:disabled {
        background: #eee;
        color: #999;
        border-color: #eee;
        cursor: not-allowed;
    }

    .btn-lihat-keranjang {
        background: white;
        border: 1px solid #dfbecb;
        color: #b03a5b;
    }

    .btn-lihat-keranjang:hover {
        background: #fff5f7;
        color: #922e4a;
    }

    /* RESPONSIVE HP */

    @media (max-width: 767px) {
        #detailProduk {
            padding: 10px 10px 40px;
        }

        .foto-detail,
        .placeholder-detail {
            height: 350px;
        }

        .informasi-detail {
            padding: 5px 0;
        }

        .nama-detail {
            font-size: 26px;
        }

        .harga-detail {
            font-size: 22px;
        }

        .jumlah-subtotal {
            gap: 25px;
        }

        .aksi-detail {
            flex-direction: column;
        }
    }
</style>

@endpush

@section('isi')

@php
    $tersedia = $produk->status_ketersediaan === 'Tersedia';
@endphp

<div id="detailProduk">

    <!-- BREADCRUMB -->

    <div class="breadcrumb-produk">

        <a href="/">Beranda</a>

        <span>/</span>

        <a href="{{ route('katalog.index') }}">
            Katalog
        </a>

        <span>/</span>

        <span>{{ $produk->nama_produk }}</span>

    </div>

    <div class="row g-4">

        <!-- FOTO PRODUK -->

        <div class="col-md-6">

            @if($produk->gambar && file_exists(public_path('images/produk/' . $produk->gambar)))

                <img src="{{ asset('images/produk/' . $produk->gambar) }}"
                     alt="{{ $produk->nama_produk }}"
                     class="foto-detail">

            @else

                <div class="placeholder-detail">

                    <i class="bi bi-flower1"></i>

                    <small>Foto belum tersedia</small>

                </div>

            @endif

        </div>

        <!-- INFORMASI PRODUK -->

        <div class="col-md-6">

            <div class="informasi-detail">

                <div class="kategori-detail">
                    {{ $produk->kategori }}
                </div>

                <h1 class="nama-detail">
                    {{ $produk->nama_produk }}
                </h1>

                <div class="harga-detail">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </div>

                <hr class="garis-detail">

                <div class="deskripsi-detail">{{ $produk->deskripsi }}</div>

                <!-- ATRIBUT PRODUK -->

                <div class="atribut-detail">

                    <span class="label-atribut">
                        Kategori
                    </span>

                    <span class="nilai-atribut">
                        {{ $produk->kategori }}
                    </span>

                </div>

                <div class="atribut-detail">

                    <span class="label-atribut">
                        Ketersediaan
                    </span>

                    @if($tersedia)

                        <span class="nilai-atribut tersedia-detail">

                            <i class="bi bi-check-circle"></i>

                            Tersedia

                        </span>

                    @else

                        <span class="nilai-atribut habis-detail">

                            <i class="bi bi-x-circle"></i>

                            Tidak tersedia

                        </span>

                    @endif

                </div>

                <hr class="garis-detail">

                <!-- FORM TAMBAH KERANJANG -->

                <form action="{{ url('/keranjang/tambah') }}"
                      method="POST">

                    @csrf

                    <input type="hidden"
                           name="IdProduk"
                           value="{{ $produk->id_produk }}">

                    <div class="jumlah-subtotal">

                        <div>

                            <div class="label-jumlah">
                                Jumlah
                            </div>

                            <div class="kontrol-jumlah">

                                <button type="button"
                                        id="kurangJumlah"
                                        class="btn-jumlah"
                                        aria-label="Kurangi jumlah"
                                        disabled>

                                    <i class="bi bi-dash"></i>

                                </button>

                                <input type="text"
                                       name="Jumlah"
                                       id="jumlahProduk"
                                       class="input-jumlah"
                                       value="1"
                                       aria-label="Jumlah produk"
                                       readonly>

                                <button type="button"
                                        id="tambahJumlah"
                                        class="btn-jumlah"
                                        aria-label="Tambah jumlah"
                                        @disabled(!$tersedia)>

                                    <i class="bi bi-plus"></i>

                                </button>

                            </div>

                        </div>

                        <div>

                            <div class="label-subtotal">
                                Subtotal
                            </div>

                            <div class="harga-subtotal"
                                 id="subtotalProduk">

                                Rp {{ number_format($produk->harga, 0, ',', '.') }}

                            </div>

                        </div>

                    </div>

                    <!-- TOMBOL AKSI -->

                    <div class="aksi-detail">

                        <button type="submit"
                                class="btn-tambah-detail"
                                @disabled(!$tersedia)>

                            @if($tersedia)

                                Tambah Keranjang

                            @else

                                Produk Habis

                            @endif

                        </button>

                        <a href="{{ url('/keranjang') }}"
                           class="btn-lihat-keranjang">

                            Lihat Keranjang

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script>
    const hargaProduk = Number(@json($produk->harga));
    const produkTersedia = @json($tersedia);

    const inputJumlah = document.getElementById('jumlahProduk');
    const tombolKurang = document.getElementById('kurangJumlah');
    const tombolTambah = document.getElementById('tambahJumlah');
    const subtotalProduk = document.getElementById('subtotalProduk');

    let jumlah = 1;

    function hitungSubtotal() {

        inputJumlah.value = jumlah;

        const subtotal = hargaProduk * jumlah;

        subtotalProduk.textContent =
            'Rp ' + subtotal.toLocaleString('id-ID');

        tombolKurang.disabled =
            !produkTersedia || jumlah <= 1;

        tombolTambah.disabled = !produkTersedia;
    }

    tombolTambah.addEventListener('click', function () {

        if (produkTersedia) {
            jumlah++;
            hitungSubtotal();
        }

    });

    tombolKurang.addEventListener('click', function () {

        if (produkTersedia && jumlah > 1) {
            jumlah--;
            hitungSubtotal();
        }

    });

    hitungSubtotal();
</script>

@endpush
