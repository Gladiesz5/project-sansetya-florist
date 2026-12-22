@extends('layouts.pelanggan')

@section('judul', 'Keranjang Belanja')

@section('isi')

<style>
    body {
        background: #ffffff;
    }

    .kr-wrap { max-width: 1100px; margin: 0 auto; padding: 35px 20px 65px; color: #38252d; }
    .kr-label { color: #b03a5b; font-size: 11px; font-weight: 600; letter-spacing: 1.5px; margin-bottom: 8px; }
    .kr-judul { font-size: 32px; font-weight: 700; margin-bottom: 5px; color: #38252d; }
    .kr-subjudul { font-size: 14px; color: #8a7780; margin-bottom: 28px; }

    .card-item {
        background: #ffffff;
        border: 1px solid #f1dce4;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 12px;
        transition: 0.2s;
    }

    .card-item.terpilih {
        border-color: #e83e80;
    }

    .form-check-input {
        width: 18px;
        height: 18px;
        cursor: pointer;
        border-color: #e8cbd7;
        background-color: #f5e5ec;
    }

    .form-check-input:checked {
        background-color: #e83e80;
        border-color: #e83e80;
    }

    .form-check-input:focus {
        box-shadow: none;
    }

    .foto-keranjang {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 12px;
    }

    .placeholder-keranjang {
        width: 100px;
        height: 100px;
        background: #f8dfe9;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #b88a9c;
        font-size: 40px;
        flex-shrink: 0;
    }

    .nama-produk {
        font-size: 15px;
        font-weight: 700;
        color: #4b303b;
    }

    .harga-produk {
        font-size: 14px;
        font-weight: 600;
        margin-top: 8px;
    }

    .card-item.terpilih .nama-produk,
    .card-item.terpilih .harga-produk,
    .card-item.terpilih .subtotal {
        color: #b01453;
    }

    .kontrol-jumlah {
        display: inline-flex;
        align-items: center;
        background: #f8dfe9;
        border-radius: 30px;
        overflow: hidden;
    }

    .btn-jumlah {
        background: transparent;
        border: none;
        color: #4b303b;
        font-weight: 700;
        font-size: 18px;
        width: 32px;
        height: 32px;
    }

    .btn-jumlah:hover {
        background: #efbfd3;
    }

    .btn-jumlah:disabled {
        opacity: 0.4;
    }

    .angka-jumlah {
        min-width: 25px;
        text-align: center;
        font-weight: 600;
    }

    .subtotal {
        font-weight: 700;
        font-size: 15px;
        white-space: nowrap;
    }

    .btn-hapus {
        background: transparent;
        border: none;
        color: #4b303b;
        font-size: 18px;
    }

    .btn-hapus:hover {
        color: #b01453;
    }

    .ringkasan-belanja {
        background: white;
        border: 1px solid #f1dce4;
        border-radius: 14px;
        padding: 20px;
        margin-top: 25px;
    }

    .total-belanja {
        font-size: 25px;
        font-weight: 700;
        color: #b01453;
    }

    .btn-checkout {
        background: #b01453;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 12px 25px;
    }
    
    .btn-checkout:disabled {
    background: #e5c5d2;
    cursor: not-allowed;
    opacity: 0.7;
}

.btn-checkout:not(:disabled):hover {
    background: #900d43;
}

    @media (max-width: 576px) {
        .card-item {
            padding: 12px;
        }

        .foto-keranjang,
        .placeholder-keranjang {
            width: 65px;
            height: 65px;
        }

        .nama-produk,
        .harga-produk,
        .subtotal {
            font-size: 12px;
        }
    }
</style>

<div class="kr-wrap">

<!-- JUDUL (sama seperti halaman Custom Order / Katalog) -->
<div class="baris-kembali">
    @include('partials.tombol_kembali', ['url' => route('katalog.index'), 'teks' => 'Kembali'])
    <div class="kr-label">BELANJA</div>
</div>
<h1 class="kr-judul">Keranjang Belanja</h1>
<p class="kr-subjudul">Atur kembali pilihan bunga spesialmu sebelum melanjutkan pesanan.</p>

@if($detail->isEmpty())

    <div class="card-item text-center py-5">

        <i class="bi bi-cart-x"
           style="font-size: 60px; color: #b88a9c;">
        </i>

        <h5 class="mt-3">
            Keranjang kosong
        </h5>

        <p>Yuk, pilih bunga favoritmu!</p>

        <a href="{{ route('katalog.index') }}"
           class="btn btn-pink">
            Lihat Katalog
        </a>

    </div>

@else

    <!-- PILIH SEMUA -->
    <div class="d-flex justify-content-between
                align-items-center mb-3">

        <div class="d-flex align-items-center gap-2">

            <input type="checkbox"
                   class="form-check-input m-0"
                   id="pilihSemua">

            <label for="pilihSemua"
                   class="fw-bold">
                Pilih Semua
            </label>

        </div>

        <form action="{{ url('/keranjang/hapus-semua') }}"
      method="POST"
      class="m-0"
      onsubmit="return confirm('Yakin ingin menghapus semua produk dari keranjang?')">

    @csrf

    <button type="submit"
            class="btn-hapus"
            style="font-size: 14px;">

        <i class="bi bi-trash3-fill"></i>
        Hapus Semua

    </button>

</form>

    </div>

    <!-- DAFTAR PRODUK -->
    @foreach($detail as $item)

        <div class="card-item"
             data-subtotal="{{ $item->produk->Harga * $item->Jumlah }}">

            <div class="row align-items-center g-3">

                <!-- CHECKBOX -->
                <div class="col-auto">

                    <input type="checkbox"
       class="form-check-input cek-produk"
       name="produk_dipilih[]"
       form="formCheckout"
       value="{{ $item->IdDetailKeranjang }}">

                </div>

                <!-- FOTO DAN INFORMASI -->
                <div class="col">

                    <div class="d-flex align-items-center gap-3">

                        @if($item->produk->Gambar && file_exists(public_path('images/produk/' . $item->produk->Gambar)))

                            <img src="{{ asset('images/produk/' . $item->produk->Gambar) }}"
                                 class="foto-keranjang"
                                 alt="{{ $item->produk->NamaProduk }}">

                        @else

                            <div class="placeholder-keranjang">
                                <i class="bi bi-flower1"></i>
                            </div>

                        @endif

                        <div>

                            <div class="nama-produk">
                                {{ $item->produk->NamaProduk }}
                            </div>

                            <div class="harga-produk">
                                Rp {{ number_format($item->produk->Harga, 0, ',', '.') }}
                            </div>

                        </div>

                    </div>

                </div>

                <!-- JUMLAH -->
                <div class="col-12 col-md-2 text-center">

                    <form action="{{ url('/keranjang/update/' . $item->IdDetailKeranjang) }}"
                          method="POST"
                          class="form-jumlah">

                        @csrf

                        <div class="kontrol-jumlah">

                            <button type="submit"
                                    name="Jumlah"
                                    value="{{ $item->Jumlah - 1 }}"
                                    class="btn-jumlah"
                                    aria-label="Kurangi jumlah"
                                    @disabled($item->Jumlah <= 1)>
                                −
                            </button>

                            <span class="angka-jumlah">
                                {{ $item->Jumlah }}
                            </span>

                            <button type="submit"
                                    name="Jumlah"
                                    value="{{ $item->Jumlah + 1 }}"
                                    class="btn-jumlah"
                                    aria-label="Tambah jumlah">
                                +
                            </button>

                        </div>

                    </form>

                </div>

                <!-- SUBTOTAL -->
                <div class="col col-md-2 text-end">

                    <div class="subtotal">
                        Rp {{ number_format($item->produk->Harga * $item->Jumlah, 0, ',', '.') }}
                    </div>

                </div>

                <!-- HAPUS PRODUK -->
                <div class="col-auto">

                    <form action="{{ url('/keranjang/hapus/' . $item->IdDetailKeranjang) }}"
                          method="POST"
                          onsubmit="return confirm('Hapus produk ini?')">

                        @csrf

                        <button type="submit"
                                class="btn-hapus"
                                aria-label="Hapus produk">

                            <i class="bi bi-trash3-fill"></i>

                        </button>

                    </form>

                </div>

            </div>

        </div>

    @endforeach

    <!-- RINGKASAN BELANJA -->
    <div class="ringkasan-belanja
                d-flex flex-wrap
                justify-content-between
                align-items-center gap-3">

        <div>

            <small>
                Total Belanja
                (<span id="jumlahDipilih">0</span> produk)
            </small>

            <div class="total-belanja"
                 id="totalBelanja">
                Rp 0
            </div>

        </div>

        <form action="{{ url('/keranjang/checkout') }}"
      method="POST"
      id="formCheckout">

    @csrf

    <button type="submit"
            class="btn-checkout"
            id="btnCheckout"
            disabled>
        Lanjut Checkout
    </button>

</form>

    </div>

<script>
    const pilihSemua =
        document.getElementById('pilihSemua');

    const cekProduk =
        document.querySelectorAll('.cek-produk');

    const btnCheckout =
        document.getElementById('btnCheckout');

    function hitungTotal() {

        let total = 0;
        let jumlah = 0;
        let pilihan = [];

        cekProduk.forEach(function (checkbox) {

            const card =
                checkbox.closest('.card-item');

            card.classList.toggle(
                'terpilih',
                checkbox.checked
            );

            if (checkbox.checked) {

                total += Number(card.dataset.subtotal);
                jumlah++;

            } else {

                pilihan.push(checkbox.value);

            }

        });

        document.getElementById('totalBelanja')
            .textContent =
            'Rp ' + total.toLocaleString('id-ID');

        document.getElementById('jumlahDipilih')
            .textContent = jumlah;

        pilihSemua.checked =
            jumlah === cekProduk.length;

        pilihSemua.indeterminate =
            jumlah > 0 && jumlah < cekProduk.length;

        // Tombol checkout aktif jika ada produk dipilih
        btnCheckout.disabled = jumlah === 0;

        sessionStorage.setItem(
            'tidakDipilihKeranjang',
            JSON.stringify(pilihan)
        );

    }

    pilihSemua.addEventListener('change', function () {

        cekProduk.forEach(function (checkbox) {

            checkbox.checked = pilihSemua.checked;

        });

        hitungTotal();

    });

    const tidakDipilih = JSON.parse(
        sessionStorage.getItem('tidakDipilihKeranjang')
        || '[]'
    );

    cekProduk.forEach(function (checkbox) {

        checkbox.checked =
            !tidakDipilih.includes(checkbox.value);

        checkbox.addEventListener(
            'change',
            hitungTotal
        );

    });

    hitungTotal();

</script>

@endif

</div>

@endsection