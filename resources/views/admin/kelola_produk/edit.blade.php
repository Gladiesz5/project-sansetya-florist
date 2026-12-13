@extends('layouts.admin')
@section('judul', 'Edit Produk')
@section('subjudul', 'Perbarui informasi dan ketersediaan produk toko Anda.')
@section('isi')
<div class="mb-3 small"><a href="/admin/produk" class="text-decoration-none text-danger">&larr; Kelola Produk</a> / Edit Produk</div>
<div class="kartu p-4">
    <h6 class="mb-1">Informasi Produk</h6>
    <p class="small text-muted mb-4">Perbarui detail {{ $produk->NamaProduk }}, lalu simpan perubahan Anda.</p>
    <form method="POST" action="/admin/produk/{{ $produk->IdProduk }}" enctype="multipart/form-data">
        @method('PUT')
        @include('admin.kelola_produk.form')
    </form>
</div>
@endsection
