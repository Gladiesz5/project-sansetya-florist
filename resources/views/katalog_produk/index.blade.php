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

#daftarProduk .card-produk { cursor: pointer; overflow: hidden; }
#daftarProduk .foto-produk { transition: transform .35s ease; }
#daftarProduk .card-produk:hover .foto-produk { transform: scale(1.05); }
#daftarProduk .deskripsi-produk { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
#popupProduk { z-index: 2000; }
.popup-isi { border: 0; border-radius: 28px; overflow: hidden; box-shadow: 0 30px 70px rgba(75, 48, 59, .35); }
#popupProduk.fade .modal-dialog { transform: scale(.9) translateY(24px); transition: transform .3s cubic-bezier(.2, .9, .3, 1.2); }
#popupProduk.show .modal-dialog { transform: none; }
.popup-tutup { position: absolute; top: 16px; right: 16px; z-index: 2; width: 38px; height: 38px; border: 0; border-radius: 50%; background: #fff; color: #8a3552; box-shadow: 0 4px 12px rgba(0, 0, 0, .15); }
.popup-bingkai { background: linear-gradient(160deg, #fbe4ec, #fdf3f7); padding: 16px; }
.popup-foto { width: 100%; height: 100%; min-height: 300px; max-height: 500px; object-fit: cover; border-radius: 18px; }
.popup-info { padding: 32px 28px 26px; display: flex; flex-direction: column; align-items: flex-start; }
.popup-toko { font-size: 12px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: #b03a5b; margin-bottom: 8px; }
.popup-nama { font-weight: 700; color: #3f2832; margin-bottom: 6px; padding-right: 24px; }
.popup-harga { font-size: 28px; font-weight: 800; color: #b03a5b; margin-bottom: 8px; }
#popupStatus { border-radius: 20px; padding: 4px 12px; margin: 0; background: #f4f4f6; }
#popupStatus.status-tersedia { background: #e6f6ec; }
#popupStatus.status-habis { background: #fdeaea; }
.popup-label { width: 100%; margin-top: 18px; padding-top: 16px; border-top: 1px dashed #ecc8d5; font-weight: 600; color: #4b303b; }
.popup-deskripsi { color: #6f5a63; line-height: 1.7; white-space: pre-line; margin: 6px 0 14px; }
.popup-catatan { list-style: none; width: 100%; background: #fdf3f7; border-radius: 14px; padding: 12px 14px; margin-bottom: 18px; font-size: 13px; color: #6f5a63; }
.popup-catatan li + li { margin-top: 6px; }
.popup-catatan i { color: #b03a5b; margin-right: 8px; }
.popup-tombol { width: 100%; margin-top: auto; border: 0; border-radius: 30px; padding: 13px; background: #b03a5b; color: #fff; font-weight: 600; transition: .2s; }
.popup-tombol:hover { background: #922e4a; transform: translateY(-2px); }
.popup-tombol:disabled { background: #c9bfc3; transform: none; }
</style>

<div id="katalog">

    <!-- JUDUL KATALOG -->

    <div class="baris-kembali">
        @include('partials.tombol_kembali', ['url' => url('/'), 'teks' => 'Kembali'])
        <div class="label-katalog">KOLEKSI BUNGA</div>
    </div>

    <h1 class="judul-katalog">Katalog</h1>

    <p class="subjudul-katalog">
        Temukan bunga yang tepat untuk setiap momen, dari fresh flower, artificial, buket uang,
        bloom box, sampai vas bunga. 🌷
    </p>

    @if ($produk->isEmpty())
<div id="produkBelumAda" hidden>

        <div class="alert alert-info text-center">
            Produk belum tersedia
        </div>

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

        <div class="filter-katalog">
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
                     data-nama="{{ strtolower($item->nama_produk) }}">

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
<div>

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

                                </div>
@else
<div>

                                    <div class="status-produk status-habis">
                                        <i class="bi bi-x-circle"></i>
                                        Tidak tersedia
                                    </div>

                                                                        <button type="button"
                                            class="btn btn-keranjang"
                                            disabled>
                                        Produk Habis
                                    </button>

                                                               </div>
@endif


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

<!-- POP-UP PRODUK -->
<div class="modal fade" id="popupProduk" tabindex="-1" aria-label="Info produk" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content popup-isi">
            <button type="button" class="popup-tutup" data-bs-dismiss="modal" aria-label="Tutup">
                <i class="bi bi-x-lg"></i>
            </button>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-6 popup-bingkai">
                        <img id="popupFoto" src="" alt="" class="popup-foto">
                    </div>
                    <div class="col-md-6 popup-info">
                        <div class="popup-toko"><i class="bi bi-flower1"></i> Sansetya Florist</div>
                        <h3 class="popup-nama"></h3>
                        <div class="popup-harga"></div>
                        <div id="popupStatus"></div>
                        <div class="popup-label">Deskripsi produk</div>
                        <p class="popup-deskripsi"></p>
                        <ul class="popup-catatan">
                            <li><i class="bi bi-flower2"></i> Dirangkai segar oleh florist kami</li>
                            <li><i class="bi bi-shop"></i> Ambil di toko atau antar ke alamat tujuan</li>
                            <li><i class="bi bi-palette"></i> Mau desain sendiri? Pesan lewat Custom Order</li>
                        </ul>
                        <button type="button" id="popupTambah" class="popup-tombol">
                            <i class="bi bi-cart-plus"></i> Tambah Keranjang
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const kolomCari = document.getElementById('cariProduk');
    const daftarProduk = document.querySelectorAll('.produk-item');

    function route_katalog_produk() {
        window.location.href = @json(route('katalog.index'));
    }

    function tampil_produk_kosong() {
        const kosong = document.getElementById('produkBelumAda');
        if (kosong) kosong.hidden = false;
    }

    function filterProduk() {
        const kata = kolomCari.value.toLowerCase().trim();
        let tampil = 0;

        daftarProduk.forEach(function (item) {
            const cocok = item.dataset.nama.includes(kata);
            item.classList.toggle('d-none', !cocok);
            if (cocok) tampil++;
        });

        document.getElementById('jumlahProduk').textContent = tampil;
        document.getElementById('produkKosong').classList.toggle('d-none', tampil > 0);
    }

    tampil_produk_kosong();

    // Pop-up info produk: isinya sama dengan data di kartu katalog
    const popup = document.getElementById('popupProduk');
    let kartuAktif = null;

    daftarProduk.forEach(function (item) {
        item.querySelector('.card-produk').addEventListener('click', function (e) {
            if (e.target.closest('form, button')) return;
            kartuAktif = item;

            const foto = item.querySelector('.foto-produk');
            const fotoPopup = document.getElementById('popupFoto');
            fotoPopup.hidden = !foto;
            if (foto) { fotoPopup.src = foto.src; fotoPopup.alt = foto.alt; }

            ['nama', 'harga', 'deskripsi'].forEach(function (bagian) {
                popup.querySelector('.popup-' + bagian).textContent =
                    item.querySelector('.' + bagian + '-produk').textContent.trim();
            });

            const status = item.querySelector('.status-produk');
            const statusPopup = document.getElementById('popupStatus');
            statusPopup.className = status.className;
            statusPopup.innerHTML = status.innerHTML;
            document.getElementById('popupTambah').disabled = !item.querySelector('.form-tambah-keranjang');

            bootstrap.Modal.getOrCreateInstance(popup).show();
        });
    });

    document.getElementById('popupTambah').addEventListener('click', function () {
        const tombol = kartuAktif.querySelector('.form-tambah-keranjang button');
        popup.addEventListener('hidden.bs.modal', function () { tombol.click(); }, { once: true });
        bootstrap.Modal.getInstance(popup).hide();
    });
    if (kolomCari) kolomCari.addEventListener('input', filterProduk);
</script>

@endsection