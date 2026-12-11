<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - Sansetya Florist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand navbar-dark" style="background:#b03a5b">
    <div class="container">
        <a class="navbar-brand" href="/admin/produk">Sansetya Florist - Admin</a>
        <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item"><a class="nav-link" href="/admin/produk">Kelola Produk</a></li>
            <li class="nav-item">
            <li class="nav-item"><a class="nav-link" href="/admin/ganti-password">Ganti Password</a></li>
                <form method="POST" action="/admin/logout" class="d-inline">
                    @csrf
                    <button class="btn btn-sm btn-light ms-2">Logout</button>
                </form>
            </li>
        </ul>
    </div>
</nav>
<div class="container py-4">
    @if (session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @yield('isi')
</div>
</body>
</html>