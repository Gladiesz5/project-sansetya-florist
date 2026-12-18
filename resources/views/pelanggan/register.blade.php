@extends('layouts.pelanggan')

@section('judul', 'Registrasi Pelanggan')

@section('isi')
@include('pelanggan.partials.auth_style')

<div class="auth-bg">
    <div class="auth-box">
        <div class="auth-form-side">
        <h3>Buat Akun Baru</h3>
        <p class="auth-sapa">Daftar untuk mulai berbelanja di Sansetya Florist.</p>

        <form method="POST" action="/register-pelanggan" novalidate>
            @csrf

            <div class="auth-field {{ $errors->has('nama') ? 'salah' : '' }}">
                <label for="nama">Nama</label>
                <input type="text" name="nama" id="nama" placeholder="Masukkan nama kamu"
                       maxlength="50" value="{{ old('nama') }}" autofocus>
                @error('nama')
                    <small class="pesan-salah">{{ $message }}</small>
                @enderror
            </div>

            <div class="auth-field {{ $errors->has('email') ? 'salah' : '' }}">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="Masukkan email kamu"
                       maxlength="100" value="{{ old('email') }}">
                @error('email')
                    <small class="pesan-salah">{{ $message }}</small>
                @enderror
            </div>

            <div class="auth-field {{ $errors->has('no_whatsapp') ? 'salah' : '' }}">
                <label for="no_whatsapp">No. WhatsApp</label>
                <input type="text" name="no_whatsapp" id="no_whatsapp" placeholder="08xxxxxxxxxx"
                       inputmode="numeric" maxlength="13" value="{{ old('no_whatsapp') }}">
                @error('no_whatsapp')
                    <small class="pesan-salah">{{ $message }}</small>
                @enderror
            </div>

            <div class="auth-field ada-mata {{ $errors->has('password') ? 'salah' : '' }}">
                <label for="passwordDaftar">Password</label>
                <div class="auth-input">
                    <input type="password" name="password" id="passwordDaftar" placeholder="Buat password">
                    <button type="button" class="auth-mata" data-lihat-password="passwordDaftar" title="Tampilkan password">
                    <i class="bi bi-eye"></i>
                </button>
                </div>
                <div class="auth-info">Minimal 8 karakter, kombinasi huruf dan angka.</div>
                @error('password')
                    <small class="pesan-salah">{{ $message }}</small>
                @enderror
            </div>

            <div class="auth-field ada-mata">
                <label for="passwordKonfirmasi">Konfirmasi Password</label>
                <div class="auth-input">
                    <input type="password" name="password_confirmation" id="passwordKonfirmasi" placeholder="Masukkan ulang password">
                    <button type="button" class="auth-mata" data-lihat-password="passwordKonfirmasi" title="Tampilkan password">
                    <i class="bi bi-eye"></i>
                </button>
                </div>
            </div>

            <button type="submit" class="auth-btn">Daftar</button>
        </form>

        <p class="auth-teks-kecil">Sudah punya akun? <a href="/login-pelanggan" style="color:#b03a5b;font-weight:600;text-decoration:none">Login</a></p>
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
