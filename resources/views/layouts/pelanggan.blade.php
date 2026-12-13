<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('judul', 'Beranda') - Sansetya Florist</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #ffffff;
            color: #4b303b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* HEADER */
        .navbar-pink {
            background: #f8dfe9;
            padding: 15px 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            z-index: 1030;
        }

        .navbar-brand {
            color: #4b303b;
            font-weight: bold;
        }

        .navbar-pink .nav-link {
            color: #4b303b;
            font-weight: 500;
        }

        .navbar-pink .nav-link:hover {
            color: #b03a5b;
        }

        .nav-icon {
            font-size: 24px;
            color: #4b303b;
            text-decoration: none;
        }

        /* KONTEN */
        main {
            flex: 1;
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

        /* FOOTER */
        .footer-pink {
            background: #f8dfe9;
            padding: 35px 0 15px;
            color: #4b303b;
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
    </style>
</head>

<body>

    <!-- HEADER -->
    <nav class="navbar navbar-expand-md navbar-pink sticky-top">
        <div class="container">

            <a class="navbar-brand" href="/">
                <img src="{{ asset('images/logo/logo.png') }}"
                alt="Sansetya Florist"
                style="height: 65px; width: auto;">
            </a>

            <div class="d-flex align-items-center gap-3">

                <a href="/" class="nav-link">
                    Beranda
                </a>

                <a href="{{ route('katalog.index') }}" class="nav-link">
                    Katalog
                </a>

                <span class="text-secondary">|</span>

                @if(session()->has('id_pelanggan'))

                    <form action="{{ url('/logout-pelanggan') }}"
                          method="POST" class="m-0">

                        @csrf

                        <button type="submit"
                                class="btn p-0 nav-icon"
                                title="Logout">

                            <i class="bi bi-person-fill"></i>

                        </button>

                    </form>

                @else

                    <a href="{{ url('/login-pelanggan') }}"
                       class="nav-icon"
                       title="Login">

                        <i class="bi bi-person-fill"></i>

                    </a>

                @endif

                <a href="{{ url('/keranjang') }}"
                   class="nav-icon"
                   title="Keranjang">

                    <i class="bi bi-cart-fill"></i>

                </a>

            </div>
        </div>
    </nav>

    <!-- KONTEN HALAMAN -->
    <main class="container py-4">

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

        @yield('isi')

    </main>

    <!-- FOOTER -->
    <footer class="footer-pink">

        <div class="container">

            <div class="row g-4">

                <div class="col-12 col-md-3">

    <img src="{{ asset('images/logo/logo.png') }}"
         alt="Sansetya Florist"
         style="height: 85px; width: auto;">

</div>

                <div class="col-6 col-md-3">

                    <h6>Menu</h6>

                    <p class="mb-2">
                        <a href="/">Beranda</a>
                    </p>

                    <p class="mb-2">
                        <a href="{{ route('katalog.index') }}">Katalog</a>
                    </p>

                </div>

                <div class="col-6 col-md-3">

                    <h6>Kontak Kami</h6>

                    <p class="mb-2">
                        <i class="bi bi-whatsapp"></i>
                        WhatsApp
                    </p>

                    <p class="mb-2">
                        <i class="bi bi-geo-alt-fill"></i>
                        Lokasi Toko
                    </p>

                </div>

                <div class="col-12 col-md-3">

                    <h6>Ikuti Kami</h6>

                    <span class="footer-social">
                        <i class="bi bi-instagram"></i>
                    </span>

                    <span class="footer-social">
                        <i class="bi bi-tiktok"></i>
                    </span>

                </div>

            </div>

            <div class="footer-copyright">
                &copy; {{ date('Y') }} Sansetya Florist.
                All Rights Reserved.
            </div>

        </div>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>