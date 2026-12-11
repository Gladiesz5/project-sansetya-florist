@extends('layouts.admin')

@section('content')
<style>
    .dash-title { font-size: 1.5rem; font-weight: 700; margin-bottom: .25rem; }
    .dash-sub   { color: #6b7280; margin-bottom: 1.5rem; }
    .cards      { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
    .card       { background: #fff; border-radius: 14px; padding: 1.25rem; box-shadow: 0 1px 4px rgba(0,0,0,.08); border-left: 5px solid #e11d74; }
    .card.green { border-left-color: #16a34a; }
    .card.amber { border-left-color: #f59e0b; }
    .card.blue  { border-left-color: #2563eb; }
    .card .label { color: #6b7280; font-size: .85rem; }
    .card .value { font-size: 2rem; font-weight: 700; margin-top: .25rem; }
    .panel      { background: #fff; border-radius: 14px; padding: 1.25rem; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
    .panel h3   { margin: 0 0 1rem; font-size: 1.1rem; }
    .panel table { width: 100%; border-collapse: collapse; }
    .panel th, .panel td { text-align: left; padding: .6rem .5rem; border-bottom: 1px solid #f1f1f1; font-size: .92rem; }
    .quick      { display: flex; gap: .75rem; flex-wrap: wrap; margin-bottom: 2rem; }
    .quick a    { background: #e11d74; color: #fff; padding: .6rem 1rem; border-radius: 10px; text-decoration: none; font-size: .9rem; }
    .quick a:hover { opacity: .9; }
</style>

<div class="dash-title">Dashboard Admin</div>
<div class="dash-sub">Ringkasan toko Sansetya Florist</div>
<div class="dash-sub">Halo, {{ $admin->Username ?? 'Admin' }} 👋</div>

<div class="cards">
    <div class="card">
        <div class="label">Total Produk</div>
        <div class="value">{{ $totalProduk }}</div>
    </div>
    <div class="card green">
        <div class="label">Total Pesanan</div>
        <div class="value">{{ $totalPesanan }}</div>
    </div>
    <div class="card amber">
        <div class="label">Menunggu Pembayaran</div>
        <div class="value">{{ $pesananBaru }}</div>
    </div>
    <div class="card blue">
        <div class="label">Total Pelanggan</div>
        <div class="value">{{ $totalPelanggan }}</div>
    </div>
</div>

<div class="quick">
    <a href="/admin/produk">Kelola Produk</a>
    {{-- aktifkan kalau route-nya sudah ada --}}
    {{-- <a href="/admin/pesanan">Kelola Pesanan</a> --}}
    {{-- <a href="/admin/laporan">Laporan Penjualan</a> --}}
</div>

<div class="panel">
    <h3>Produk Terbaru</h3>
    <table>
        <thead>
            <tr><th>Nama</th><th>Harga</th></tr>
        </thead>
        <tbody>
        @forelse ($produkTerbaru as $p)
            <tr>
                <td>{{ $p->Nama ?? $p->nama ?? $p->NamaProduk ?? '-' }}</td>
                <td>Rp {{ number_format($p->Harga ?? $p->harga ?? 0, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="2">Belum ada produk.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection