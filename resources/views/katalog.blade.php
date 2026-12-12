@extends('layouts.pelanggan')

@section('judul', 'Katalog')

@section('isi')

<style>
    .search-katalog {
        border: 1px solid #f1dce4;
        border-radius: 30px;
        padding: 12px 20px;
        background: white;
    }

    .search-katalog:focus {
        border-color: #b03a5b;
        box-shadow: none;
    }

    .filter-kategori {
        background: #f8dfe9;
        color: #4b303b;
        border: none;
        border-radius: 25px;
        padding: 8px 22px;
        font-size: 14px;
        font-weight: 600;
    }

    .filter-kategori.active {
        background: #b03a5b;
        color: white;
    }

    .card-produk {
        background: #fff5f7;;
        border: none;
        border-radius: 15px;
        padding: 10px;
        height: 100%;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        transition: 0.2s;
    }

    .card-produk:hover {
        transform: translateY(-4px);
    }

    .foto-produk {
        width: 100%;
        height: 230px;
        object-fit: cover;
        border-radius: 10px;
    }

    .placeholder-foto {
        height: 230px;
        background: #f8dfe9;
        border-radius: 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #b88a9c;
    }

    .placeholder-foto i {
        font-size: 55px;
    }

    .nama-produk {
        font-size: 17px;
        font-weight: 600;
        margin-top: 12px;
        margin-bottom: 5px;
    }

    .harga-produk {
        color: #b03a5b;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .btn-keranjang {
        background: #f8dfe9;
        color: #4b303b;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        padding: 9px;
        width: 100%;
    }

    .btn-keranjang:hover {
        background: #b03a5b;
        color: white;
    }

    @media (max-width: 576px) {
        .foto-produk,
        .placeholder-foto {
            height: 150px;
        }

        .nama-produk {
            font-size: 14px;
        }

        .btn-keranjang {
            font-size: 12px;
        }
    }
</style>

<div id="katalog">

    <!-- PENCARIAN -->
    <div class="mb-4">
        <input type="text"
               id="cariProduk"
               class="form-control search-katalog"
               placeholder="Cari buket...">
    </div>

    <!-- FILTER KATEGORI -->
    <div class="d-flex flex-wrap gap-2 mb-4">

        <button class="filter-kategori active">
            Semua
        </button>

        <button class="filter-kategori">
            Buket
        </button>

        <button class="filter-kategori">
            Bloom Box
        </button>

        <button class="filter-kategori">
            Bunga Hias Mobil
        </button>

        <button class="filter-kategori">
            Vas Bunga
        </button>

    </div>

    <!-- DAFTAR PRODUK -->
    <div class="row g-3" id="daftarProduk">

        @forelse($produk as $item)

            <div class="col-6 col-md-4 produk-item"
                 data-nama="{{ strtolower($item->NamaProduk) }}">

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
                    <div class="nama-produk">
                        {{ $item->NamaProduk }}
                    </div>

                    <div class="harga-produk">
                        Rp {{ number_format($item->Harga, 0, ',', '.') }}
                    </div>

                    <!-- TOMBOL KERANJANG -->
                    <div class="mt-auto">

                        @if($item->StatusKetersediaan == 'Tersedia')

                            @if(session()->has('id_pelanggan'))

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

                                        <i class="bi bi-cart-fill"></i>
                                        Tambah Keranjang

                                    </button>

                                </form>

                            @else

                                <a href="{{ url('/login-pelanggan') }}"
                                   class="btn btn-keranjang">

                                    <i class="bi bi-cart-fill"></i>
                                    Tambah Keranjang

                                </a>

                            @endif

                        @else

                            <button class="btn btn-secondary w-100"
                                    disabled>

                                Produk Habis

                            </button>

                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12 text-center py-5">
                Belum ada produk.
            </div>

        @endforelse

    </div>

    <div id="produkKosong"
         class="text-center py-5 d-none">

        <i class="bi bi-search fs-1"></i>
        <p class="mt-2">Produk tidak ditemukan.</p>

    </div>

</div>

<!-- FITUR PENCARIAN -->
<script>
    document.getElementById('cariProduk')
        .addEventListener('input', function () {

            const keyword = this.value.toLowerCase().trim();
            const produk = document.querySelectorAll('.produk-item');

            let jumlahTampil = 0;

            produk.forEach(function (item) {

                const nama = item.dataset.nama;

                if (nama.includes(keyword)) {
                    item.classList.remove('d-none');
                    jumlahTampil++;
                } else {
                    item.classList.add('d-none');
                }

            });

            document.getElementById('produkKosong')
                .classList.toggle('d-none', jumlahTampil > 0);

        });
</script>

@endsection