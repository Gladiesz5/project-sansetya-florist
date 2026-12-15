@extends('layouts.admin')
@section('judul', 'Hi, ' . ($admin->Username ?? 'Admin') . '!')
@section('subjudul', 'Selamat datang di dashboard Sansetya Florist ✨')

@php
    $labelStatus = [
        'MenungguPersetujuanAdmin' => ['Menunggu Persetujuan', 'st-kuning'],
        'MenungguPembayaran'       => ['Menunggu Pembayaran', 'st-kuning'],
        'Dibatalkan'               => ['Dibatalkan', 'st-abu'],
        'Dibayar'                  => ['Dibayar', 'st-hijau'],
        'Diproses'                 => ['Diproses', 'st-pink'],
        'Dikirim'                  => ['Dikirim', 'st-kuning'],
        'Selesai'                  => ['Selesai', 'st-hijau'],
    ];
    $rupiah = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $panah = function ($p) {
        if ($p === null) return '<span class="text-muted">-</span>';
        $naik = $p >= 0;
        return '<span class="' . ($naik ? 'text-success' : 'text-danger') . '"><i class="bi bi-arrow-' . ($naik ? 'up' : 'down') . '"></i> ' . abs($p) . '%</span>';
    };
@endphp

@section('isi')

{{-- Kartu ringkasan --}}
<div class="row g-3 mb-4">
    @foreach ([
        ['bi-cart-fill',   'Total Penjualan', $rupiah($totalPenjualan)],
        ['bi-bag',         'Total Pesanan',   $totalPesanan],
        ['bi-box-seam',    'Total Produk',    $totalProduk],
        ['bi-people-fill', 'Total Pelanggan', $totalPelanggan],
    ] as [$ikon, $label, $nilai])
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kartu d-flex align-items-center gap-3 h-100">
                <div class="ikon-bulat"><i class="bi {{ $ikon }}"></i></div>
                <div>
                    <div class="small text-muted">{{ $label }}</div>
                    <div class="fs-4 fw-bold">{{ $nilai }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    {{-- Grafik penjualan --}}
    <div class="col-12 col-xl-8">
        <div class="kartu h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0"><i class="bi bi-bar-chart text-danger me-2"></i>Grafik Penjualan</h6>
                <span class="badge-status st-pink">7 Hari Terakhir</span>
            </div>
            <canvas id="grafikPenjualan" height="110"></canvas>
        </div>
    </div>

    {{-- Pesanan terbaru --}}
    <div class="col-12 col-xl-4">
        <div class="kartu h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0"><i class="bi bi-bag text-danger me-2"></i>Pesanan Terbaru</h6>
            </div>
            @forelse ($pesananTerbaru as $ps)
                @php [$teks, $kelas] = $labelStatus[$ps->StatusPesanan] ?? [$ps->StatusPesanan, 'st-abu']; @endphp
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="ikon-bulat"><i class="bi bi-flower1"></i></div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $ps->NomorPesanan }}</div>
                        <div class="small text-muted">{{ \Carbon\Carbon::parse($ps->Tanggal)->format('d M, H.i') }}</div>
                    </div>
                    <span class="badge-status {{ $kelas }}">{{ $teks }}</span>
                </div>
            @empty
                <p class="text-muted mb-0">Belum ada pesanan.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Kelola cepat --}}
    <div class="col-12 col-xl-5">
        <div class="kartu h-100">
            <h6 class="mb-3"><i class="bi bi-lightning-charge text-danger me-2"></i>Kelola Cepat</h6>
            <div class="row g-2">
                <div class="col-4">
                    <a href="/admin/produk" class="d-block text-decoration-none p-3 rounded-3" style="background:var(--pink-200);color:var(--teks)">
                        <i class="bi bi-box-seam fs-5 text-danger"></i>
                        <div class="small mt-2">Kelola Produk <i class="bi bi-arrow-right"></i></div>
                    </a>
                </div>
                <div class="col-4">
                    <a href="/admin/pesanan" class="d-block text-decoration-none p-3 rounded-3" style="background:var(--pink-200);color:var(--teks)">
                        <i class="bi bi-bag fs-5 text-danger"></i>
                        <div class="small mt-2">Kelola Pesanan <i class="bi bi-arrow-right"></i></div>
                    </a>
                </div>
                <div class="col-4">
                    <a href="/admin/laporan-penjualan" class="d-block text-decoration-none p-3 rounded-3" style="background:var(--pink-200);color:var(--teks)">
                        <i class="bi bi-bar-chart fs-5 text-danger"></i>
                        <div class="small mt-2">Lihat Laporan <i class="bi bi-arrow-right"></i></div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Ringkasan laporan --}}
    <div class="col-12 col-xl-7">
        <div class="kartu h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0"><i class="bi bi-file-earmark-text text-danger me-2"></i>Ringkasan Laporan</h6>
                <span class="badge-status st-pink">Bulan Ini</span>
            </div>
            <div class="row text-center text-md-start">
                <div class="col-4">
                    <div class="small text-muted">Total Pendapatan</div>
                    <div class="fw-bold">{{ $rupiah($bulanIni['pendapatan']) }}</div>
                    <div class="small">{!! $panah($persenPendapatan) !!}</div>
                </div>
                <div class="col-4">
                    <div class="small text-muted">Total Pesanan</div>
                    <div class="fw-bold">{{ $bulanIni['jumlah'] }}</div>
                    <div class="small">{!! $panah($persenPesanan) !!}</div>
                </div>
                <div class="col-4">
                    <div class="small text-muted">Rata-rata Order</div>
                    <div class="fw-bold">{{ $rupiah($bulanIni['rata']) }}</div>
                    <div class="small">{!! $panah($persenRata) !!}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('grafikPenjualan'), {
        type: 'line',
        data: {
            labels: @json($labelGrafik),
            datasets: [{
                data: @json($dataGrafik),
                borderColor: '#d6336c', backgroundColor: 'rgba(214,51,108,.08)',
                fill: true, tension: .35, pointBackgroundColor: '#a8174f', pointRadius: 4
            }]
        },
        options: {
            plugins: { legend: { display: false }, tooltip: { callbacks: {
                label: c => 'Rp ' + Number(c.parsed.y).toLocaleString('id-ID')
            } } },
            scales: { y: { beginAtZero: true, ticks: {
                callback: v => v >= 1000000 ? (v / 1000000) + ' jt' : Number(v).toLocaleString('id-ID')
            } } }
        }
    });
</script>
@endpush
