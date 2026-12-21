<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Admin') - Sansetya Florist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #a8174f; --primary-dark: #8a1241;
            --pink-100: #fdeef4; --pink-200: #fbd9e6; --pink-300: #f7c1d5;
            --teks: #3f1f2d; --teks-pudar: #8a6a78;
        }
        body {
            background: linear-gradient(135deg, #fff5f9 0%, #fde8f1 55%, #fbdbe9 100%) fixed;
            color: var(--teks); min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed; inset: 0 auto 0 0; width: 230px; z-index: 10;
            background: linear-gradient(180deg, #fde7f0 0%, #fbd3e3 100%);
            border-right: 1px solid #f5c4d8;
            display: flex; flex-direction: column; padding: 1.25rem 1rem;
        }
        .sidebar .logo { text-align: center; margin-bottom: 1.5rem; padding-bottom: 1.1rem; border-bottom: 1px solid rgba(168, 23, 79, .15); }
        .sidebar .logo img { height: 78px; width: auto; }
        .sidebar .logo .nama-toko {
            font-family: 'Playfair Display', Georgia, serif; font-weight: 700; font-size: 1.25rem;
            color: var(--primary); margin-top: .5rem; line-height: 1.1;
        }
        .sidebar .logo .sub-toko { font-size: .72rem; letter-spacing: .18em; text-transform: uppercase; color: var(--teks-pudar); }
        .sidebar .nav-link {
            color: var(--teks); border-radius: 12px; padding: .65rem .9rem; margin-bottom: .3rem;
            display: flex; align-items: center; gap: .7rem; font-size: .93rem;
        }
        .sidebar .nav-link i { font-size: 1.05rem; color: var(--primary); }
        .sidebar .nav-link:hover { background: rgba(255,255,255,.6); }
        .sidebar .nav-link.active { background: var(--pink-300); color: var(--primary); font-weight: 600; }
        .sidebar .nav-link.disabled { opacity: .5; pointer-events: none; }
        .sidebar .btn-logout {
            border: 1px solid var(--primary); color: var(--primary); background: transparent;
            border-radius: 20px; width: 100%; padding: .45rem;
        }
        .sidebar .btn-logout:hover { background: var(--primary); color: #fff; }

        /* KONTEN */
        .main { margin-left: 230px; min-height: 100vh; padding: 1.5rem 2rem; }
        .topbar { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; }
        .topbar h2 { font-weight: 700; margin: 0; }
        .topbar p { color: var(--teks-pudar); margin: 0; }
        .user-chip {
            background: #fff; border-radius: 30px; padding: .35rem .9rem .35rem .4rem;
            display: flex; align-items: center; gap: .6rem; font-size: .85rem; box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }
        .user-chip .avatar {
            width: 28px; height: 28px; border-radius: 50%; background: var(--pink-300); color: var(--primary);
            display: flex; align-items: center; justify-content: center; font-weight: 700;
        }

        .kartu {
            background: #fff; border-radius: 16px; padding: 1.1rem 1.25rem;
            box-shadow: 0 2px 10px rgba(168, 23, 79, .07); border: 1px solid #f9e1ea;
        }
        .ikon-bulat {
            width: 46px; height: 46px; border-radius: 50%; background: var(--pink-200); color: var(--primary);
            display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0;
        }
        .ikon-bulat.hijau { background: #dff5e7; color: #1f8a4c; }
        .ikon-bulat.abu { background: #ececf1; color: #6b6b7b; }
        .ikon-bulat.kuning { background: #fff1d6; color: #c98300; }

        .btn-brand { background: var(--primary); color: #fff; border: none; border-radius: 10px; }
        .btn-brand:hover { background: var(--primary-dark); color: #fff; }
        .btn-outline-brand { border: 1px solid var(--primary); color: var(--primary); border-radius: 10px; background: #fff; }
        .btn-outline-brand:hover { background: var(--primary); color: #fff; }
        .form-control, .form-select { border-radius: 10px; border-color: #f0cfdb; }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 .15rem rgba(168,23,79,.12); }

        .badge-status { border-radius: 20px; padding: .3rem .8rem; font-weight: 600; font-size: .75rem; }
        .st-hijau { background: #dff5e7; color: #1f8a4c; }
        .st-abu { background: #ececf1; color: #6b6b7b; }
        .st-pink { background: #fbd9e6; color: var(--primary); }
        .st-kuning { background: #fff1d6; color: #b07400; }
        .st-merah { background: #fde0e0; color: #b3261e; }

        /* PAGINATION PINK */
        .pagination {
            --bs-pagination-color: var(--primary);
            --bs-pagination-border-color: #f0cfdb;
            --bs-pagination-hover-color: var(--primary-dark);
            --bs-pagination-hover-bg: var(--pink-100);
            --bs-pagination-hover-border-color: #f0cfdb;
            --bs-pagination-focus-color: var(--primary-dark);
            --bs-pagination-focus-bg: var(--pink-100);
            --bs-pagination-focus-box-shadow: 0 0 0 .15rem rgba(168, 23, 79, .2);
            --bs-pagination-active-bg: var(--primary);
            --bs-pagination-active-border-color: var(--primary);
            --bs-pagination-disabled-bg: #faf5f7;
            --bs-pagination-disabled-border-color: #f0cfdb;
            margin-bottom: 0;
        }
        /* sembunyikan teks "Showing ... results" (sudah ada "Menampilkan ...") */
        .main nav p.small.text-muted { display: none; }

        @media (max-width: 800px) {
            .sidebar { position: static; width: 100%; flex-direction: row; flex-wrap: wrap; }
            .main { margin-left: 0; padding: 1rem; }
        }
    </style>
    @stack('styles')
</head>
<body>

@php $namaAdmin = session('username_admin', 'Admin'); @endphp

<aside class="sidebar">
    <div class="logo">
        <img src="{{ asset('images/logo/logo.png') }}" alt="Sansetya Florist">
        <div class="nama-toko">Sansetya Florist</div>
        <div class="sub-toko">Admin Panel</div>
    </div>

    <nav class="nav flex-column flex-grow-1">
        <a href="/admin/dashboard" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="bi bi-house-fill"></i> Dashboard
        </a>
        <a href="/admin/produk" class="nav-link {{ request()->is('admin/produk*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Kelola Produk
        </a>
        <a href="/admin/pesanan" class="nav-link {{ request()->is('admin/pesanan*') ? 'active' : '' }}">
            <i class="bi bi-bag"></i> Kelola Pesanan
        </a>
        <a href="/admin/crm" class="nav-link {{ request()->is('admin/crm*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> CRM Pelanggan
        </a>
        <a href="/admin/laporan-penjualan" class="nav-link {{ request()->is('admin/laporan-penjualan*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart"></i> Laporan Penjualan
        </a>
        <a href="/admin/ganti-password" class="nav-link {{ request()->is('admin/ganti-password') ? 'active' : '' }}">
            <i class="bi bi-person"></i> Akun
        </a>
    </nav>

    <form action="/admin/logout" method="POST">
        @csrf
        <button type="submit" class="btn-logout"><i class="bi bi-box-arrow-left"></i> Logout</button>
    </form>
</aside>

<div class="main">
    <div class="topbar">
        <div>
            <h2>@yield('judul', 'Admin')</h2>
            @hasSection('subjudul')
                <p>@yield('subjudul')</p>
            @endif
        </div>
        <div class="user-chip">
            <span class="avatar">{{ strtoupper(substr($namaAdmin, 0, 1)) }}</span>
            {{ $namaAdmin }}
        </div>
    </div>

    @if (session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('isi')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
