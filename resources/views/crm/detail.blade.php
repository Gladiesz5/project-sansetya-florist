@extends('layouts.admin')
@section('judul', 'Detail Pelanggan')
@section('subjudul', 'Data pelanggan dan riwayat pesanannya.')

@push('styles')
    @include('crm._gaya')
@endpush

@section('isi')
@php $label = \App\Models\Pesanan::labelStatus(); @endphp

<a href="/admin/crm" class="btn btn-outline-brand btn-sm mb-3"><i class="bi bi-arrow-left"></i> Kembali ke daftar</a>

{{-- Data pelanggan --}}
<div class="kartu mb-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="avatar-besar">{{ strtoupper(substr($pelanggan->Nama, 0, 1)) }}</div>
            <div>
                <div class="fs-5 fw-semibold">{{ $pelanggan->Nama }}</div>
                <div class="teks-pudar"><i class="bi bi-envelope me-1"></i>{{ $pelanggan->Email }}</div>
                <div class="teks-pudar"><i class="bi bi-whatsapp me-1"></i>{{ $pelanggan->NoWhatsapp }}</div>
            </div>
        </div>
        <a href="/admin/crm/broadcast?penerima={{ $pelanggan->IdPelanggan }}" class="btn btn-brand btn-sm px-3">
            <i class="bi bi-megaphone me-1"></i> Kirim Promosi
        </a>
    </div>
</div>

{{-- Riwayat pesanan --}}
<div class="kartu">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h6 class="judul-kartu">Riwayat Pesanan</h6>
        <span class="info-kartu">{{ $pelanggan->pesanan->count() }} pesanan</span>
    </div>

    <div class="tabel-crm table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Nomor Pesanan</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th style="width:80px">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($pelanggan->pesanan as $p)
                @php [$teks, $kelas] = $label[$p->StatusPesanan] ?? [$p->StatusPesanan, 'st-abu']; @endphp
                <tr>
                    <td class="fw-semibold">{{ $p->NomorPesanan }}</td>
                    <td>{{ $p->Tanggal->format('d M Y, H.i') }}</td>
                    <td>
                        <span class="badge-status {{ $p->JenisPesanan === 'Custom' ? 'st-pink' : 'st-abu' }}">{{ $p->JenisPesanan }}</span>
                    </td>
                    <td>
                        @if ($p->totalTampil() === 'Belum ditentukan')
                            <span class="text-muted fst-italic">Belum ditentukan</span>
                        @else
                            {{ $p->totalTampil() }}
                        @endif
                    </td>
                    <td><span class="badge-status {{ $kelas }}">{{ $teks }}</span></td>
                    <td>
                        <a href="/admin/pesanan/{{ $p->IdPesanan }}" class="btn btn-sm st-pink border-0" title="Lihat detail pesanan">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Pelanggan ini belum memiliki pesanan</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection