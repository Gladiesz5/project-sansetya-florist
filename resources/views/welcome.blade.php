@extends('layouts.pelanggan')

@section('judul', 'Beranda')

@push('styles')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap');

    .container-beranda {
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* =========================
       CAROUSEL BANNER
    ========================= */

    .sf-carousel {
        position: relative;
        background: #f8dfe9;
        overflow: hidden;
        margin-bottom: 65px;
        border-radius: 0 0 50% 50% / 0 0 8% 8%;
    }

    .sf-slide {
        display: none;
        max-width: 1100px;
        min-height: 450px;
        margin: auto;
        padding: 40px 65px 75px;
        grid-template-columns: 1fr 1fr;
        align-items: center;
        gap: 45px;
    }

    .sf-slide.active {
        display: grid;
        animation: slideMasuk 0.8s ease;
    }

    @keyframes slideMasuk {
        from {
            opacity: 0;
            transform: translateX(25px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .sf-banner-content > span {
        display: inline-block;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 3px;
        color: #a64665;
        margin-bottom: 20px;
    }

    .sf-banner-content h1 {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(35px, 4.5vw, 62px);
        font-weight: 600;
        line-height: 1.18;
        color: #38252d;
        margin-bottom: 23px;
        letter-spacing: -1px;
    }

    .sf-banner-content h1 em {
        color: #b03a5b;
        font-weight: 500;
    }

    .sf-banner-content p {
        max-width: 410px;
        font-size: 14px;
        line-height: 1.9;
        color: #755762;
        margin-bottom: 28px;
    }

    .sf-banner-button {
        display: inline-flex;
        align-items: center;
        gap: 18px;
        background: #b03a5b;
        color: #ffffff;
        border-radius: 30px;
        padding: 13px 25px;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        transition: 0.25s;
    }

    .sf-banner-button:hover {
        background: #922e4a;
        color: #ffffff;
        transform: translateY(-3px);
    }

    .sf-slide img {
        width: 100%;
        height: 370px;
        object-fit: contain;
        display: block;
    }

    .sf-placeholder {
        height: 370px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #c28b9e;
        font-size: 110px;
    }

    /* TOMBOL PANAH */

    .sf-arrow {
        position: absolute;
        top: 47%;
        transform: translateY(-50%);
        width: 38px;
        height: 38px;
        border: 1px solid rgba(176, 58, 91, 0.2);
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.65);
        color: #b03a5b;
        font-size: 15px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.25s;
        z-index: 5;
    }

    .sf-arrow:hover {
        background: #b03a5b;
        color: #ffffff;
    }

    .sf-prev {
        left: 4%;
    }

    .sf-next {
        right: 4%;
    }

    /* INDIKATOR SLIDE */

    .sf-dots {
        position: absolute;
        bottom: 28px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        align-items: center;
        gap: 9px;
        z-index: 5;
    }

    .sf-dot {
        width: 8px;
        height: 8px;
        padding: 0;
        border: none;
        border-radius: 20px;
        background: #d0a1b2;
        cursor: pointer;
        transition: 0.3s;
    }

    .sf-dot.active {
        width: 25px;
        background: #b03a5b;
    }


    /* =========================
       TENTANG KAMI
    ========================= */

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

    /* =========================
       CARA PESAN
    ========================= */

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

    /* =========================
       BEST SELLER
    ========================= */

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

    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 992px) {

        .sf-slide {
            padding: 35px 70px 75px;
            gap: 25px;
            min-height: 400px;
        }

        .sf-slide img,
        .sf-placeholder {
            height: 300px;
        }
    }

    @media (max-width: 767px) {

        .sf-carousel {
            margin-bottom: 45px;
            border-radius: 0 0 50% 50% / 0 0 3% 3%;
        }

        .sf-slide {
            grid-template-columns: 1fr;
            text-align: center;
            padding: 30px 50px 70px;
            gap: 20px;
            min-height: 590px;
        }

        .sf-banner-content h1 {
            font-size: 37px;
        }

        .sf-banner-content > span {
            font-size: 10px;
            letter-spacing: 2px;
            margin-bottom: 14px;
        }

        .sf-banner-content p {
            font-size: 13px;
            margin: 0 auto 20px;
        }

        .sf-slide img,
        .sf-placeholder {
            height: 250px;
        }

        .sf-arrow {
            width: 30px;
            height: 30px;
            font-size: 12px;
        }

        .sf-prev {
            left: 10px;
        }

        .sf-next {
            right: 10px;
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

    @media (prefers-reduced-motion: reduce) {

        .sf-slide.active {
            animation: none;
        }

        .sf-dot {
            transition: none;
        }
    }
</style>

@endpush

@section('isi')

{{-- =========================
     CAROUSEL BANNER
========================= --}}

@php
    $bannerSlides = [
        [
            'label' => 'OUR COLLECTION',
            'judul' => 'A Little Bloom,',
            'judul_miring' => 'A Lot of Joy.',
            'deskripsi' => 'Temukan keindahan sederhana dalam setiap rangkaian bunga.',
            'gambar' => 'images/banner-1.png',
            'cadangan' => 'images/banner.png',
        ],
        [
            'label' => 'SPECIAL MOMENTS',
            'judul' => 'Give Love,',
            'judul_miring' => 'Gift Flowers.',
            'deskripsi' => 'Satu rangkaian bunga, sejuta cara untuk menunjukkan rasa sayang.',
            'gambar' => 'images/banner-2.png',
            'cadangan' => 'images/tentang-kami.png',
        ],
        [
            'label' => 'MADE WITH LOVE',
            'judul' => 'Let Your Feelings',
            'judul_miring' => 'Blossom.',
            'deskripsi' => 'Ungkapkan hal yang sulit diucapkan melalui keindahan bunga.',
            'gambar' => 'images/banner-3.png',
            'cadangan' => 'images/banner.png',
        ],
    ];
@endphp

<section class="sf-carousel" id="sfCarousel"
         aria-label="Banner Sansetya Florist">

    @foreach ($bannerSlides as $slide)

        @php
            $fotoBanner = file_exists(public_path($slide['gambar']))
                ? $slide['gambar']
                : $slide['cadangan'];
        @endphp

        <div class="sf-slide {{ $loop->first ? 'active' : '' }}">

            <div class="sf-banner-content">

                <span>{{ $slide['label'] }}</span>

                <h1>
                    {{ $slide['judul'] }}<br>
                    <em>{{ $slide['judul_miring'] }}</em>
                </h1>

                <p>{{ $slide['deskripsi'] }}</p>

                <a href="{{ route('katalog.index') }}"
                   class="sf-banner-button">

                    Jelajahi Produk
                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

            @if (file_exists(public_path($fotoBanner)))

                <img src="{{ asset($fotoBanner) }}"
                     alt="Rangkaian bunga Sansetya Florist">

            @else

                <div class="sf-placeholder">
                    <i class="bi bi-flower1"></i>
                </div>

            @endif

        </div>

    @endforeach

    {{-- TOMBOL SEBELUMNYA --}}

    <button class="sf-arrow sf-prev"
            type="button"
            aria-label="Banner sebelumnya">

        <i class="bi bi-chevron-left"></i>

    </button>

    {{-- TOMBOL BERIKUTNYA --}}

    <button class="sf-arrow sf-next"
            type="button"
            aria-label="Banner berikutnya">

        <i class="bi bi-chevron-right"></i>

    </button>

    {{-- INDIKATOR SLIDE --}}

    <div class="sf-dots">

        @foreach ($bannerSlides as $slide)

            <button class="sf-dot {{ $loop->first ? 'active' : '' }}"
                    type="button"
                    aria-label="Slide {{ $loop->iteration }}"
                    aria-pressed="{{ $loop->first ? 'true' : 'false' }}">

            </button>

        @endforeach


    </div>

</section>

{{-- =========================
     TENTANG KAMI
========================= --}}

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

{{-- =========================
     CARA PESAN
========================= --}}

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

                    <div class="ikon-langkah">
                        <i class="bi bi-flower1"></i>
                    </div>

                    <span class="nomor-langkah">
                        LANGKAH 01
                    </span>

                    <h3>Pilih Bunga</h3>

                    <p>
                        Telusuri katalog, atau ajukan Custom Order
                        sesuai keinginanmu.
                    </p>

                </div>

            </div>

            <div class="col-6 col-md-3">

                <div class="kartu-langkah">

                    <div class="ikon-langkah">
                        <i class="bi bi-cart3"></i>
                    </div>

                    <span class="nomor-langkah">
                        LANGKAH 02
                    </span>

                    <h3>Masukkan Keranjang</h3>

                    <p>
                        Tambahkan produk pilihanmu, atur jumlahnya,
                        lalu lanjut ke checkout.
                    </p>

                </div>

            </div>

            <div class="col-6 col-md-3">

                <div class="kartu-langkah">

                    <div class="ikon-langkah">
                        <i class="bi bi-calendar-heart"></i>
                    </div>

                    <span class="nomor-langkah">
                        LANGKAH 03
                    </span>

                    <h3>Atur Penerimaan &amp; Bayar</h3>

                    <p>
                        Pilih Self Pick Up atau Delivery,
                        tentukan tanggal dan jam, lalu bayar.
                    </p>

                </div>

            </div>

            <div class="col-6 col-md-3">

                <div class="kartu-langkah">

                    <div class="ikon-langkah">
                        <i class="bi bi-box-seam"></i>
                    </div>

                    <span class="nomor-langkah">
                        LANGKAH 04
                    </span>

                    <h3>Pantau Pesanan</h3>

                    <p>
                        Lihat status terbaru pesananmu kapan
                        saja di Riwayat Pesanan.
                    </p>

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

{{-- =========================
     BEST SELLER
========================= --}}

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

@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const carousel = document.getElementById('sfCarousel');

        if (!carousel) return;

        const slides = carousel.querySelectorAll('.sf-slide');
        const dots = carousel.querySelectorAll('.sf-dot');
        const prev = carousel.querySelector('.sf-prev');
        const next = carousel.querySelector('.sf-next');

        if (!slides.length || slides.length !== dots.length ||
            !prev || !next) return;

        let current = 0;
        let timer;

        function showSlide(index) {

            slides[current].classList.remove('active');
            dots[current].classList.remove('active');
            dots[current].setAttribute('aria-pressed', 'false');

            current = (index + slides.length) % slides.length;

            slides[current].classList.add('active');
            dots[current].classList.add('active');
            dots[current].setAttribute('aria-pressed', 'true');

        }

        function startAutoSlide() {

            clearInterval(timer);

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            timer = setInterval(function () {

                showSlide(current + 1);

            }, 4500);

        }

        next.addEventListener('click', function () {

            showSlide(current + 1);
            startAutoSlide();

        });

        prev.addEventListener('click', function () {

            showSlide(current - 1);
            startAutoSlide();

        });

        dots.forEach(function (dot, index) {

            dot.addEventListener('click', function () {

                showSlide(index);
                startAutoSlide();

            });

        });

        startAutoSlide();

    });
</script>

@endpush