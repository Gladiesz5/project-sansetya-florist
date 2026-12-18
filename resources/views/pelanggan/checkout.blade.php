@extends('layouts.pelanggan')

@section('judul', 'Checkout')

@section('isi')

<style>
    body {
        background: #ffffff;
    }

    .checkout-container {
        max-width: 1100px;
        margin: 0 auto;
        padding-bottom: 40px;
        color: #4b303b;
    }

    .breadcrumb-checkout {
        font-size: 13px;
        margin-bottom: 20px;
        color: #9b7b88;
    }

    .breadcrumb-checkout a {
        color: #9b7b88;
        text-decoration: none;
    }

    .breadcrumb-checkout a:hover {
        color: #b01453;
    }

    .judul-checkout {
        font-size: 28px;
        font-weight: 700;
        color: #4b303b;
        margin-bottom: 8px;
    }

    .deskripsi-checkout {
        font-size: 14px;
        margin-bottom: 28px;
    }

    .card-checkout {
        background: #ffffff;
        border: 1px solid #f1dce4;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 20px;
    }

    .judul-card {
        font-size: 17px;
        font-weight: 600;
        margin-bottom: 20px;
        color: #4b303b;
    }

    .pilihan-metode {
        display: flex;
        align-items: center;
        gap: 12px;
        border: 1px solid #f1dce4;
        border-radius: 12px;
        padding: 16px;
        cursor: pointer;
        transition: 0.2s;
        height: 100%;
    }

    .pilihan-metode.aktif {
        border-color: #b01453;
        background: #fff2f7;
    }

    .pilihan-metode i {
        font-size: 25px;
        color: #b01453;
    }

    .pilihan-metode input {
        accent-color: #b01453;
        cursor: pointer;
    }

    .nama-metode {
        font-size: 14px;
        font-weight: 600;
    }

    .deskripsi-metode {
        font-size: 11px;
        color: #9b7b88;
        margin-top: 4px;
    }

    .label-checkout {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .input-checkout {
        border: 1px solid #ead4dd;
        border-radius: 8px;
        padding: 11px 13px;
        font-size: 13px;
        color: #4b303b;
    }

    .input-checkout:focus {
        border-color: #e83e80;
        box-shadow: 0 0 0 3px #f8dfe9;
    }

    .input-checkout::placeholder {
        color: #b8a4ad;
    }

    .info-pickup,
    .info-delivery {
        background: #fff2f7;
        border-radius: 10px;
        padding: 15px;
        font-size: 13px;
        line-height: 1.7;
    }

    .info-delivery i {
        color: #b01453;
    }

    .foto-pesanan {
        width: 65px;
        height: 65px;
        object-fit: cover;
        border-radius: 9px;
        flex-shrink: 0;
    }

    .placeholder-pesanan {
        width: 65px;
        height: 65px;
        background: #f8dfe9;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        color: #b88a9c;
        flex-shrink: 0;
    }

    .item-pesanan {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 15px;
        margin-bottom: 15px;
        border-bottom: 1px solid #f1dce4;
    }

    .nama-pesanan {
        font-size: 13px;
        font-weight: 600;
    }

    .jumlah-pesanan {
        font-size: 12px;
        color: #9b7b88;
        margin-top: 5px;
    }

    .harga-pesanan {
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .baris-ringkasan {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        font-size: 13px;
        margin-bottom: 14px;
    }

    .total-checkout {
        font-size: 23px;
        font-weight: 700;
        color: #b01453;
    }

    .btn-buat-pesanan {
        width: 100%;
        background: #b01453;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 13px;
        font-size: 14px;
        font-weight: 600;
    }

    .btn-buat-pesanan:hover {
        background: #900d43;
        color: white;
    }

    .btn-buat-pesanan:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .link-keranjang {
        display: block;
        text-align: center;
        margin-top: 16px;
        color: #b01453;
        font-size: 13px;
        text-decoration: none;
    }

    .link-keranjang:hover {
        text-decoration: underline;
    }

    .catatan-checkout {
        font-size: 11px;
        color: #9b7b88;
        margin-top: 12px;
        text-align: center;
    }

    .ringkasan-sticky {
        position: sticky;
        top: 25px;
    }

    .pesan-validasi {
        font-size: 12px;
        color: #dc3545;
        margin-top: 5px;
    }

    @media (max-width: 576px) {
        .card-checkout {
            padding: 16px;
        }

        .judul-checkout {
            font-size: 24px;
        }

        .total-checkout {
            font-size: 20px;
        }
    }
</style>

<div class="checkout-container">

    <!-- BREADCRUMB -->
    <div class="breadcrumb-checkout">

        <a href="{{ url('/') }}">Beranda</a>

        <i class="bi bi-chevron-right mx-1"></i>

        <a href="{{ url('/keranjang') }}">Keranjang</a>

        <i class="bi bi-chevron-right mx-1"></i>

        <span>Checkout</span>

    </div>

    <!-- JUDUL -->
    <h3 class="judul-checkout">
        Checkout
    </h3>

    <p class="deskripsi-checkout">
        Lengkapi informasi untuk melanjutkan
        pesanan bunga spesialmu.
    </p>

    <!-- PESAN KESALAHAN -->
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            Mohon periksa kembali data pesanan Anda.

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="formCheckout"
          action="{{ url('/checkout') }}"
          method="POST">

        @csrf

        <div class="row g-4">

            <!-- BAGIAN KIRI -->
            <div class="col-lg-7">

                <!-- METODE PENERIMAAN -->
                <div class="card-checkout">

                    <h5 class="judul-card">
                        Metode Penerimaan
                    </h5>

                    <div class="row g-3">

                        <!-- DELIVERY -->
                        <div class="col-md-6">

                            <label class="pilihan-metode"
                                   id="pilihanDelivery">

                                <input type="radio"
                                       name="metode_penerimaan"
                                       value="Delivery"
                                       id="delivery"
                                       @checked(old('metode_penerimaan', 'Delivery') === 'Delivery')
                                       required>

                                <i class="bi bi-truck"></i>

                                <div>
                                    <div class="nama-metode">
                                        Delivery
                                    </div>

                                    <div class="deskripsi-metode">
                                        Diantar ke alamat penerima
                                    </div>
                                </div>

                            </label>

                        </div>

                        <!-- SELF PICK UP -->
                        <div class="col-md-6">

                            <label class="pilihan-metode"
                                   id="pilihanPickup">

                                <input type="radio"
                                       name="metode_penerimaan"
                                       value="Self Pick Up"
                                       id="pickup"
                                       @checked(old('metode_penerimaan') === 'Self Pick Up')
                                       required>

                                <i class="bi bi-shop"></i>

                                <div>
                                    <div class="nama-metode">
                                        Self Pick Up
                                    </div>

                                    <div class="deskripsi-metode">
                                        Ambil langsung di toko
                                    </div>
                                </div>

                            </label>

                        </div>

                    </div>

                    @error('metode_penerimaan')
                        <div class="pesan-validasi">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <!-- INFORMASI PENERIMA -->
                <div class="card-checkout">

                    <h5 class="judul-card"
                        id="judulPenerima">

                        Informasi Penerima

                    </h5>

                    <!-- NAMA -->
                    <div class="mb-3">

                        <label for="nama_penerima"
                               class="label-checkout">

                            <span id="labelNama">
                                Nama Penerima
                            </span>

                            <span class="text-danger">*</span>

                        </label>

                        <input type="text"
                               class="form-control input-checkout
                               @error('nama_penerima') is-invalid @enderror"
                               name="nama_penerima"
                               id="nama_penerima"
                               maxlength="50"
                               pattern="[\p{L} ]+"
                               value="{{ old('nama_penerima', $pelanggan->Nama) }}"
                               placeholder="Masukkan nama penerima"
                               title="Nama hanya boleh berisi huruf dan spasi"
                               required>

                        @error('nama_penerima')
                            <div class="pesan-validasi">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- NOMOR TELEPON -->
                    <div class="mb-3">

                        <label for="no_telepon_penerima"
                               class="label-checkout">

                            Nomor Telepon

                            <span class="text-danger">*</span>

                        </label>

                        <input type="tel"
                               class="form-control input-checkout
                               @error('no_telepon_penerima') is-invalid @enderror"
                               name="no_telepon_penerima"
                               id="no_telepon_penerima"
                               minlength="10"
                               maxlength="13"
                               pattern="(08|62)[0-9]{8,11}"
                               inputmode="numeric"
                               value="{{ old('no_telepon_penerima', $pelanggan->NoWhatsapp) }}"
                               placeholder="Contoh: 081234567890"
                               title="Nomor telepon diawali 08 atau 62 dan terdiri dari 10 sampai 13 digit"
                               required>

                        @error('no_telepon_penerima')
                            <div class="pesan-validasi">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- ALAMAT DELIVERY -->
                    <div id="bagianAlamat">

                        <div class="mb-3">

                            <label for="alamat_pengiriman"
                                   class="label-checkout">

                                Alamat Lengkap Pengiriman

                                <span class="text-danger">*</span>

                            </label>

                            <textarea
                                class="form-control input-checkout
                                @error('alamat_pengiriman') is-invalid @enderror"
                                name="alamat_pengiriman"
                                id="alamat_pengiriman"
                                rows="4"
                                maxlength="255"
                                placeholder="Nama jalan, nomor rumah, kecamatan, dan patokan alamat"
                                required>{{ old('alamat_pengiriman') }}</textarea>

                            <small class="text-muted"
                                   style="font-size: 11px;">

                                Maksimal 255 karakter.

                            </small>

                            @error('alamat_pengiriman')
                                <div class="pesan-validasi">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <!-- INFORMASI ONGKOS KIRIM -->
                        <div class="info-delivery">

                            <i class="bi bi-whatsapp me-1"></i>

                            <strong>Informasi Pengiriman</strong>

                            <div class="mt-1">
                                Ongkos kirim akan dibahas
                                bersama admin melalui WhatsApp
                                dan dibayarkan di luar website.
                            </div>

                        </div>

                    </div>

                    <!-- INFORMASI SELF PICK UP -->
                    <div class="info-pickup d-none"
                         id="bagianPickup">

                        <i class="bi bi-shop me-1"></i>

                        Pesanan dapat diambil langsung
                        di toko Sansetya Florist sesuai
                        tanggal dan jam yang dipilih.

                    </div>

                </div>

                <!-- JADWAL PENERIMAAN -->
                <div class="card-checkout">

                    <h5 class="judul-card">
                        Jadwal Penerimaan
                    </h5>

                    <div class="row g-3">

                        <!-- TANGGAL -->
                        <div class="col-md-6">

                            <label for="tanggal_penerimaan"
                                   class="label-checkout">

                                <span id="labelTanggal">
                                    Tanggal Pengiriman
                                </span>

                                <span class="text-danger">*</span>

                            </label>

                            <input type="date"
                                   class="form-control input-checkout
                                   @error('tanggal_penerimaan') is-invalid @enderror"
                                   name="tanggal_penerimaan"
                                   id="tanggal_penerimaan"
                                   min="{{ now('Asia/Jakarta')->toDateString() }}"
                                   value="{{ old('tanggal_penerimaan') }}"
                                   required>

                            @error('tanggal_penerimaan')
                                <div class="pesan-validasi">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <!-- JAM -->
                        <div class="col-md-6">

                            <label for="jam_penerimaan"
                                   class="label-checkout">

                                <span id="labelJam">
                                    Jam Pengiriman
                                </span>

                                <span class="text-danger">*</span>

                            </label>

                            <input type="time"
                                   class="form-control input-checkout
                                   @error('jam_penerimaan') is-invalid @enderror"
                                   name="jam_penerimaan"
                                   id="jam_penerimaan"
                                   value="{{ old('jam_penerimaan') }}"
                                   step="60"
                                   required>

                            @error('jam_penerimaan')
                                <div class="pesan-validasi">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                </div>

            </div>

            <!-- BAGIAN KANAN -->
            <div class="col-lg-5">

                <div class="card-checkout ringkasan-sticky">

                    <h5 class="judul-card">
                        Ringkasan Pesanan
                    </h5>

                    @foreach($detail as $item)

                        <div class="item-pesanan">

                            @if($item->produk->Gambar &&
                                file_exists(public_path(
                                    'images/produk/' .
                                    $item->produk->Gambar
                                )))

                                <img src="{{ asset(
                                    'images/produk/' .
                                    $item->produk->Gambar
                                ) }}"
                                     class="foto-pesanan"
                                     alt="{{ $item->produk->NamaProduk }}">

                            @else

                                <div class="placeholder-pesanan">
                                    <i class="bi bi-flower1"></i>
                                </div>

                            @endif

                            <div class="flex-grow-1">

                                <div class="nama-pesanan">

                                    {{ $item->produk->NamaProduk }}

                                </div>

                                <div class="jumlah-pesanan">

                                    {{ $item->Jumlah }} × Rp
                                    {{ number_format(
                                        $item->produk->Harga,
                                        0, ',', '.'
                                    ) }}

                                </div>

                            </div>

                            <div class="harga-pesanan">

                                Rp {{ number_format(
                                    $item->produk->Harga *
                                    $item->Jumlah,
                                    0, ',', '.'
                                ) }}

                            </div>

                        </div>

                    @endforeach

                    <!-- SUBTOTAL -->
                    <div class="baris-ringkasan">

                        <span>Subtotal Produk</span>

                        <strong>

                            Rp {{ number_format(
                                $total, 0, ',', '.'
                            ) }}

                        </strong>

                    </div>

                    <!-- ONGKOS KIRIM -->
                    <div class="baris-ringkasan">

                        <span>Ongkos Kirim</span>

                        <strong id="ongkosKirim">

                            Di luar website

                        </strong>

                    </div>

                    <hr style="border-color: #ead4dd;">

                    <!-- TOTAL -->
                    <div class="d-flex
                                justify-content-between
                                align-items-center mb-4">

                        <span class="fw-semibold">

                            Total Harga Produk

                        </span>

                        <div class="total-checkout">

                            Rp {{ number_format(
                                $total, 0, ',', '.'
                            ) }}

                        </div>

                    </div>

                    <!-- TOMBOL BUAT PESANAN -->
                    <button type="submit"
                    class="btn-buat-pesanan"
                    id="btnBuatPesanan">

                    Buat Pesanan

                    <i class="bi bi-arrow-right ms-1"></i>

                    </button>

                    <div class="catatan-checkout">

                        Pembayaran dilakukan melalui
                        halaman detail pesanan setelah
                        pesanan berhasil dibuat.

                    </div>

                    <a href="{{ url('/keranjang') }}"
                       class="link-keranjang">

                        <i class="bi bi-arrow-left me-1"></i>

                        Kembali ke Keranjang

                    </a>

                </div>

            </div>

        </div>

    </form>

</div>

<script>
    const delivery =
        document.getElementById('delivery');

    const pickup =
        document.getElementById('pickup');

    const bagianAlamat =
        document.getElementById('bagianAlamat');

    const bagianPickup =
        document.getElementById('bagianPickup');

    const alamat =
        document.getElementById('alamat_pengiriman');

    const tanggal =
        document.getElementById('tanggal_penerimaan');

    const jam =
        document.getElementById('jam_penerimaan');

    const nama =
        document.getElementById('nama_penerima');

    function ubahMetode() {

        const isDelivery = delivery.checked;

        bagianAlamat.classList.toggle(
            'd-none',
            !isDelivery
        );

        bagianPickup.classList.toggle(
            'd-none',
            isDelivery
        );

        document.getElementById('pilihanDelivery')
            .classList.toggle('aktif', isDelivery);

        document.getElementById('pilihanPickup')
            .classList.toggle('aktif', !isDelivery);

        alamat.required = isDelivery;
        alamat.disabled = !isDelivery;

        document.getElementById('judulPenerima')
            .textContent = isDelivery
                ? 'Informasi Penerima'
                : 'Informasi Pengambil';

        document.getElementById('labelNama')
            .textContent = isDelivery
                ? 'Nama Penerima'
                : 'Nama Pengambil';

        nama.placeholder = isDelivery
            ? 'Masukkan nama penerima'
            : 'Masukkan nama pengambil';

        document.getElementById('labelTanggal')
            .textContent = isDelivery
                ? 'Tanggal Pengiriman'
                : 'Tanggal Pengambilan';

        document.getElementById('labelJam')
            .textContent = isDelivery
                ? 'Jam Pengiriman'
                : 'Jam Pengambilan';

        document.getElementById('ongkosKirim')
            .textContent = isDelivery
                ? 'Di luar website'
                : 'Rp 0';
    }

    function validasiJadwal() {

        const sekarang = new Date();

        const formatTanggal = new Intl.DateTimeFormat(
            'en-CA',
            {
                timeZone: 'Asia/Jakarta',
                year: 'numeric',
                month: '2-digit',
                day: '2-digit'
            }
        );

        const bagianTanggal =
            formatTanggal.formatToParts(sekarang);

        const ambilBagian = (tipe) =>
            bagianTanggal.find(
                bagian => bagian.type === tipe
            ).value;

        const hariIni =
            ambilBagian('year') + '-' +
            ambilBagian('month') + '-' +
            ambilBagian('day');

        const jamSekarang = new Intl.DateTimeFormat(
            'en-GB',
            {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                hourCycle: 'h23'
            }
        ).format(sekarang);

        tanggal.min = hariIni;

        if (tanggal.value === hariIni) {
            jam.min = jamSekarang;
        } else {
            jam.removeAttribute('min');
        }

        if (
            tanggal.value &&
            jam.value &&
            (
                tanggal.value < hariIni ||
                (
                    tanggal.value === hariIni &&
                    jam.value < jamSekarang
                )
            )
        ) {
            jam.setCustomValidity(
                'Tanggal dan jam tidak boleh sebelum waktu sekarang.'
            );
        } else {
            jam.setCustomValidity('');
        }
    }

    delivery.addEventListener('change', ubahMetode);

    pickup.addEventListener('change', ubahMetode);

    tanggal.addEventListener('change', validasiJadwal);

    jam.addEventListener('change', validasiJadwal);

    document.getElementById('formCheckout')
        .addEventListener('submit', function(event) {

            validasiJadwal();

            if (!this.checkValidity()) {
                event.preventDefault();
                this.reportValidity();
            }

        });

    ubahMetode();

    validasiJadwal();

</script>

@endsection