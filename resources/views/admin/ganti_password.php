@extends('layouts.admin')
@section('judul', 'Ganti Password')
@section('isi')
<div class="card" style="max-width:480px">
    <div class="card-body">
        <h5 class="mb-3">Ganti Password</h5>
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
            <div class="mb-3">
                <label class="form-label">Konfirmasi Password Baru</label>
                <input type="password" name="konfirmasi_password" class="form-control">
            </div>
            <button class="btn text-white" style="background:#b03a5b">Simpan</button>
            <a href="/admin/produk" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection