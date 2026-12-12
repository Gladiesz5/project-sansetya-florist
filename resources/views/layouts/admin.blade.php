<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Admin') - Sansetya Florist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --primary: #b03a5b; --primary-dark: #8f2e49; --sidebar: #2b1d24; }
        body { background: #f6f4f5; }

        .sidebar {
            position: fixed; inset: 0 auto 0 0; width: 240px;
            background: var(--sidebar); color: #fff;
            display: flex; flex-direction: column; padding: 1.25rem 1rem;
        }
        .sidebar .brand { font-size: 1.15rem; font-weight: 700; padding: .25rem .75rem 1.25rem; }
        .sidebar .brand span { color: #f0a3b8; }
        .sidebar .nav-link {
            color: #d8c9ce; border-radius: 10px; padding: .65rem .85rem; margin-bottom: .2rem;
        }
        .sidebar .nav-link:hover { background: rgba(255,255,255,.08); color: #fff; }
        .sidebar .nav-link.active { background: var(--primary); color: #fff; font-weight: 600; }

        .main { margin-left: 240px; min-height: 100vh; }
        .topbar { background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
        .btn-brand { background: var(--primary); color: #fff; }
        .btn-brand:hover { background: var(--primary-dark); color: #fff; }

        @media (max-width: 800px) {
            .sidebar { position: static; width: 100%; }
            .main { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

<aside class="sidebar">
    <div class="brand">🌸 Sansetya <span>Florist</span></div>

    <nav class="nav flex-column flex-grow-1">
        <a href="/admin/dashboard" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">📊 Dashboard</a>
        <a href="/admin/produk" class="nav-link {{ request()->is('admin/produk*') ? 'active' : '' }}">💐 Kelola Produk</a>
        <a href="/admin/ganti-password" class="nav-link {{ request()->is('admin/ganti-password') ? 'active' : '' }}">🔑 Ganti Password</a>
    </nav>

    <form action="/admin/logout" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline-light btn-sm w-100">Logout</button>
    </form>
</aside>

<div class="main">
    <header class="topbar d-flex justify-content-between align-items-center px-4 py-3">
        <h5 class="mb-0">@yield('judul', 'Admin')</h5>
        <span class="text-muted small">Halo, Admin</span>
    </header>

    <main class="p-4">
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
    </main>
</div>

</body>
</html>