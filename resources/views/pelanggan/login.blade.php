@extends('layouts.pelanggan')

@section('judul', 'Login Pelanggan')

@section('isi')
@include('pelanggan.partials.auth_style')

<div class="auth-bg">
    <div class="auth-box">
        <div class="auth-form-side">
        <h3>Selamat Datang!</h3>
        <p class="auth-sapa">Masuk untuk menemukan bunga favoritmu.</p>

        <form method="POST" action="/login-pelanggan" novalidate>
            @csrf

            <div class="auth-field {{ $errors->has('email') ? 'salah' : '' }}">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="Masukkan email kamu"
                       value="{{ old('email') }}" autofocus>
                @error('email')
                    <small class="pesan-salah">{{ $message }}</small>
                @enderror
            </div>

            <div class="auth-field ada-mata {{ $errors->has('password') ? 'salah' : '' }}">
                <label for="passwordLogin">Password</label>
                <div class="auth-input">
                    <input type="password" name="password" id="passwordLogin" placeholder="Masukkan password kamu">
                    <button type="button" class="auth-mata" data-lihat-password="passwordLogin" title="Tampilkan password">
                    <i class="bi bi-eye"></i>
                </button>
                </div>
                @error('password')
                    <small class="pesan-salah">{{ $message }}</small>
                @enderror
                <div class="auth-lupa"><a href="/lupa-password">Lupa password?</a></div>
            </div>

            <button type="submit" class="auth-btn">Login</button>
        </form>

        <p class="auth-teks-kecil">Belum punya akun?</p>
        <a href="/register-pelanggan" class="auth-btn auth-btn-lembut" style="margin-top:8px">Buat Akun</a>
        </div>

        <div class="auth-foto-side">
            <i class="bi bi-flower1 auth-foto-hias" style="font-size:210px; top:-40px; right:-50px"></i>
            <i class="bi bi-flower3 auth-foto-hias" style="font-size:120px; top:42%; left:-30px"></i>
            <i class="bi bi-flower2 auth-foto-hias" style="font-size:90px; top:14%; left:34%"></i>
            <div class="auth-foto-teks">
                <b>Sansetya Florist</b>
                <span>Merangkai kebahagiaan dalam setiap kelopak bunga.</span>
            </div>
        </div>
    </div>
</div>
@endsection
