@extends('layouts.admin')
@section('judul', 'Akun')
@section('subjudul', 'Ganti password akun admin.')

@push('styles')
<style>
    .kartu-akun { max-width: 560px; margin: 1.5rem auto 0; padding: 2rem 2.25rem; }
    .kepala-akun { text-align: center; margin-bottom: 1.75rem; }
    .kepala-akun .ikon-bulat {
        width: 56px; height: 56px; border-radius: 50%; margin: 0 auto .9rem;
        background: var(--pink-100); color: var(--primary);
        display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
    }
    .kepala-akun h6 { font-size: 1.15rem; font-weight: 600; margin: 0 0 .25rem; }
    .kepala-akun .ket { font-size: .82rem; color: var(--teks-pudar); }
    .form-akun .form-label { font-size: .85rem; font-weight: 500; margin-bottom: .35rem; }
    .form-akun .form-control {
        border: 1px solid #f0cfdb; border-radius: 12px; height: 46px; font-size: .9rem; padding: 0 1rem;
    }
    .form-akun .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 .15rem rgba(168,23,79,.12); }
    .form-akun .form-text { font-size: .75rem; color: var(--teks-pudar); }
    .btn-ubah {
        width: 100%; background: var(--primary); color: #fff; border: 0; border-radius: 999px;
        height: 44px; font-size: .92rem; font-weight: 600;
    }
    .btn-ubah:hover { background: var(--primary-dark); color: #fff; }
</style>
@endpush

@section('isi')
<div class="kartu kartu-akun">
    <div class="kepala-akun">
        <div class="ikon-bulat"><i class="bi bi-key"></i></div>
        <h6>Ganti Password</h6>
        <div class="ket">Isi password lama, password baru, dan konfirmasi password baru.</div>
    </div>

    <form method="POST" action="/admin/ganti-password" class="form-akun">
        @csrf
        <div class="mb-3">
            <label class="form-label">Password Lama</label>
            <input type="password" name="password_lama" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Password Baru</label>
            <input type="password" name="password_baru" class="form-control">
            <div class="form-text">Minimal 8 karakter, mengandung huruf dan angka, dan tidak boleh sama dengan password lama.</div>
        </div>
        <div class="mb-4">
            <label class="form-label">Konfirmasi Password Baru</label>
            <input type="password" name="konfirmasi_password" class="form-control">
        </div>
        <button type="submit" class="btn-ubah">Ubah</button>
    </form>
</div>
@endsection