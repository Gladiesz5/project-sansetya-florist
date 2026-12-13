@extends('layouts.admin')
@section('judul', 'Akun')
@section('subjudul', 'Ganti password akun admin.')
@section('isi')
<div class="kartu p-4" style="max-width:520px">
    <h6 class="mb-3">Ganti Password</h6>
    <form method="POST" action="/admin/ganti-password">
        @csrf
        <div class="mb-3">
            <label class="form-label">Password Lama</label>
            <input type="password" name="password_lama" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Password Baru</label>
            <input type="password" name="password_baru" class="form-control">
            <div class="form-text">Minimal 8 karakter, mengandung huruf dan angka.</div>
        </div>
        <div class="mb-4">
            <label class="form-label">Konfirmasi Password Baru</label>
            <input type="password" name="konfirmasi_password" class="form-control">
        </div>
        <button class="btn btn-brand px-4">Simpan</button>
        <a href="/admin/dashboard" class="btn btn-outline-brand px-4">Batal</a>
    </form>
</div>
@endsection
