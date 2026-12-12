@extends('layouts.admin')
@section('judul', 'Dashboard')
@section('isi')

<div class="mb-4">
    <h4 class="mb-1">Halo, {{ $admin->Username ?? 'Admin' }} 👋</h4>
    <p class="text-muted mb-0">Ringkasan toko Sansetya Florist.</p>
</div>

<div class="row g-3 mb-4">
    @foreach ([
        ['Total Produk', $totalProduk, '#b03a5b'],
        ['Total Pesanan', $totalPesanan, '#16a34a'],
        ['Menunggu Pembayaran', $pesananBaru, '#f59e0b'],
        ['Total Pelanggan', $totalPelanggan, '#2563eb'],
    ] as [$label, $nilai, $warna])
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 border-0 shadow-sm" style="border-left:5px solid {{ $warna }} !important">
                <div class="card-body">
                    <div class="text-muted small">{{ $label }}</div>
                    <div class="fs-2 fw-bold">{{ $nilai }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="mb-4">
    <a href="/admin/produk" class="btn btn-brand">Kelola Produk</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h6 class="mb-3">Produk Terbaru</h6>
        <table class="table mb-0">
            <thead><tr><th>Nama</th><th>Harga</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($produkTerbaru as $p)
                <tr>
                    <td>{{ $p->NamaProduk }}</td>
                    <td>Rp {{ number_format($p->Harga, 0, ',', '.') }}</td>
                    <td>{{ $p->StatusKetersediaan }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-muted">Belum ada produk.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
