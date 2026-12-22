
@extends('layouts.pelanggan')

@section('judul', 'Beranda')

@push('styles')

<style>
    .container-beranda {
        max-width: 1100px;
        margin: 0 auto;
        padding-left: 20px;
        padding-right: 20px;
    }

    /* BANNER BERANDA */

    .banner-beranda {
        background: #f8dfe9;
        border-radius: 0 0 50% 50% / 0 0 15% 15%;
        padding: 35px 0 75px;
        position: relative;
    }

    .banner-beranda h1 {
        font-size: clamp(28px, 3.5vw, 43px);
        font-weight: 700;
        line-height: 1.3;
        color: #38252d;
        margin-bottom: 20px;
    }

    .banner-beranda p {
        font-size: 15px;
        line-height: 1.9;
        margin-bottom: 25px;
        color: #624b55;
    }

    .banner-foto {
        width: 100%;
        height: 350px;
        object-fit: contain;
        display: block;
    }

    .banner-placeholder {
        height: 350px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #b88a9c;
        font-size: 120px;
    }

    .btn-lihat-produk {
        display: inline-block;
        background: #b03a5b;
        color: white;
        padding: 13px 27px;
        border-radius: 30px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.2s;
    }

    .btn-lihat-produk:hover {
        background: #922e4a;
        color: white;
        transform: translateY(-2px);
    }

    .btn-custom-banner {
        display: inline-block;
        background: transparent;
        color: #b03a5b;
        border: 1.5px solid #b03a5b;
        padding: 11.5px 25px;
        border-radius: 30px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.2s;
    }

    .btn-custom-banner:hover {
        background: #b03a5b;
        color: white;
        transform: translateY(-2px);
    }

    .tombol-banner {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .eyebrow-banner {
        display: inline-block;
        background: rgba(255, 255, 255, 0.65);
        color: #b03a5b;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 1.5px;
        padding: 6px 14px;
        border-radius: 30px;
        margin-bottom: 16px;
    }

    /* CARD KATEGORI MENGAMBANG */

    .section-kategori {
        position: relative;
        margin-top: -65px;
        z-index: 2;
        margin-bottom: 65px;
    }

    .card-kategori {
        background: #ffffff;
        border-radius: 18px;
        padding: 24px 8px;
        min-height: 125px;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        box-shadow: 0 8px 25px rgba(75,48,59,0.09);
        transition: 0.25s;
    }

    .card-kategori:hover {
        transform: translateY(-6px);
        background: #fff5f7;
        box-shadow: 0 12px 28px rgba(75,48,59,0.15);
    }

    .ikon-kategori {
        font-size: 34px;
        color: #b03a5b;
        margin-bottom: 8px;
    }

    .nama-kategori {
        font-size: 13px;
        font-weight: 600;
        color: #4b303b;
    }

    .link-kategori {
        display: block;
        height: 100%;
        text-decoration: none;
    }

    /* TENTANG KAMI */

    .section-tentang {
        margin-bottom: 65px;
    }

    .foto-tentang {
        width: 100%;
        max-width: 340px;
        height: 350px;
        object-fit: contain;
        display: block;
        margin: 0 auto;
    }

    .placeholder-tentang {
        width: 100%;
        max-width: 340px;
        aspect-ratio: 1 / 1;
        background: #f8dfe9;
        color: #b88a9c;
        font-size: 90px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }

    .judul-kecil {
        font-size: 12px;
        font-weight: 600;
        color: #b03a5b;
        letter-spacing: 2px;
        margin-bottom: 8px;
    }

    .section-tentang h2 {
        font-size: 30px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .section-tentang p {
        font-size: 14px;
        line-height: 1.9;
        color: #6d5962;
    }

    /* CARA PESAN */

    .section-cara-pesan {
        background: #fff7fa;
        padding: 60px 0 65px;
        margin-bottom: 65px;
    }

    .kepala-section {
        text-align: center;
        max-width: 560px;
        margin: 0 auto 42px;
    }

    .kepala-section h2 {
        font-size: 30px;
        font-weight: 700;
        color: #38252d;
        margin-bottom: 10px;
    }

    .kepala-section p {
        font-size: 14px;
        line-height: 1.8;
        color: #8a7780;
        margin: 0;
    }

    .langkah-pesan {
        position: relative;
        padding-top: 32px;
        row-gap: 48px;
    }

    .langkah-pesan::before {
        content: "";
        position: absolute;
        top: 32px;
        left: 12.5%;
        right: 12.5%;
        border-top: 2px dashed #f0c9d9;
        z-index: 0;
    }

    .kartu-langkah {
        position: relative;
        z-index: 1;
        background: #ffffff;
        border: 1px solid #f3d6e1;
        border-radius: 18px;
        padding: 0 18px 24px;
        height: 100%;
        text-align: center;
        transition: 0.25s;
    }

    .kartu-langkah:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 26px rgba(75, 48, 59, 0.10);
    }

    .ikon-langkah {
        width: 64px;
        height: 64px;
        margin: -32px auto 0;
        border-radius: 50%;
        background: #f8dfe9;
        border: 5px solid #fff7fa;
        color: #b03a5b;
        font-size: 26px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .nomor-langkah {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: #b03a5b;
        margin: 14px 0 6px;
    }

    .kartu-langkah h3 {
        font-size: 15px;
        font-weight: 600;
        color: #38252d;
        margin-bottom: 8px;
    }

    .kartu-langkah p {
        font-size: 12.5px;
        line-height: 1.7;
        color: #8a7780;
        margin: 0;
    }

    .aksi-cara-pesan {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
        margin-top: 38px;
    }

    /* BEST SELLER */

    .section-best-seller {
        margin-bottom: 65px;
    }

    .judul-section {
        font-size: 25px;
        font-weight: 600;
        margin-bottom: 0;
        color: #38252d;
    }

    .lihat-semua {
        color: #b03a5b;
        font-size: 13px;
        text-decoration: none;
        font-weight: 500;
    }

    .lihat-semua:hover {
        color: #922e4a;
    }

    /* CARD PRODUK SAMA SEPERTI KATALOG */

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

    /* RESPONSIVE HP */

    @media (max-width: 767px) {

        .banner-beranda {
            padding: 15px 0 55px;
            border-radius: 0 0 50% 50% / 0 0 6% 6%;
            text-align: center;
        }

        .banner-foto,
        .banner-placeholder {
            height: 230px;
        }

        .banner-beranda h1 {
            font-size: 28px;
        }

        .banner-beranda p {
            font-size: 13px;
        }

        .section-kategori {
            margin-top: -45px;
            margin-bottom: 45px;
        }

        .card-kategori {
            padding: 15px 5px;
            min-height: 105px;
            border-radius: 15px;
        }

        .ikon-kategori {
            font-size: 28px;
        }

        .nama-kategori {
            font-size: 11px;
        }

        .section-tentang {
            text-align: center;
            margin-bottom: 45px;
        }

        .foto-tentang,
        .placeholder-tentang {
            max-width: 240px;
        }

        .section-tentang h2 {
            font-size: 25px;
        }

        .tombol-banner {
            justify-content: center;
        }

        .section-cara-pesan {
            padding: 45px 0 50px;
            margin-bottom: 45px;
        }

        .kepala-section h2 {
            font-size: 25px;
        }

        .langkah-pesan::before {
            display: none;
        }

        .judul-section {
            font-size: 22px;
        }
    }

    @media (max-width: 576px) {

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
    }
</style>

@endpush

@section('isi')

<!-- BANNER SELAMAT DATANG -->

<section class="banner-beranda">

    <div class="container-beranda">

        <div class="row align-items-center g-4">

            <!-- FOTO BANNER -->

            <div class="col-md-6">

                @if(file_exists(public_path('images/banner.png')))

                    <img src="{{ asset('images/banner.png') }}"
                         alt="Banner Sansetya Florist"
                         class="banner-foto">

                @else

                    <div class="banner-placeholder">
                        <i class="bi bi-flower1"></i>
                    </div>

                @endif

            </div>

            <!-- TULISAN BANNER -->

            <div class="col-md-6">

                <span class="eyebrow-banner">RANGKAIAN BUNGA SEGAR &amp; ARTIFICIAL</span>

                <h1>
                    Selamat Datang di
                    Sansetya Florist
                </h1>

                <p>
                    Rangkaian bunga untuk setiap momen:
                    buket, bloom box, vas bunga, dan bunga hias mobil.
                    Temukan bunga istimewa untuk orang tersayang.
                </p>

                <div class="tombol-banner">

                    <a href="{{ route('katalog.index') }}"
                       class="btn-lihat-produk">

                        Lihat Semua Produk

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>




<!-- TENTANG KAMI -->

<section class="section-tentang">

    <div class="container-beranda">

        <div class="row align-items-center g-4">

            <div class="col-md-6">

                @if(file_exists(public_path('images/tentang-kami.png')))

                    <img src="{{ asset('images/tentang-kami.png') }}"
                         alt="Tentang Sansetya Florist"
                         class="foto-tentang">

                @else

                    <div class="placeholder-tentang">

                        <i class="bi bi-flower1"></i>

                    </div>

                @endif

            </div>

            <div class="col-md-6">

                <div class="judul-kecil">
                    SANSETYA FLORIST
                </div>

                <h2>About Us</h2>

                <p>
                    Sansetya Florist menyediakan rangkaian bunga
                    segar dan artificial untuk berbagai momen
                    istimewa.
                </p>

                <p>
                    Kamu bisa memilih rangkaian bunga dari katalog
                    atau memesan rangkaian sesuai keinginan untuk
                    memberikan kesan yang lebih personal kepada
                    orang tersayang.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- CARA PESAN -->

<section class="section-cara-pesan">

    <div class="container-beranda">

        <div class="kepala-section">

            <div class="judul-kecil">
                CARA PESAN
            </div>

            <h2>Pesan Bunga dalam 4 Langkah</h2>

            <p>
                Mudah dan cepat, dari memilih rangkaian sampai
                memantau status pesananmu.
            </p>

        </div>

        <div class="row gx-4 langkah-pesan">

            <div class="col-6 col-md-3">
                <div class="kartu-langkah">
                    <div class="ikon-langkah"><i class="bi bi-flower1"></i></div>
                    <span class="nomor-langkah">LANGKAH 01</span>
                    <h3>Pilih Bunga</h3>
                    <p>Telusuri katalog, atau ajukan Custom Order sesuai keinginanmu.</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="kartu-langkah">
                    <div class="ikon-langkah"><i class="bi bi-cart3"></i></div>
                    <span class="nomor-langkah">LANGKAH 02</span>
                    <h3>Masukkan Keranjang</h3>
                    <p>Tambahkan produk pilihanmu, atur jumlahnya, lalu lanjut ke checkout.</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="kartu-langkah">
                    <div class="ikon-langkah"><i class="bi bi-calendar-heart"></i></div>
                    <span class="nomor-langkah">LANGKAH 03</span>
                    <h3>Atur Penerimaan &amp; Bayar</h3>
                    <p>Pilih Self Pick Up atau Delivery, tentukan tanggal dan jam, lalu bayar.</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="kartu-langkah">
                    <div class="ikon-langkah"><i class="bi bi-box-seam"></i></div>
                    <span class="nomor-langkah">LANGKAH 04</span>
                    <h3>Pantau Pesanan</h3>
                    <p>Lihat status terbaru pesananmu kapan saja di Riwayat Pesanan.</p>
                </div>
            </div>

        </div>

        <div class="aksi-cara-pesan">

            <a href="{{ route('katalog.index') }}"
               class="btn-lihat-produk">

                Mulai Pesan

            </a>

            <a href="{{ route('custom-order.index') }}"
               class="btn-custom-banner">

                Custom Order

            </a>

        </div>

    </div>

</section>


<!-- BEST SELLER -->

<section class="section-best-seller">

    <div class="container-beranda">

        <div class="d-flex justify-content-between
                    align-items-center mb-4">

            <div>

                <div class="judul-kecil">
                    PILIHAN FAVORIT
                </div>

                <h2 class="judul-section">
                    Best Seller
                </h2>

            </div>

            <a href="{{ route('katalog.index') }}"
               class="lihat-semua">

                Lihat Semua →

            </a>

        </div>

        <div class="row g-3">

            @forelse($bestSeller as $item)

                <div class="col-6 col-md-4">

                    <div class="card-produk d-flex flex-column">

                        <!-- FOTO PRODUK -->

                        @if($item->Gambar && file_exists(public_path('images/produk/' . $item->Gambar)))

                            <img src="{{ asset('images/produk/' . $item->Gambar) }}"
                                 alt="{{ $item->NamaProduk }}"
                                 class="foto-produk">

                        @else

                            <div class="placeholder-foto">

                                <i class="bi bi-flower1"></i>

                                <small>Foto belum tersedia</small>

                            </div>

                        @endif

                        <!-- INFORMASI PRODUK -->

                        <div class="isi-card">

                            <div class="nama-produk">
                                {{ $item->NamaProduk }}
                            </div>

                            <div class="harga-produk">
                                Rp {{ number_format($item->Harga, 0, ',', '.') }}
                            </div>

                            <div class="deskripsi-produk">
                                {{ $item->Deskripsi }}
                            </div>

                            <div class="mt-auto">

                                <div class="status-produk status-tersedia">

                                    <i class="bi bi-check-circle"></i>

                                    Tersedia

                                </div>

                                <form action="{{ url('/keranjang/tambah') }}"
                                      method="POST">

                                    @csrf

                                    <input type="hidden"
                                           name="IdProduk"
                                           value="{{ $item->IdProduk }}">

                                    <input type="hidden"
                                           name="Jumlah"
                                           value="1">

                                    <button type="submit"
                                            class="btn btn-keranjang">

                                        Tambah Keranjang

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center py-4">

                    Belum ada produk tersedia.

                </div>

            @endforelse

        </div>

    </div>

</section>

@endsection
