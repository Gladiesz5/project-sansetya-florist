@extends('layouts.admin')
@section('judul', 'Laporan Penjualan')
@section('subjudul', 'Lihat transaksi dan total penjualan berdasarkan periode.')

@section('isi')
@php
    $rupiah  = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $hariIni = now()->format('Y-m-d');
@endphp

{{-- Pilihan periode --}}
<div class="kartu mb-4">
    <h6 class="mb-3"><i class="bi bi-calendar3 text-danger me-2"></i>Pilih Periode</h6>

    <form method="GET" action="{{ route('laporan.filter') }}" class="row g-3 align-items-end">
        <div class="col-12 col-md-4">
            <label for="jenis_periode" class="form-label small text-muted mb-1">Jenis Periode</label>
            <select name="jenis_periode" id="jenis_periode" class="form-select">
                <option value="">Pilih jenis periode</option>
                <option value="mingguan" {{ $jenis_periode === 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                <option value="bulanan"  {{ $jenis_periode === 'bulanan'  ? 'selected' : '' }}>Bulanan</option>
                <option value="tahunan"  {{ $jenis_periode === 'tahunan'  ? 'selected' : '' }}>Tahunan</option>
            </select>
        </div>
        <div class="col-12 col-md-4">
            <label for="acuan_periode" class="form-label small text-muted mb-1" id="labelAcuan">Acuan Periode</label>
            <input type="text" name="acuan_periode" id="acuan_periode" class="form-control"
                   value="{{ $acuan_periode }}" autocomplete="off">
        </div>
        <div class="col-12 col-md-4">
            <button type="submit" class="btn btn-brand px-4"><i class="bi bi-search me-1"></i> Tampilkan</button>
        </div>
        <div class="col-12">
            <div class="form-text mt-0" id="petunjukAcuan">Pilih jenis periode terlebih dahulu.</div>
        </div>
    </form>
</div>

{{-- Periode tidak valid --}}
@isset($pesan_error)
    <div class="kartu text-center py-5">
        <i class="bi bi-exclamation-circle text-danger" style="font-size:2.5rem"></i>
        <p class="mt-2 mb-0 text-danger fw-semibold">{{ $pesan_error }}</p>
    </div>
@endisset

{{-- Data kosong --}}
@isset($data_kosong)
    <div class="kartu text-center py-5">
        <i class="bi bi-bar-chart text-muted" style="font-size:2.5rem"></i>
        <p class="mt-2 mb-1 fw-semibold">Data penjualan tidak ditemukan</p>
        <p class="small text-muted mb-0">Periode: {{ $label_periode }}</p>
    </div>
@endisset

{{-- Laporan --}}
@isset($transaksi)
    <div class="kartu">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h6 class="mb-0">Laporan Penjualan
                <span class="badge-status st-pink ms-2">{{ ucfirst($jenis_periode) }}</span>
            </h6>
            <span class="small text-muted">Periode: {{ $label_periode }}</span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead style="background:var(--pink-100)">
                    <tr>
                        <th style="width:50px">No</th>
                        <th>ID Pesanan</th>
                        <th>Tanggal</th>
                        <th>Nama Pelanggan</th>
                        <th class="text-end">Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($transaksi as $i => $t)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $t->IdPesanan }}</td>
                        <td>{{ \Carbon\Carbon::parse($t->Tanggal)->format('d M Y') }}</td>
                        <td>{{ $t->NamaPelanggan }}</td>
                        <td class="text-end">{{ $rupiah($t->TotalHarga) }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr style="background:var(--pink-100)">
                        <th colspan="4" class="text-end">Total Penjualan</th>
                        <th class="text-end" style="color:var(--primary)">{{ $rupiah($total_penjualan) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endisset
@endsection

@push('scripts')
<script>
    const pilihJenis = document.getElementById('jenis_periode');
    const isiAcuan   = document.getElementById('acuan_periode');
    const petunjuk   = document.getElementById('petunjukAcuan');
    const labelAcuan = document.getElementById('labelAcuan');
    const hariIni    = '{{ $hariIni }}';

    function aturAcuan(kosongkan) {
        if (kosongkan) { isiAcuan.value = ''; }

        isiAcuan.removeAttribute('min');
        isiAcuan.removeAttribute('max');

        if (pilihJenis.value === 'mingguan') {
            isiAcuan.type = 'date';
            isiAcuan.max = hariIni;
            labelAcuan.textContent = 'Tanggal Acuan';
            petunjuk.textContent = 'Laporan mencakup 7 hari dihitung dari tanggal acuan.';
        } else if (pilihJenis.value === 'bulanan') {
            isiAcuan.type = 'month';
            isiAcuan.max = hariIni.substring(0, 7);
            labelAcuan.textContent = 'Bulan dan Tahun Acuan';
            petunjuk.textContent = 'Pilih bulan dan tahun laporan.';
        } else if (pilihJenis.value === 'tahunan') {
            isiAcuan.type = 'number';
            isiAcuan.min = 2000;
            isiAcuan.max = hariIni.substring(0, 4);
            labelAcuan.textContent = 'Tahun Acuan';
            petunjuk.textContent = 'Isi tahun laporan, misalnya ' + hariIni.substring(0, 4) + '.';
        } else {
            isiAcuan.type = 'text';
            labelAcuan.textContent = 'Acuan Periode';
            petunjuk.textContent = 'Pilih jenis periode terlebih dahulu.';
        }
    }

    pilihJenis.addEventListener('change', function () { aturAcuan(true); });
    aturAcuan(false);
</script>
@endpush