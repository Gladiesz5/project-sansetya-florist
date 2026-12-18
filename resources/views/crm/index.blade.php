@extends('layouts.admin')
@section('judul', 'CRM Pelanggan')
@section('subjudul', 'Lihat data pelanggan dan kirim promosi melalui WhatsApp.')

@push('styles')
    @include('crm._gaya')
@endpush

@section('isi')
<div class="kartu">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h6 class="judul-kartu">Daftar Pelanggan
            <span class="badge-status st-pink ms-2">{{ $pelanggan->total() }} pelanggan</span>
        </h6>
        <a href="/admin/crm/broadcast" class="btn btn-brand btn-sm px-3">
            <i class="bi bi-megaphone me-1"></i> Broadcast Promosi
        </a>
    </div>

    <div class="tabel-crm table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th style="width:50px">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Nomor WhatsApp</th>
                    <th style="width:90px">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($pelanggan as $i => $p)
                <tr>
                    <td>{{ $pelanggan->firstItem() + $i }}</td>
                    <td class="fw-semibold">{{ $p->Nama }}</td>
                    <td>{{ $p->Email }}</td>
                    <td>{{ $p->NoWhatsapp }}</td>
                    <td>
                        <a href="/admin/crm/pelanggan/{{ $p->IdPelanggan }}" class="btn btn-sm st-pink border-0" title="Lihat detail">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-5">Data pelanggan belum tersedia</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
        <small class="text-muted">
            @if ($pelanggan->total() > 0)
                Menampilkan {{ $pelanggan->firstItem() }}-{{ $pelanggan->lastItem() }} dari {{ $pelanggan->total() }} pelanggan
            @endif
        </small>
        {{ $pelanggan->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection