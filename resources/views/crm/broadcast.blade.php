@extends('layouts.admin')
@section('judul', 'Broadcast Promosi')
@section('subjudul', 'Susun pesan promosi dan pilih pelanggan penerima.')

@push('styles')
    @include('crm._gaya')
@endpush

@section('isi')
@php
    // Penerima terpilih: dari isian sebelumnya, atau dari tombol "Kirim Promosi" di detail pelanggan
    $terpilih = collect(old('penerima', request()->filled('penerima') ? [request('penerima')] : []))
        ->map(fn ($v) => (int) $v)->all();
@endphp

<a href="/admin/crm" class="btn btn-outline-brand btn-sm mb-3"><i class="bi bi-arrow-left"></i> Kembali ke daftar pelanggan</a>

<form method="POST" action="/admin/crm/broadcast">
    @csrf
    <div class="row g-3 mb-3">
        {{-- Pesan promosi --}}
        <div class="col-12 col-xl-6">
            <div class="kartu h-100">
                <h6 class="judul-kartu mb-3"><i class="bi bi-chat-text text-danger me-2"></i>Pesan Promosi</h6>
                <textarea name="pesan" id="pesan" rows="9" maxlength="1000" class="form-control"
                          placeholder="Tulis pesan promosi untuk pelanggan">{{ old('pesan') }}</textarea>
                <div class="d-flex justify-content-between mt-2">
                    <span class="teks-pudar">Maksimal 1000 karakter</span>
                    <span class="teks-pudar"><span id="hitungPesan">0</span>/1000</span>
                </div>
            </div>
        </div>

        {{-- Penerima --}}
        <div class="col-12 col-xl-6">
            <div class="kartu h-100">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h6 class="judul-kartu"><i class="bi bi-people text-danger me-2"></i>Penerima</h6>
                    <span class="teks-pudar"><span id="hitungPenerima">0</span> dipilih</span>
                </div>

                @if ($pelanggan->isEmpty())
                    <div class="text-center text-muted py-4">Data pelanggan belum tersedia</div>
                @else
                    <label class="item-penerima mb-2 rounded-3" style="border:1px solid #f3d3e0">
                        <input type="checkbox" id="pilihSemua">
                        <span class="fw-semibold">Pilih semua pelanggan</span>
                    </label>

                    <div class="daftar-penerima">
                        @foreach ($pelanggan as $p)
                            <label class="item-penerima">
                                <input type="checkbox" class="cek-penerima" name="penerima[]" value="{{ $p->IdPelanggan }}"
                                       {{ in_array($p->IdPelanggan, $terpilih, true) ? 'checked' : '' }}>
                                <span>
                                    <span class="d-block fw-semibold">{{ $p->Nama }}</span>
                                    <span class="teks-pudar">{{ $p->NoWhatsapp }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="text-end mb-4">
        <button type="submit" class="btn btn-brand px-4" {{ $pelanggan->isEmpty() ? 'disabled' : '' }}>
            <i class="bi bi-send me-1"></i> Kirim
        </button>
    </div>
</form>

{{-- Riwayat broadcast --}}
<div class="kartu">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h6 class="judul-kartu">Riwayat Broadcast</h6>
        <span class="info-kartu">10 pengiriman terakhir</span>
    </div>

    <div class="tabel-crm table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Tanggal Kirim</th>
                    <th>Admin</th>
                    <th>Pesan</th>
                    <th class="text-center">Terkirim</th>
                    <th class="text-center">Gagal</th>
                    <th style="width:80px">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($riwayat as $b)
                <tr>
                    <td>{{ $b->TanggalKirim->format('d M Y, H.i') }}</td>
                    <td>{{ $b->admin->Username ?? '-' }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($b->IsiPesan, 60) }}</td>
                    <td class="text-center"><span class="badge-status st-hijau">{{ $b->terkirim_count }}</span></td>
                    <td class="text-center">
                        <span class="badge-status {{ $b->gagal_count > 0 ? 'st-merah' : 'st-abu' }}">{{ $b->gagal_count }}</span>
                    </td>
                    <td>
                        <a href="/admin/crm/broadcast/{{ $b->IdBroadcast }}" class="btn btn-sm st-pink border-0" title="Lihat hasil">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada broadcast</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const kotakPesan   = document.getElementById('pesan');
    const hitungPesan  = document.getElementById('hitungPesan');
    const cekPenerima  = document.querySelectorAll('.cek-penerima');
    const pilihSemua   = document.getElementById('pilihSemua');
    const hitungPener  = document.getElementById('hitungPenerima');

    function hitungKarakter() { hitungPesan.textContent = kotakPesan.value.length; }

    function hitungTerpilih() {
        const n = document.querySelectorAll('.cek-penerima:checked').length;
        hitungPener.textContent = n;
        if (pilihSemua) { pilihSemua.checked = cekPenerima.length > 0 && n === cekPenerima.length; }
    }

    kotakPesan.addEventListener('input', hitungKarakter);
    cekPenerima.forEach(function (c) { c.addEventListener('change', hitungTerpilih); });
    if (pilihSemua) {
        pilihSemua.addEventListener('change', function () {
            cekPenerima.forEach(function (c) { c.checked = pilihSemua.checked; });
            hitungTerpilih();
        });
    }

    hitungKarakter();
    hitungTerpilih();
</script>
@endpush