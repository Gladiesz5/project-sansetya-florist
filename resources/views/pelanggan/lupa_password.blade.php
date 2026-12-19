@extends('layouts.pelanggan')

@section('judul', 'Lupa Password')

@section('isi')
@include('pelanggan.partials.auth_style')

<div class="auth-bg">
    <div class="auth-box">
        <div class="auth-form-side">
        <h3>Lupa Password?</h3>
        <p class="auth-sapa">Masukkan email akunmu, kami kirim tautan untuk membuat password baru.</p>

        @if (session('tautan_dev'))
            <div style="background:#fff7e6;border:1px dashed #e0a800;border-radius:10px;padding:10px 12px;font-size:.75rem;margin-bottom:14px;word-break:break-all">
                <b>Mode pengembangan</b> (email tidak dikirim sungguhan). Klik tautan reset:<br>
                <a href="{{ session('tautan_dev') }}" style="color:#b03a5b">{{ session('tautan_dev') }}</a>
            </div>
        @endif

        <form method="POST" action="/lupa-password" novalidate>
            @csrf

            <div class="auth-field {{ $errors->has('email') ? 'salah' : '' }}">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="Masukkan email kamu"
                       value="{{ old('email') }}" autofocus>
                @error('email')
                    <small class="pesan-salah">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="auth-btn">Kirim Tautan Reset</button>
        </form>

        <p class="auth-teks-kecil">
            <a href="/login-pelanggan" style="color:#b03a5b;font-weight:600;text-decoration:none">&larr; Kembali ke Login</a>
        </p>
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
