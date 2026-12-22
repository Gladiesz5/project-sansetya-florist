@php
    $jumlahKeranjang = 0;
    $keranjangHeader = null;

    if (session()->has('id_pelanggan')) {
        $keranjangHeader = \App\Models\Keranjang::where(
            'IdPelanggan',
            session('id_pelanggan')
        )->first();
    } elseif (session()->has('token_keranjang')) {
        $keranjangHeader = \App\Models\Keranjang::where(
            'SessionId',
            session('token_keranjang')
        )->whereNull('IdPelanggan')->first();
    }

    if ($keranjangHeader) {
        $jumlahKeranjang = (int) \App\Models\DetailKeranjang::where(
            'IdKeranjang',
            $keranjangHeader->IdKeranjang
        )->sum('Jumlah');
    }
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('judul', 'Beranda') - Sansetya Florist</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>

        /* BODY */

        body {
            background: #ffffff;
            color: #4b303b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Poppins', sans-serif;
        }

        /* KHUSUS BERANDA */

        .halaman-beranda {
            font-family: 'Poppins', sans-serif;
        }

        /* ========================================
           HEADER
        ======================================== */

        .navbar-pink {
            background: #f8dfe9;
            padding: 24px 0;
            min-height: 100px;
            box-shadow: none;
            z-index: 1030;
        }

        .navbar-pink .header-container {
            width: 100%;
            max-width: 1800px;
            padding-left: 5.5%;
            padding-right: 5.5%;
            margin: 0 auto;
        }

        /* LOGO DAN NAMA TOKO */

        .navbar-pink .navbar-brand {
            display: flex;
            align-items: center;
            gap: 24px;
            padding: 0;
            margin: 0;
            color: #49362f;
            text-decoration: none;
        }

        .navbar-pink .logo-header {
            width: 60px;
            height: 60px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .navbar-pink .nama-brand {
            font-size: 20px;
            font-weight: 600;
            color: #49362f;
            letter-spacing: -0.5px;
            white-space: nowrap;
        }

        /* MENU NAVIGASI */

        .menu-header {
            display: flex;
            align-items: center;
            gap: 32px;
            margin-left: auto;
        }

        .navbar-pink .nav-link {
            color: #49362f;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            text-decoration: none;
            white-space: nowrap;
            padding: 8px 0;
            transition: color 0.2s ease;
        }

        .navbar-pink .nav-link:hover {
            color: #b03a5b;
        }

        /* IKON PROFIL DAN KERANJANG */

        .header-actions {
            display: flex;
            align-items: center;
            gap: 30px;
            margin-left: 18px;
        }

        .navbar-pink .nav-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            line-height: 1;
            color: #49362f;
            text-decoration: none;
            background: transparent;
            border: none;
            padding: 0;
            transition: color 0.2s ease;
        }

        .navbar-pink .nav-icon:hover {
            color: #b03a5b;
        }

        .navbar-pink .nav-icon:focus-visible {
            outline: 2px solid #b03a5b;
            outline-offset: 5px;
            border-radius: 4px;
        }

        .navbar-pink .navbar-toggler {
            border: none;
            padding: 5px;
        }

        .navbar-pink .navbar-toggler:focus {
            box-shadow: none;
        }

        /* ========================================
           KONTEN
        ======================================== */

        main {
            flex: 1;
        }

        .main-beranda {
            width: 100%;
            padding: 0;
        }

        .btn-pink {
            background: #b03a5b;
            color: white;
        }

        .btn-pink:hover {
            background: #922e4a;
            color: white;
        }

        .card-auth {
            border: none;
            border-radius: 16px;
        }

        .footer-link {
            color: inherit;
            text-decoration: none;
        }

        .footer-link:hover {
            color: #b03a5b;
        }

        /* ========================================
           FOOTER
        ======================================== */

        .footer-pink {
            background: #faf1f4;
            padding: 35px 0 15px;
            color: #4b303b;
        }

        .footer-pink .container {
            max-width: 1100px;
        }

        .footer-pink h6 {
            font-weight: bold;
            margin-bottom: 15px;
        }

        .footer-pink a {
            color: #4b303b;
            text-decoration: none;
        }

        .footer-pink a:hover {
            color: #b03a5b;
        }

        .footer-pink p,
        .footer-pink p a {
            font-size: 14px;
        }

        .footer-pink p {
            margin-bottom: 8px !important;
        }

        .footer-social {
            font-size: 22px;
            margin-right: 12px;
        }

        .footer-copyright {
            font-size: 12px;
            border-top: 1px solid #dfbecb;
            padding-top: 15px;
            margin-top: 25px;
        }

        /* ========================================
           RESPONSIVE HEADER
        ======================================== */

        /* LAPTOP */

        @media (max-width: 1399px) {

            .navbar-pink .header-container {
                padding-left: 4%;
                padding-right: 4%;
            }

            .navbar-pink .navbar-brand {
                gap: 16px;
            }

            .navbar-pink .nama-brand {
                font-size: 19px;
            }

            .menu-header {
                gap: 24px;
            }

            .navbar-pink .nav-link {
                font-size: 12px;
                letter-spacing: 0.8px;
            }

            .header-actions {
                gap: 22px;
                margin-left: 10px;
            }

        }

        /* TABLET DAN LAPTOP KECIL */

        @media (max-width: 1199px) {

            .navbar-pink {
                min-height: 85px;
                padding: 15px 0;
            }

            .navbar-pink .logo-header {
                width: 52px;
                height: 52px;
            }

            .navbar-pink .nama-brand {
                font-size: 18px;
            }

            .menu-header {
                gap: 17px;
            }

            .navbar-pink .nav-link {
                font-size: 11px;
                letter-spacing: 0.6px;
            }

            .header-actions {
                gap: 18px;
                margin-left: 4px;
            }

            .navbar-pink .nav-icon {
                font-size: 24px;
            }

        }

        /* MENU HAMBURGER */

        @media (max-width: 991px) {

            .navbar-pink {
                padding: 12px 0;
                min-height: 76px;
            }

            .navbar-pink .header-container {
                padding-left: 5%;
                padding-right: 5%;
            }

            .menu-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
                margin-left: 0;
                padding-top: 20px;
                padding-bottom: 12px;
            }

            .navbar-pink .nav-link {
                font-size: 12px;
                padding: 10px 0;
            }

            .header-actions {
                gap: 25px;
                margin-left: 0;
                padding-top: 10px;
            }

        }

        /* HANDPHONE */

        @media (max-width: 767px) {

            .navbar-pink .logo-header {
                width: 48px;
                height: 48px;
            }

            .navbar-pink .navbar-brand {
                gap: 12px;
            }

            .navbar-pink .nama-brand {
                font-size: 17px;
            }

            .navbar-pink .nav-icon {
                font-size: 23px;
            }

            .footer-pink .nama-brand {
                font-size: 20px;
                font-weight: 700;
                color: #b03a5b;
                letter-spacing: -0.5px;
            }

        }

        @media (max-width: 576px) {

            .navbar-pink .nama-brand {
                font-size: 16px;
            }

            .navbar-pink .logo-header {
                width: 42px;
                height: 42px;
            }

            .footer-pink .nama-brand {
                font-size: 16px;
            }

        }

/* ========================================
   ANIMASI FLY TO CART
======================================== */

.cart-icon-wrapper {
    position: relative;
}

.cart-badge {
    position: absolute;
    top: -9px;
    right: -11px;
    min-width: 19px;
    height: 19px;
    padding: 0 4px;
    border-radius: 20px;
    background: #b03a5b;
    color: #ffffff;
    font-size: 10px;
    font-weight: 600;
    line-height: 19px;
    text-align: center;
    border: 1px solid #ffffff;
    pointer-events: none;
}

.flying-product {
    position: fixed;
    z-index: 99999;
    pointer-events: none;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.15);
}

.cart-bounce {
    animation: cartBounce 0.4s ease;
}

@keyframes cartBounce {
    0%, 100% {
        transform: scale(1);
    }

    40% {
        transform: scale(1.35);
    }

    70% {
        transform: scale(0.9);
    }
}

/* NOTIFIKASI TAMBAH KERANJANG */

.cart-toast {
    position: fixed;
    top: 120px;
    right: 30px;
    z-index: 100000;
    display: flex;
    align-items: center;
    gap: 12px;
    max-width: calc(100vw - 32px);
    padding: 16px 22px;
    background: #ffffff;
    color: #49362f;
    border: 1px solid #f0d5df;
    border-radius: 12px;
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.12);
    opacity: 0;
    visibility: hidden;
    transform: translateY(-15px);
    transition: all 0.3s ease;
}

.cart-toast.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.cart-toast-icon {
    color: #45966b;
    font-size: 27px;
}

.cart-toast.is-error .cart-toast-icon {
    color: #b03a5b;
}

.cart-toast-title {
    font-size: 13px;
    font-weight: 600;
}

.cart-toast-message {
    font-size: 11px;
    margin-top: 3px;
}

@media (max-width: 767px) {
    .cart-toast {
        top: 90px;
        right: 16px;
        left: 16px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .cart-bounce {
        animation: none;
    }

    .cart-toast {
        transition: none;
    }
}


    </style>

    @stack('styles')

    <style>
        /* Sembunyikan ikon mata bawaan Edge, pakai tombol mata milik website */
        input::-ms-reveal, input::-ms-clear { display: none; }
    </style>
</head>

<body class="{{ request()->routeIs('beranda') ? 'halaman-beranda' : '' }}">

    <!-- ========================================
         HEADER
    ========================================= -->

    <nav class="navbar navbar-expand-lg navbar-pink sticky-top">

        <div class="container-fluid header-container">

            <!-- LOGO DAN NAMA TOKO -->

            <a class="navbar-brand" href="/">

                <img src="{{ asset('images/logo/logo.png') }}"
                     alt="Sansetya Florist"
                     class="logo-header">

                <span class="nama-brand">
                    Sansetya Florist
                </span>

            </a>

            <!-- TOMBOL MENU MOBILE -->

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuPelanggan"
                    aria-controls="menuPelanggan"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi">

                <span class="navbar-toggler-icon"></span>

            </button>

            <!-- NAVIGASI -->

            <div class="collapse navbar-collapse" id="menuPelanggan">

                <div class="menu-header">

                    <!-- BERANDA -->

                    <a href="/" class="nav-link">
                        Beranda
                    </a>

                    <!-- KATALOG -->

                    <a href="{{ route('katalog.index') }}"
                       class="nav-link">

                        Katalog

                    </a>

                    <!-- CUSTOM ORDER -->

                    @if (\Illuminate\Support\Facades\Route::has('custom-order.index'))

                        <a href="{{ route('custom-order.index') }}"
                           class="nav-link">

                            Custom Order

                        </a>

                    @else

                        <a href="#"
                           class="nav-link"
                           onclick="event.preventDefault(); alert('Fitur Custom Order segera hadir.');">

                            Custom Order

                        </a>

                    @endif

                    <!-- RIWAYAT PESANAN -->

                    @if(session()->has('id_pelanggan'))

                        <a href="{{ url('/riwayat-pesanan') }}"
                           class="nav-link">

                            Riwayat Pesanan

                        </a>

                    @endif

                    <!-- IKON PROFIL DAN KERANJANG -->

                    <div class="header-actions">

                        <!-- PROFIL / LOGIN / LOGOUT -->

                        @if(session()->has('id_pelanggan'))

                            <form action="{{ url('/logout-pelanggan') }}"
                                  method="POST"
                                  class="m-0">

                                @csrf

                                <button type="submit"
                                        class="btn nav-icon"
                                        title="Logout"
                                        aria-label="Logout">

                                    <i class="bi bi-box-arrow-right"></i>

                                </button>

                            </form>

                        @else

                            <a href="{{ url('/login-pelanggan') }}"
                               class="nav-icon"
                               title="Login"
                               aria-label="Login">

                                <i class="bi bi-person"></i>

                            </a>

                        @endif

                        <!-- KERANJANG -->

                        <a href="{{ url('/keranjang') }}"
   class="nav-icon cart-icon-wrapper"
   id="ikonKeranjang"
   title="Keranjang"
   aria-label="Keranjang, {{ $jumlahKeranjang }} barang">

    <i class="bi bi-cart3"></i>

    <span id="jumlahKeranjang"
          class="cart-badge {{ $jumlahKeranjang == 0 ? 'd-none' : '' }}">

        {{ $jumlahKeranjang }}

    </span>

</a>

                    </div>

                </div>

            </div>

        </div>

    </nav>

    <!-- ========================================
         KONTEN HALAMAN
    ========================================= -->

    <main class="{{ request()->routeIs('beranda') ? 'main-beranda' : 'container py-4' }}">

        @if(session('sukses') || session('error'))

            <div class="{{ request()->routeIs('beranda') ? 'container pt-3' : '' }}">

                @if(session('sukses'))

                    <div class="alert alert-success">
                        {{ session('sukses') }}
                    </div>

                @endif

                @if(session('error'))

                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>

                @endif

            </div>

        @endif

        @yield('isi')

    </main>

    <!-- ========================================
         FOOTER
    ========================================= -->

    <footer class="footer-pink">

        <div class="container">

            <div class="row g-4">

                <!-- LOGO FOOTER -->

                <div class="col-12 col-md-3">

                    <div class="d-flex align-items-center gap-2">

                        <img src="{{ asset('images/logo/logo.png') }}"
                             alt="Sansetya Florist"
                             style="height: 65px; width: auto;">

                        <span class="nama-brand">
                            Sansetya Florist
                        </span>

                    </div>

                </div>

                <!-- MENU FOOTER -->

                <div class="col-6 col-md-3">

                    <h6>Menu</h6>

                    <p class="mb-2">

                        <a href="/">Beranda</a>

                    </p>

                    <p class="mb-2">

                        <a href="{{ route('katalog.index') }}">
                            Katalog
                        </a>

                    </p>

                    <p class="mb-2">

                        <a href="{{ route('custom-order.index') }}">
                            Custom Order
                        </a>

                    </p>

                </div>

                <!-- KONTAK KAMI -->

                <div class="col-6 col-md-3">

                    <h6>Kontak Kami</h6>

                    <p class="mb-2">

                        <a href="{{ config('toko.whatsapp') }}"
                           target="_blank"
                           rel="noopener"
                           class="footer-link">

                            <i class="bi bi-whatsapp"></i>

                            WhatsApp

                        </a>

                    </p>

                    <p class="mb-2">

                        <a href="{{ config('toko.maps') }}"
                           target="_blank"
                           rel="noopener"
                           class="footer-link">

                            <i class="bi bi-geo-alt-fill"></i>

                            Lokasi Toko

                        </a>

                    </p>

                </div>

                <!-- MEDIA SOSIAL -->

                <div class="col-12 col-md-3">

                    <h6>Ikuti Kami</h6>

                    <a href="{{ config('toko.instagram') }}"
                       target="_blank"
                       rel="noopener"
                       class="footer-social footer-link"
                       aria-label="Instagram Sansetya Florist">

                        <i class="bi bi-instagram"></i>

                    </a>

                    <a href="{{ config('toko.tiktok') }}"
                       target="_blank"
                       rel="noopener"
                       class="footer-social footer-link"
                       aria-label="TikTok Sansetya Florist">

                        <i class="bi bi-tiktok"></i>

                    </a>

                </div>

            </div>

            <!-- COPYRIGHT -->

            <div class="footer-copyright">

                &copy; {{ date('Y') }} Sansetya Florist.
                All Rights Reserved.

            </div>

        </div>

    </footer>


<!-- NOTIFIKASI TAMBAH KERANJANG -->

<div id="cartToast"
     class="cart-toast"
     role="status"
     aria-live="polite">

    <i id="cartToastIcon"
       class="bi bi-check-circle-fill cart-toast-icon">
    </i>

    <div>
        <div id="cartToastTitle"
             class="cart-toast-title">
            Berhasil ditambahkan!
        </div>

        <div id="cartToastMessage"
             class="cart-toast-message">
            Produk berhasil dimasukkan ke keranjang.
        </div>
    </div>

</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



<script>
    let cartToastTimer;
    let prosesTambahKeranjang = false;

    // Menampilkan notifikasi otomatis
    function tampilkanCartToast(pesan, berhasil = true) {
        const toast = document.getElementById('cartToast');
        const icon = document.getElementById('cartToastIcon');
        const title = document.getElementById('cartToastTitle');
        const message = document.getElementById('cartToastMessage');

        clearTimeout(cartToastTimer);

        title.textContent = berhasil
            ? 'Berhasil ditambahkan!'
            : 'Gagal menambahkan produk';

        message.textContent = pesan;

        icon.className = berhasil
            ? 'bi bi-check-circle-fill cart-toast-icon'
            : 'bi bi-exclamation-circle-fill cart-toast-icon';

        toast.classList.toggle('is-error', !berhasil);
        toast.classList.add('show');

        cartToastTimer = setTimeout(() => {
            toast.classList.remove('show');
        }, 2500);
    }

    // Memperbarui angka pada ikon keranjang
    function updateJumlahKeranjang(jumlah) {
        const badge = document.getElementById('jumlahKeranjang');
        const ikon = document.getElementById('ikonKeranjang');

        badge.textContent = jumlah;
        badge.classList.toggle('d-none', jumlah === 0);

        ikon.setAttribute(
            'aria-label',
            'Keranjang, ' + jumlah + ' barang'
        );

        ikon.classList.remove('cart-bounce');

        void ikon.offsetWidth;

        ikon.classList.add('cart-bounce');
    }

    // Animasi foto produk terbang menuju keranjang
    async function animasiFlyToCart(gambarProduk) {
        const ikonKeranjang = document.getElementById(
            'ikonKeranjang'
        );

        if (
            !gambarProduk ||
            !ikonKeranjang ||
            !gambarProduk.getClientRects().length ||
            !ikonKeranjang.getClientRects().length ||
            window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches
        ) {
            return;
        }

        const posisiGambar =
            gambarProduk.getBoundingClientRect();

        const posisiKeranjang =
            ikonKeranjang.getBoundingClientRect();

        if (
            posisiGambar.width === 0 ||
            posisiGambar.height === 0
        ) {
            return;
        }

        const gambarTerbang = document.createElement('img');

        gambarTerbang.src =
            gambarProduk.currentSrc || gambarProduk.src;

        gambarTerbang.alt = '';
        gambarTerbang.className = 'flying-product';

        gambarTerbang.style.left =
            posisiGambar.left + 'px';

        gambarTerbang.style.top =
            posisiGambar.top + 'px';

        gambarTerbang.style.width =
            posisiGambar.width + 'px';

        gambarTerbang.style.height =
            posisiGambar.height + 'px';

        document.body.appendChild(gambarTerbang);

        const jarakX =
            posisiKeranjang.left +
            posisiKeranjang.width / 2 -
            posisiGambar.left -
            posisiGambar.width / 2;

        const jarakY =
            posisiKeranjang.top +
            posisiKeranjang.height / 2 -
            posisiGambar.top -
            posisiGambar.height / 2;

        try {
            const animasi = gambarTerbang.animate([
                {
                    transform: 'translate(0, 0) scale(1)',
                    opacity: 1
                },
                {
                    transform:
                        `translate(${jarakX * 0.4}px, ${jarakY * 0.6 - 40}px) scale(0.45)`,
                    opacity: 0.9,
                    offset: 0.5
                },
                {
                    transform:
                        `translate(${jarakX}px, ${jarakY}px) scale(0.03)`,
                    opacity: 0.2
                }
            ], {
                duration: 750,
                easing: 'ease-in-out',
                fill: 'forwards'
            });

            await animasi.finished;

        } catch (error) {
            console.error('Animasi keranjang:', error);

        } finally {
            gambarTerbang.remove();
        }
    }

    // Menambahkan produk tanpa reload halaman
    document.addEventListener('submit', async function(event) {
        const form = event.target;

        if (!form.matches('.form-tambah-keranjang')) {
            return;
        }

        event.preventDefault();

        if (prosesTambahKeranjang) {
            return;
        }

        prosesTambahKeranjang = true;

        const tombol = event.submitter ||
            form.querySelector('button[type="submit"]');

        const selectorGambar = form.dataset.gambar;

        const gambarProduk = selectorGambar
            ? document.querySelector(selectorGambar)
            : null;

        const formData = new FormData(form);

        if (tombol) {
            tombol.disabled = true;
        }

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                tampilkanCartToast(
                    data.message ||
                    'Produk gagal ditambahkan.',
                    false
                );

                return;
            }

            // Jalankan animasi setelah database berhasil menyimpan
            await animasiFlyToCart(gambarProduk);

            // Perbarui angka keranjang
            updateJumlahKeranjang(
                Number(data.jumlah_keranjang)
            );

            // Tampilkan notifikasi
            tampilkanCartToast(data.message);

        } catch (error) {
            console.error(error);

            tampilkanCartToast(
                'Hasil penambahan belum dapat dipastikan. Silakan periksa keranjang.',
                false
            );

        } finally {
            prosesTambahKeranjang = false;

            if (tombol) {
                tombol.disabled = false;
            }
        }
    });
</script>

    @stack('scripts')

</body>
</html>