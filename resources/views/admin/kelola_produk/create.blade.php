@extends('layouts.admin')
@section('judul', 'Tambah Produk')
@section('subjudul', 'Lengkapi informasi untuk menambahkan koleksi bunga baru.')
@section('isi')
<div class="mb-3 small"><a href="/admin/produk" class="text-decoration-none text-danger">&larr; Kelola Produk</a> / Tambah Produk</div>
<div class="kartu p-4">
    <h6 class="mb-1">Informasi Produk</h6>
    <p class="small text-muted mb-4">Isi detail produk dengan lengkap agar mudah ditemukan pelanggan.</p>
    <form method="POST" action="/admin/produk" enctype="multipart/form-data">
        @include('admin.kelola_produk.form')
    </form>
</div>
@endsection
