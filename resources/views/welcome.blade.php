@extends('layouts.pelanggan')

@section('judul', 'Beranda')

@section('isi')

<style>
    body {
        background: #ffffff;
        main.container {
    max-width: 1100px;
    }
}

    /* BANNER BERANDA */
    .banner-beranda {
    background: #f8dfe9;
    border-radius: 25px;
    padding: 35px;
    margin-bottom: 30px;
    position: relative;
    overflow: hidden;
}

    .banner-beranda h2 {
        font-size: 30px;
        font-weight: 600;
        line-height: 1.5;
    }

    .banner-beranda p {
        font-size: 16px;
        margin-bottom: 0;
    }

    .banner-foto {
    width: 100%;
    height: 290px;
    object-fit: contain;
    object-position: center bottom;
    display: block;
    margin-bottom: -35px;
}

    .banner-placeholder {
        height: 260px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #b88a9c;
        font-size: 120px;
    }

    /* KATEGORI */
    .judul-section {
        font-size: 22px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .lihat-semua {
        color: #4b303b;
        font-size: 14px;
        text-decoration: none;
    }

   .card-kategori {
    background: #f8dfe9;
    border-radius: 22px;
    padding: 20px 5px;
    text-align: center;
    height: 100%;
    transition: 0.2s;
}

    .card-kategori:hover {
        transform: translateY(-4px);
        background: #f2cedd;
    }

    .ikon-kategori {
        font-size: 45px;
        color: #b03a5b;
        margin-bottom: 8px;
    }

    .nama-kategori {
        font-size: 13px;
        font-weight: 600;
    }

    .link-kategori {
        text-decoration: none;
        color: #4b303b;
    }

    /* BEST SELLER */
    .card-best-seller {
        background: #fff5f7;;
        border-radius: 22px;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }

    .foto-best-seller {
        width: 100%;
        height: 260px;
        object-fit: cover;
    }

    .placeholder-best-seller {
        background: #f8dfe9;
        height: 260px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #b88a9c;
    }

    .placeholder-best-seller i {
        font-size: 65px;
    }

    .info-best-seller {
        padding: 15px;
    }

    .harga-best-seller {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .nama-best-seller {
        display: inline-block;
        background: #b03a5b;
        color: white;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 12px;
    }

    @media (max-width: 576px) {
        .banner-beranda {
            padding: 20px;
        }

        .banner-beranda h2 {
            font-size: 22px;
        }

        .banner-foto,
.banner-placeholder {
    height: 180px;
}

.banner-foto {
    margin-top: 20px;
    margin-bottom: -20px;
}

        .foto-best-seller,
        .placeholder-best-seller {
            height: 160px;
        }

        .ikon-kategori {
            font-size: 35px;
        }
    }
</style>

<!-- BANNER SELAMAT DATANG -->
<section class="banner-beranda">

    <div class="row align-items-center">

        <div class="col-md-7">

            <h2>
                Hai, Selamat Datang di <br>
                Sansetya Florist!
            </h2>

            <p>
                Temukan rangkaian bunga terbaik
                untuk setiap momen spesialmu ♡
            </p>

        </div>

        <div class="col-md-5">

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

    </div>

</section>


<!-- KATEGORI -->
<section class="mb-5">

    <div class="d-flex justify-content-between align-items-center">

        <h4 class="judul-section">Kategori</h4>

        <a href="{{ route('katalog.index') }}"
           class="lihat-semua">
            Lihat Semua →
        </a>

    </div>

    @php
        $kategori = [
            ['nama' => 'Buket', 'ikon' => 'bi-flower1'],
            ['nama' => 'Bunga Hias Mobil', 'ikon' => 'bi-car-front'],
            ['nama' => 'Bloom Box', 'ikon' => 'bi-gift'],
            ['nama' => 'Artificial', 'ikon' => 'bi-flower2'],
            ['nama' => 'Vas Bunga', 'ikon' => 'bi-flower3'],
            ['nama' => 'Custom', 'ikon' => 'bi-heart']
        ];
    @endphp

    <div class="row g-3">

        @foreach($kategori as $itemKategori)

            <div class="col-4 col-md-2">

                <a href="{{ route('katalog.index') }}"
                   class="link-kategori">

                    <div class="card-kategori">

                        <div class="ikon-kategori">
                            <i class="bi {{ $itemKategori['ikon'] }}"></i>
                        </div>

                        <div class="nama-kategori">
                            {{ $itemKategori['nama'] }}
                        </div>

                    </div>

                </a>

            </div>

        @endforeach

    </div>

</section>


<!-- BEST SELLER -->
<section class="mb-4">

    <h4 class="judul-section">
        Best Seller
    </h4>

    <div class="row g-3">

        @forelse($produk->where('StatusKetersediaan', 'Tersedia')->take(6) as $item)

            <div class="col-6 col-md-4">

                <a href="{{ route('katalog.index') }}"
                   class="text-decoration-none text-dark">

                    <div class="card-best-seller">

                        @if($item->Gambar && file_exists(public_path('images/produk/' . $item->Gambar)))

                            <img src="{{ asset('images/produk/' . $item->Gambar) }}"
                                 class="foto-best-seller"
                                 alt="{{ $item->NamaProduk }}">

                        @else

                            <div class="placeholder-best-seller">

                                <i class="bi bi-flower1"></i>

                                <small>Foto belum tersedia</small>

                            </div>

                        @endif

                        <div class="info-best-seller">

                            <div class="harga-best-seller">

                                Rp {{ number_format($item->Harga, 0, ',', '.') }}

                            </div>

                            <span class="nama-best-seller">

                                {{ $item->NamaProduk }}

                            </span>

                        </div>

                    </div>

                </a>

            </div>

        @empty

            <div class="col-12 text-center py-4">
                Belum ada produk tersedia.
            </div>

        @endforelse

    </div>

</section>

@endsection