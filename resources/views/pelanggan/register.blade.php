@extends('layouts.pelanggan')

@section('judul', 'Registrasi Pelanggan')

@section('isi')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card card-auth shadow-sm">
            <div class="card-body p-4">
                <h3 class="text-center mb-2">Buat Akun</h3>
                <p class="text-center text-muted mb-4">
                    Daftar sebagai pelanggan Sansetya Florist
                </p>

                <form method="POST" action="/register-pelanggan">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama"
                            class="form-control"
                            value="{{ old('nama') }}" required>
                        @error('nama')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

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
                        <label class="form-label">Nomor WhatsApp</label>
                        <input type="text" name="no_whatsapp"
                            class="form-control"
                            value="{{ old('no_whatsapp') }}" required>
                        @error('no_whatsapp')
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

                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation"
                            class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-pink w-100">
                        Daftar
                    </button>
                </form>

                <p class="text-center mt-4 mb-0">
                    Sudah punya akun?
                    <a href="/login-pelanggan" style="color:#b03a5b">
                        Login
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
