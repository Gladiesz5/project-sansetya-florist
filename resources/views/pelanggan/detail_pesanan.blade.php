@extends('layouts.pelanggan')

@section('judul', 'Detail Pesanan')

@push('styles')
<style>
    .judul-halaman { font-size: 26px; font-weight: 600; color: #4b303b; }
    .kartu-detail {
        background: #fff; border: 1px solid #f1dce4; border-radius: 14px;
        padding: 20px; margin-bottom: 14px;
    }
    .kartu-detail h6 { font-weight: 700; color: #4b303b; margin-bottom: 14px; }
    .teks-pudar { font-size: 13px; color: #8a6a78; }
    .total-pesanan { font-size: 22px; font-weight: 700; color: #b01453; }
    .foto-produk { width: 64px; height: 64px; object-fit: cover; border-radius: 10px; }
    .placeholder-produk {
        width: 64px; height: 64px; background: #f8dfe9; border-radius: 10px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center; color: #b88a9c; font-size: 28px;
    }
    .badge-status { border-radius: 20px; padding: .3rem .8rem; font-weight: 600; font-size: 12px; white-space: nowrap; }
    .st-hijau { background: #dff5e7; color: #1f8a4c; }
    .st-pink { background: #fbd9e6; color: #a8174f; }
    .st-kuning { background: #fff1d6; color: #b07400; }
    .st-merah { background: #fde0e0; color: #b3261e; }
    .st-abu { background: #ececf1; color: #6b6b7b; }
    .tombol-riwayat { background: #fdeef3; border: 1px solid #f3d6e1; color: #b03a5b; border-radius: 20px; padding: .35rem .9rem; font-weight: 600; }
    .tombol-riwayat:hover, .tombol-riwayat:active { background: #b03a5b !important; border-color: #b03a5b !important; color: #fff !important; }
</style>
@endpush

@section('isi')
@php
    $label   = \App\Models\Pesanan::labelStatus();
    $rupiah  = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
    $p       = $pesanan;
    $co      = $p->customOrder;
    $bayar   = $p->pembayaran->sortByDesc('IdPembayaran')->first();
    $ambil   = $p->MetodePenerimaan === 'Self Pick Up';
    [$teksStatus, $kelasStatus] = $label[$p->StatusPesanan] ?? [$p->StatusPesanan, 'st-abu'];

    $statusBayar = $bayar ? $bayar->labelStatus() : 'Belum dibayar';
    $kelasBayar  = ['Berhasil' => 'st-hijau', 'Menunggu' => 'st-kuning', 'Gagal' => 'st-merah', 'Kadaluwarsa' => 'st-merah'][$statusBayar] ?? 'st-abu';
@endphp

<div class="baris-kembali">
    <a href="{{ url('/riwayat-pesanan') }}" class="btn btn-sm mb-3 tombol-riwayat"
       onclick="if (document.referrer.split('?')[0] === this.href) { event.preventDefault(); history.back(); }">
        <i class="bi bi-arrow-left"></i> Kembali ke riwayat
    </a>
</div>

{{-- Ringkasan: nomor, status pesanan, total, tombol Bayar --}}
<div class="kartu-detail">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
        <div>
            <div class="judul-halaman" style="font-size:20px">{{ $p->NomorPesanan }}</div>
            <div class="teks-pudar">{{ $p->Tanggal->format('d M Y, H.i') }}</div>
        </div>
        <div class="d-flex gap-2">
            <span class="badge-status {{ $p->JenisPesanan === 'Custom' ? 'st-pink' : 'st-abu' }}">{{ $p->JenisPesanan }}</span>
            <span class="badge-status {{ $kelasStatus }}">{{ $teksStatus }}</span>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3">
        <div>
            <div class="teks-pudar">Total Harga</div>
            @if ($p->totalTampil() === 'Belum ditentukan')
                <div class="teks-pudar fst-italic">Belum ditentukan</div>
            @else
                <div class="total-pesanan">{{ $p->totalTampil() }}</div>
            @endif
        </div>

        @if ($p->StatusPesanan === 'MenungguPembayaran')
            <form action="{{ route('pembayaran.bayar', $p->IdPesanan) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-pink px-4">
                    Bayar
                </button>
            </form>
        @endif
    </div>
</div>

{{-- Produk (pesanan dari katalog) --}}
@if ($p->JenisPesanan !== 'Custom')
    <div class="kartu-detail">
        <h6>Produk Dipesan</h6>
        @forelse ($p->detailPesanan as $d)
            <div class="d-flex align-items-center gap-3 {{ $loop->last ? '' : 'mb-3 pb-3 border-bottom' }}">
                @if ($d->produk && $d->produk->Gambar && file_exists(public_path('images/produk/' . $d->produk->Gambar)))
                    <img src="{{ asset('images/produk/' . $d->produk->Gambar) }}" alt="" class="foto-produk">
                @else
                    <div class="placeholder-produk"><i class="bi bi-flower1"></i></div>
                @endif
                <div class="flex-grow-1">
                    <div class="fw-semibold">{{ $d->produk->NamaProduk ?? '-' }}</div>
                    <div class="teks-pudar">{{ $rupiah($d->HargaSatuan) }} x {{ $d->Jumlah }}</div>
                </div>
                <div class="fw-semibold">{{ $rupiah($d->HargaSatuan * $d->Jumlah) }}</div>
            </div>
        @empty
            <div class="teks-pudar">Tidak ada produk</div>
        @endforelse
    </div>
@endif

{{-- Custom order (hanya untuk pesanan custom) --}}
@if ($p->JenisPesanan === 'Custom' && $co)
    <div class="kartu-detail">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0">Custom Order</h6>
            <span class="badge-status {{ ['Menunggu' => 'st-kuning', 'Disetujui' => 'st-hijau', 'Ditolak' => 'st-merah'][$co->StatusCustom] ?? 'st-abu' }}">
                {{ $co->StatusCustom }}
            </span>
        </div>

        <div class="mb-3">
            <div class="teks-pudar">Deskripsi Rangkaian</div>
            <div>{{ $co->DeskripsiRangkaian }}</div>
        </div>
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <div class="teks-pudar">Warna</div>
                <div>{{ $co->Warna ?: '-' }}</div>
            </div>
            <div class="col-12 col-md-6">
                <div class="teks-pudar">Ucapan Khusus</div>
                <div>{{ $co->Ucapan ?: '-' }}</div>
            </div>
        </div>

        @if ($co->StatusCustom === 'Ditolak')
            <div class="alert alert-danger mt-3 mb-0">
                <strong>Alasan penolakan:</strong> {{ $co->AlasanPenolakan }}
            </div>
        @endif
    </div>
@endif

{{-- Informasi penerimaan --}}
<div class="kartu-detail">
    <h6>Informasi {{ $ambil ? 'Pengambilan' : 'Pengiriman' }}</h6>
    <div class="row g-3">
        <div class="col-12 col-md-6">
            <div class="teks-pudar">Metode Penerimaan</div>
            <div>{{ $p->MetodePenerimaan }}</div>
        </div>
        <div class="col-12 col-md-6">
            <div class="teks-pudar">{{ $ambil ? 'Tanggal dan Jam Pengambilan' : 'Tanggal dan Jam Pengiriman' }}</div>
            <div>{{ \Carbon\Carbon::parse($p->TanggalPenerimaan)->format('d M Y') }}, {{ substr($p->JamPenerimaan, 0, 5) }}</div>
        </div>
        <div class="col-12 col-md-6">
            <div class="teks-pudar">{{ $ambil ? 'Nama Pengambil' : 'Nama Penerima' }}</div>
            <div>{{ $p->NamaPenerima }}</div>
        </div>
        <div class="col-12 col-md-6">
            <div class="teks-pudar">{{ $ambil ? 'Nomor Telepon' : 'Nomor Telepon Penerima' }}</div>
            <div>{{ $p->NoTeleponPenerima }}</div>
        </div>
        @unless ($ambil)
            <div class="col-12">
                <div class="teks-pudar">Alamat Pengiriman</div>
                <div>{{ $p->AlamatPengiriman }}</div>
            </div>
        @endunless
    </div>

    @unless ($ambil)
        <div class="teks-pudar mt-3">
            <i class="bi bi-info-circle"></i> Ongkos kirim dibahas dengan admin melalui WhatsApp dan dibayar di luar website.
        </div>
    @endunless
</div>

{{-- Status pembayaran --}}
<div class="kartu-detail">
    <h6>Status Pembayaran</h6>
    <span class="badge-status {{ $kelasBayar }}">{{ $statusBayar }}</span>
    @if ($p->StatusPesanan === 'MenungguPembayaran' && in_array($statusBayar, ['Gagal', 'Kadaluwarsa']))
        <div class="alert alert-danger mt-3 mb-0">Pembayaran gagal atau kadaluwarsa, silakan ulangi pembayaran</div>
    @endif
</div>
@endsection