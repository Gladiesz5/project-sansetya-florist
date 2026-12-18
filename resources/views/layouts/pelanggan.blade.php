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

    </style>

    @stack('styles')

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

                                    <i class="bi bi-person"></i>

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
                           class="nav-icon"
                           title="Keranjang"
                           aria-label="Keranjang">

                            <i class="bi bi-cart3"></i>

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>