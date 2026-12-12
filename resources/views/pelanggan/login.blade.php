@extends('layouts.pelanggan')

@section('judul', 'Login Pelanggan')

@section('isi')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card card-auth shadow-sm">
            <div class="card-body p-4">
                <h3 class="text-center mb-2">Selamat Datang</h3>
                <p class="text-center text-muted mb-4">
                    Login ke akun Sansetya Florist
                </p>

                <form method="POST" action="/login-pelanggan">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                            class="form-control"
                            value="{{ old('email') }}" required>
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password"
                            class="form-control" required>
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-pink w-100">
                        Login
                    </button>
                </form>

                <p class="text-center mt-4 mb-0">
                    Belum punya akun?
                    <a href="/register-pelanggan" style="color:#b03a5b">
                        Daftar sekarang
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
