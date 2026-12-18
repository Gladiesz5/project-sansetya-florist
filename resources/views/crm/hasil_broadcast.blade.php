@extends('layouts.admin')
@section('judul', 'Hasil Broadcast')
@section('subjudul', 'Status pengiriman promosi ke setiap pelanggan.')

@push('styles')
    @include('crm._gaya')
@endpush

@section('isi')
@php
    $total    = $broadcast->penerima->count();
    $terkirim = $broadcast->penerima->where('StatusKirim', 'Terkirim')->count();
    $gagal    = $broadcast->penerima->where('StatusKirim', 'Gagal')->count();
@endphp

<a href="/admin/crm/broadcast" class="btn btn-outline-brand btn-sm mb-3"><i class="bi bi-arrow-left"></i> Kembali ke broadcast</a>

{{-- Ringkasan --}}
<div class="row g-3 mb-3">
    <div class="col-12 col-md-4">
        <div class="kartu-ringkas">
            <div class="label">Total penerima</div>
            <div class="nilai">{{ $total }}</div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="kartu-ringkas utama">
            <div class="label">Terkirim</div>
            <div class="nilai">{{ $terkirim }}</div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="kartu-ringkas">
            <div class="label">Gagal</div>
            <div class="nilai" style="{{ $gagal > 0 ? 'color:#b3261e' : '' }}">{{ $gagal }}</div>
        </div>
    </div>
</div>

{{-- Isi broadcast --}}
<div class="kartu mb-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
        <h6 class="judul-kartu">Pesan Promosi</h6>
        <span class="info-kartu">
            {{ $broadcast->TanggalKirim->format('d M Y, H.i') }} &bull; oleh {{ $broadcast->admin->Username ?? '-' }}
        </span>
    </div>
    <div style="white-space: pre-line">{{ $broadcast->IsiPesan }}</div>
</div>

{{-- Status tiap penerima --}}
<div class="kartu">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h6 class="judul-kartu">Status Pengiriman</h6>
        @if ($gagal > 0)
            <form method="POST" action="/admin/crm/broadcast/{{ $broadcast->IdBroadcast }}/kirim-ulang">
                @csrf
                <button type="submit" class="btn btn-brand btn-sm px-3">
                    <i class="bi bi-arrow-repeat me-1"></i> Kirim Ulang yang Gagal
                </button>
            </form>
        @endif
    </div>

    <div class="tabel-crm table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th style="width:50px">No</th>
                    <th>Nama</th>
                    <th>Nomor WhatsApp</th>
                    <th>Status Kirim</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($broadcast->penerima as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td class="fw-semibold">{{ $p->pelanggan->Nama ?? '-' }}</td>
                    <td>{{ $p->pelanggan->NoWhatsapp ?? '-' }}</td>
                    <td>
                        <span class="badge-status {{ $p->StatusKirim === 'Terkirim' ? 'st-hijau' : 'st-merah' }}">{{ $p->StatusKirim }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada data penerima</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection