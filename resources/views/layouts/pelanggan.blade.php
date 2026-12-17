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

        /* HEADER */
        .navbar-pink {
    background: #f8dfe9;
    padding: 15px 0;
    box-shadow: none;
    z-index: 1030;
}

.navbar-pink .container {
    max-width: 1100px;
}

        .navbar-brand {
            color: #4b303b;
            font-weight: bold;
        }

        .navbar-pink .nav-link {
            color: #4b303b;
            font-weight: 500;
            font-size: 14px;
        }

        .navbar-pink .nav-link:hover {
            color: #b03a5b;
        }

        .nav-icon {
            font-size: 24px;
            color: #4b303b;
            text-decoration: none;
        }

        .nav-icon:hover {
            color: #b03a5b;
        }

        /* KONTEN */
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

        .footer-link { color: inherit; text-decoration: none; }
        .footer-link:hover { color: #b03a5b; }

        /* FOOTER */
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

        @media (max-width: 767px) {
            .navbar-pink {
                padding: 8px 0;
            }

            .navbar-pink .nav-link {
                padding: 8px 0;
            }

            .nav-icon {
                font-size: 21px;
            }

            .nama-brand {
    font-size: 20px;
    font-weight: 700;
    color: #b03a5b;
    letter-spacing: -0.5px;
}

@media (max-width: 576px) {
    .nama-brand {
        font-size: 16px;
    }
}
        }
    </style>

    @stack('styles')
</head>

<body class="{{ request()->routeIs('beranda') ? 'halaman-beranda' : '' }}">

    <!-- HEADER -->
    <nav class="navbar navbar-expand-md navbar-pink sticky-top">

        <div class="container">

            <a class="navbar-brand d-flex align-items-center gap-2" href="/">
    <img src="{{ asset('images/logo/logo.png') }}"
         alt="Sansetya Florist"
         style="height: 65px; width: auto;">

    <span class="nama-brand">Sansetya Florist</span>
</a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuPelanggan"
                    aria-controls="menuPelanggan"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="menuPelanggan">

                <div class="d-flex flex-column flex-md-row
                            align-items-start align-items-md-center
                            gap-3 ms-auto py-2 py-md-0">

                    <a href="/" class="nav-link">
                        Beranda
                    </a>

                    <a href="{{ route('katalog.index') }}"
                       class="nav-link">
                        Katalog
                    </a>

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
                    
                    @if(session()->has('id_pelanggan'))
                        <a href="{{ url('/riwayat-pesanan') }}" class="nav-link">
                            Riwayat Pesanan
                        </a>
                    @endif

                    <span class="text-secondary d-none d-md-inline">
                        |
                    </span>

                    <div class="d-flex align-items-center gap-3">

                        @if(session()->has('id_pelanggan'))

                            <form action="{{ url('/logout-pelanggan') }}"
                                  method="POST"
                                  class="m-0">

                                @csrf

                                <button type="submit"
                                        class="btn p-0 nav-icon"
                                        title="Logout"
                                        aria-label="Logout">

                                    <i class="bi bi-person-fill"></i>

                                </button>

                            </form>

                        @else

                            <a href="{{ url('/login-pelanggan') }}"
                               class="nav-icon"
                               title="Login"
                               aria-label="Login">

                                <i class="bi bi-person-fill"></i>

                            </a>

                        @endif

                        <a href="{{ url('/keranjang') }}"
                           class="nav-icon"
                           title="Keranjang"
                           aria-label="Keranjang">

                            <i class="bi bi-cart-fill"></i>

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </nav>

    <!-- KONTEN HALAMAN -->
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

    <!-- FOOTER -->
    <footer class="footer-pink">

        <div class="container">

            <div class="row g-4">

               <div class="col-12 col-md-3">

    <div class="d-flex align-items-center gap-2">

        <img src="{{ asset('images/logo/logo.png') }}"
             alt="Sansetya Florist"
             style="height: 65px; width: auto;">

        <span class="nama-brand">Sansetya Florist</span>

    </div>

</div>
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

                <div class="col-6 col-md-3">

                    <h6>Kontak Kami</h6>

                    <p class="mb-2">
                        <a href="{{ config('toko.whatsapp') }}" target="_blank" rel="noopener" class="footer-link">
                            <i class="bi bi-whatsapp"></i>
                            WhatsApp
                        </a>
                    </p>

                    <p class="mb-2">
                        <a href="{{ config('toko.maps') }}" target="_blank" rel="noopener" class="footer-link">
                            <i class="bi bi-geo-alt-fill"></i>
                            Lokasi Toko
                        </a>
                    </p>

                </div>

                <div class="col-12 col-md-3">

                    <h6>Ikuti Kami</h6>

                    <a href="{{ config('toko.instagram') }}" target="_blank" rel="noopener"
                       class="footer-social footer-link" aria-label="Instagram Sansetya Florist">
                        <i class="bi bi-instagram"></i>
                    </a>

                    <a href="{{ config('toko.tiktok') }}" target="_blank" rel="noopener"
                       class="footer-social footer-link" aria-label="TikTok Sansetya Florist">
                        <i class="bi bi-tiktok"></i>
                    </a>

                </div>

            </div>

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