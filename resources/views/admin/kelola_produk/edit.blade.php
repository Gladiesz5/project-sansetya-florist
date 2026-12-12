@extends('layouts.admin')
@section('judul', 'Ubah Produk')
@section('isi')
<div class="card border-0 shadow-sm" style="max-width:640px">
    <div class="card-body">
        <form method="POST" action="/admin/produk/{{ $produk->IdProduk }}" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.kelola_produk.form')
        </form>
    </div>
</div>
@endsection
