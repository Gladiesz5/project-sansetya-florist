<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Sansetya Florist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:linear-gradient(135deg,#fff5f9,#fbdbe9) fixed;min-height:100vh">
<div class="container d-flex align-items-center justify-content-center" style="min-height:100vh">
    <div class="card border-0 shadow-sm" style="width:100%;max-width:400px;border-radius:20px">
        <div class="card-body p-4">
            <div class="text-center mb-3">
                <img src="{{ asset('images/logo/logo.png') }}" alt="Sansetya Florist" style="height:90px">
                <p class="text-muted mt-2 mb-0">Login Admin</p>
            </div>

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if (session('sukses'))
                <div class="alert alert-success">{{ session('sukses') }}</div>
            @endif

            <form method="POST" action="/admin/login">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" value="{{ old('username') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <button class="btn w-100 text-white" style="background:#a8174f;border-radius:10px">Login</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
