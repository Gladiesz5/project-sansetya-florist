@extends('layouts.pelanggan')

@section('judul', 'Pembayaran')

@section('isi')

<style>
    .pembayaran-container {
        max-width: 650px;
        margin: 40px auto;
        color: #4b303b;
    }

    .card-pembayaran {
        background: #ffffff;
        border: 1px solid #f1dce4;
        border-radius: 16px;
        padding: 30px;
    }

    .ikon-pembayaran {
        width: 75px;
        height: 75px;
        margin: 0 auto 20px;
        background: #fff2f7;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #b01453;
        font-size: 32px;
    }

    .judul-pembayaran {
        font-size: 24px;
        font-weight: 700;
        text-align: center;
    }

    .deskripsi-pembayaran {
        font-size: 13px;
        color: #9b7b88;
        text-align: center;
        margin-bottom: 25px;
    }

    .ringkasan-pembayaran {
        background: #fff2f7;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        overflow-wrap: anywhere;
    }

    .total-pembayaran {
        font-size: 28px;
        font-weight: 700;
        color: #b01453;
    }

    .btn-bayar {
        background: #b01453;
        color: white;
        border: none;
        border-radius: 8px;
        width: 100%;
        padding: 13px;
        font-weight: 600;
    }

    .btn-bayar:hover {
        background: #900d43;
        color: white;
    }

    .link-kembali {
        display: block;
        text-align: center;
        color: #b01453;
        margin-top: 18px;
        text-decoration: none;
        font-size: 13px;
    }

    .catatan-pembayaran {
        font-size: 12px;
        color: #9b7b88;
        text-align: center;
        margin-top: 15px;
    }
</style>

<div class="pembayaran-container">

    <div class="card-pembayaran">

        <div class="ikon-pembayaran">
            <i class="bi bi-credit-card"></i>
        </div>

        <h3 class="judul-pembayaran">
            Pembayaran Pesanan
        </h3>

        <p class="deskripsi-pembayaran">
            Selesaikan pembayaran pesanan bunga spesialmu.
        </p>

        <div class="ringkasan-pembayaran">

            <small>Nomor Pesanan</small>

            <div class="fw-semibold mb-3">
                {{ $pesanan->NomorPesanan }}
            </div>

            <small>Jenis Pesanan</small>

            <div class="fw-semibold mb-3">
                {{ $pesanan->JenisPesanan }}
            </div>

            <small>Total Pembayaran</small>

            <div class="total-pembayaran">
                Rp {{ number_format(
                    $pesanan->TotalHarga,
                    0, ',', '.'
                ) }}
            </div>

        </div>

        <button type="button"
                class="btn-bayar"
                id="btnBayar">

            <i class="bi bi-wallet2 me-1"></i>

            Bayar Sekarang

        </button>

        <div class="catatan-pembayaran">

            <i class="bi bi-shield-check"></i>

            Pembayaran diproses melalui Midtrans.

        </div>

        <div id="pesanPembayaran"
             class="alert alert-info mt-3 d-none">
        </div>

        <a href="{{ route(
            'riwayat.detail',
            $pesanan->IdPesanan
        ) }}"
           class="link-kembali">

            <i class="bi bi-arrow-left"></i>

            Kembali ke Detail Pesanan

        </a>

    </div>

</div>

<script
    src="{{ config('services.midtrans.is_production')
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
    data-client-key="{{ config('services.midtrans.client_key') }}">
</script>

<script>

    const snapToken = @json($snapToken);

    const btnBayar = document.getElementById('btnBayar');

    const pesanPembayaran =
        document.getElementById('pesanPembayaran');

    const detailPesanan = @json(
        route('riwayat.detail', $pesanan->IdPesanan)
    );

    function tampilkanPesan(pesan) {

        pesanPembayaran.textContent = pesan;

        pesanPembayaran.classList.remove('d-none');
    }

    btnBayar.addEventListener('click', function () {

        if (!window.snap) {

            tampilkanPesan(
                'Midtrans gagal dimuat. Periksa koneksi internet.'
            );

            return;
        }

        btnBayar.disabled = true;

        window.snap.pay(snapToken, {

            onSuccess: function (result) {

                tampilkanPesan(
                    'Pembayaran sedang menunggu verifikasi server.'
                );

                window.location.href = detailPesanan;
            },

            onPending: function (result) {

                window.location.href = detailPesanan;
            },

            onError: function (result) {

                tampilkanPesan(
                    'Pembayaran mengalami kendala.'
                );

                btnBayar.disabled = false;
            },

            onClose: function () {

                tampilkanPesan(
                    'Jendela pembayaran ditutup. Anda dapat melanjutkan pembayaran.'
                );

                btnBayar.disabled = false;
            }

        });

    });

</script>

@endsection