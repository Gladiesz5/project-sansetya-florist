@extends('layouts.pelanggan')

@section('judul', 'Riwayat Pesanan')

@push('styles')
<style>
    .halaman-riwayat { max-width: 1100px; margin: 0 auto; padding: 35px 20px 65px; color: #38252d; }
    .label-halaman { color: #b03a5b; font-size: 11px; font-weight: 600; letter-spacing: 1.5px; margin-bottom: 8px; }
    .judul-halaman { font-size: 32px; font-weight: 700; margin-bottom: 5px; }
    .deskripsi-halaman { font-size: 14px; color: #8a7780; margin-bottom: 24px; }
    .card-pesanan {
        background: #fff; border: 1px solid #f1dce4; border-radius: 14px;
        padding: 18px 20px; margin-bottom: 12px; transition: .2s;
        display: block; text-decoration: none; color: #4b303b;
    }
    .card-pesanan:hover { border-color: #e83e80; color: #4b303b; }
    .nomor-pesanan { font-size: 15px; font-weight: 700; }
    .teks-pudar { font-size: 13px; color: #8a6a78; }
    .total-pesanan { font-size: 15px; font-weight: 600; color: #b01453; }
    .badge-status { border-radius: 20px; padding: .3rem .8rem; font-weight: 600; font-size: 12px; white-space: nowrap; }
    .st-hijau { background: #dff5e7; color: #1f8a4c; }
    .st-pink { background: #fbd9e6; color: #a8174f; }
    .st-kuning { background: #fff1d6; color: #b07400; }
    .st-merah { background: #fde0e0; color: #b3261e; }
    .st-abu { background: #ececf1; color: #6b6b7b; }
</style>
@endpush

@section('isi')
@php $label = \App\Models\Pesanan::labelStatus(); @endphp

<div class="halaman-riwayat">

<div class="baris-kembali">
    @include('partials.tombol_kembali', ['url' => url('/'), 'teks' => 'Kembali'])
    <div class="label-halaman">PESANAN SAYA</div>
</div>
<h1 class="judul-halaman">Riwayat Pesanan</h1>
<p class="deskripsi-halaman">Pantau pesanan Anda dan lihat status terbarunya.</p>

@forelse ($pesanan as $p)
    @php [$teks, $kelas] = $label[$p->StatusPesanan] ?? [$p->StatusPesanan, 'st-abu']; @endphp
    <a href="/riwayat-pesanan/{{ $p->IdPesanan }}" class="card-pesanan">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <div class="nomor-pesanan">{{ $p->NomorPesanan }}</div>
                <div class="teks-pudar">{{ $p->Tanggal->format('d M Y, H.i') }}</div>
            </div>
            <span class="badge-status {{ $kelas }}">{{ $teks }}</span>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <span class="teks-pudar">Total Harga</span>
            @if ($p->totalTampil() === 'Belum ditentukan')
                <span class="teks-pudar fst-italic">Belum ditentukan</span>
            @else
                <span class="total-pesanan">{{ $p->totalTampil() }}</span>
            @endif
        </div>
    </a>
@empty
    <div class="text-center py-5">
        <i class="bi bi-bag" style="font-size:3rem;color:#d9a9bd"></i>
        <p class="mt-3 mb-3">Belum ada riwayat pesanan</p>
        <a href="{{ route('katalog.index') }}" class="btn btn-pink px-4">Lihat Katalog</a>
    </div>
@endforelse

@if ($pesanan->hasPages())
    <div class="d-flex justify-content-center mt-3">
        {{ $pesanan->links('pagination::bootstrap-5') }}
    </div>
@endif

</div>
@endsection