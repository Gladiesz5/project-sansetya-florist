@extends('layouts.pelanggan')

@section('judul', 'Password Baru')

@section('isi')
@include('pelanggan.partials.auth_style')

<div class="auth-bg">
    <div class="auth-box">
        <div class="auth-form-side">
        <h3>Buat Password Baru</h3>
        <p class="auth-sapa">Masukkan password baru untuk akunmu.</p>

        <form method="POST" action="/reset-password" novalidate>
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="auth-field ada-mata {{ $errors->has('password') ? 'salah' : '' }}">
                <label for="passwordBaru">Password Baru</label>
                <div class="auth-input">
                    <input type="password" name="password" id="passwordBaru" placeholder="Masukkan password baru" autofocus>
                    <button type="button" class="auth-mata" data-lihat-password="passwordBaru" title="Tampilkan password">
                    <i class="bi bi-eye"></i>
                </button>
                </div>
                <div class="auth-info">Minimal 8 karakter, kombinasi huruf dan angka.</div>
                @error('password')
                    <small class="pesan-salah">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="auth-btn">Ubah Password</button>
        </form>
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
