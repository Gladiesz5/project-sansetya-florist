@extends('layouts.admin')
@section('judul', 'Tambah Produk')
@section('isi')
<div class="card border-0 shadow-sm" style="max-width:640px">
    <div class="card-body">
        <form method="POST" action="/admin/produk" enctype="multipart/form-data">
            @include('admin.kelola_produk._form')
        </form>
    </div>
</div>
@endsection
