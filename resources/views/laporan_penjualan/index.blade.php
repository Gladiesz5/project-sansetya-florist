@extends('layouts.admin')
@section('judul', 'Laporan Penjualan')
@section('subjudul', 'Lihat transaksi dan total penjualan berdasarkan periode.')

@push('styles')
<style>
    /* Bar pilihan periode */
    .bar-filter {
        background: #fff; border: 1px solid #f9e1ea; border-radius: 16px;
        padding: .75rem 1rem; box-shadow: 0 2px 10px rgba(168, 23, 79, .07);
        display: flex; flex-wrap: wrap; align-items: center; gap: .6rem;
    }
    .bar-filter .pil {
        border: 1px solid #f0cfdb; border-radius: 999px; background: #fff;
        padding: .45rem 1.1rem; font-size: .85rem; color: var(--teks);
        width: auto; min-width: 190px; height: 38px;
    }
    .bar-filter .pil:focus { border-color: var(--primary); box-shadow: 0 0 0 .15rem rgba(168,23,79,.12); outline: 0; }
    .bar-filter select.pil { padding-right: 2.2rem; }
    .btn-tampilkan {
        background: var(--primary); color: #fff; border: 0; border-radius: 999px;
        padding: 0 1.4rem; height: 38px; font-size: .85rem; font-weight: 600;
    }
    .btn-tampilkan:hover { background: var(--primary-dark); color: #fff; }
    .hint-filter { font-size: .78rem; color: var(--teks-pudar); margin-left: .25rem; }

    /* Kartu total penjualan */
    .kartu-ringkas {
        background: var(--pink-100); border: 1px solid #f3c5d6; border-radius: 16px;
        padding: 1rem 1.25rem; box-shadow: 0 2px 10px rgba(168, 23, 79, .07);
    }
    .kartu-ringkas .label { font-size: .8rem; color: var(--teks-pudar); }
    .kartu-ringkas .nilai { font-size: 1.9rem; font-weight: 700; line-height: 1.2; margin: .15rem 0; color: #b01453; }
    .kartu-ringkas .ket { font-size: .72rem; color: var(--teks-pudar); }
    .kartu-ringkas.kartu-biasa { background: #fff; border-color: #f9e1ea; height: 100%; }
    .kartu-ringkas.kartu-biasa .nilai { color: var(--teks); }
    .kartu-ringkas .nilai.nilai-kecil { font-size: 1.1rem; line-height: 1.5; margin: .5rem 0 .35rem; }

    /* Tabel laporan */
    .judul-kartu { font-size: 1.1rem; font-weight: 600; margin: 0; }
    .info-kartu { font-size: .78rem; color: var(--teks-pudar); }
    .tabel-rincian { border: 1px solid #f3d3e0; border-radius: 14px; overflow: hidden; }
    .tabel-rincian table { margin: 0; }
    .tabel-rincian thead th {
        background: #fff; font-size: .78rem; font-weight: 500; color: var(--teks-pudar);
        border-bottom: 1px solid #f3d3e0; padding: .7rem 1rem;
    }
    .tabel-rincian tbody td { font-size: .85rem; padding: .7rem 1rem; border-bottom: 1px solid #f7e3ec; }
    .tabel-rincian tbody tr:last-child td { border-bottom: 0; }
    .tabel-rincian tfoot th {
        background: var(--pink-100); font-size: .85rem; font-weight: 700; padding: .75rem 1rem;
        border-top: 1px solid #f3d3e0; border-bottom: 0;
    }
    .catatan-tabel { font-size: .72rem; color: var(--teks-pudar); margin-top: .6rem; }
    .kartu-kosong { text-align: center; padding: 2.5rem 1rem; }

    /* Tampilan awal (belum ada laporan) */
    .awal { text-align: center; padding: 2.5rem 1rem 1.5rem; }
    .awal .ikon-bulat {
        width: 64px; height: 64px; border-radius: 50%; margin: 0 auto 1.1rem;
        background: var(--pink-100); color: var(--primary);
        display: flex; align-items: center; justify-content: center; font-size: 1.6rem;
    }
    .awal h6 { font-size: 1.1rem; font-weight: 600; margin: 0 0 .3rem; }
    .awal .sub { font-size: .85rem; color: var(--teks-pudar); margin: 0 0 1.1rem; }
    .langkah {
        display: flex; flex-wrap: wrap; justify-content: center; gap: 1.5rem 3rem;
        margin-top: 1.75rem; padding-top: 1.5rem; border-top: 1px dashed #e3cdd6;
    }
    .langkah .item { max-width: 190px; }
    .langkah .item b { display: block; font-size: .85rem; font-weight: 600; }
    .langkah .item span { font-size: .8rem; color: var(--teks-pudar); }
</style>
@endpush

@section('isi')
@php
    $rupiah  = fn ($n) => 'Rp' . number_format($n, 0, ',', '.');
    $hariIni = now()->format('Y-m-d');

    // Label periode dari rentang tanggal yang dihitung controller
    $labelPeriode = null;
    if (isset($tanggal_mulai, $tanggal_akhir)) {
        $mulai = $tanggal_mulai->copy()->locale('id');
        $akhir = $tanggal_akhir->copy()->locale('id');

        $labelPeriode = match ($jenis_periode) {
            'mingguan' => $mulai->translatedFormat('d F Y') . ' - ' . $akhir->translatedFormat('d F Y'),
            'bulanan'  => $mulai->translatedFormat('F Y'),
            default    => 'Tahun ' . $mulai->translatedFormat('Y'),
        };
    }
@endphp

{{-- tampil_pilihan_periode(): pilihan jenis periode, acuan periode, dan tombol Tampilkan (route_filter_laporan) --}}
<form method="GET" id="formLaporan" action="{{ route('laporan.filter') }}" class="bar-filter mb-3">
    <select name="jenis_periode" id="jenis_periode" class="pil form-select" aria-label="Jenis periode">
        <option value="">Pilih jenis periode</option>
        <option value="mingguan" {{ $jenis_periode === 'mingguan' ? 'selected' : '' }}>Mingguan</option>
        <option value="bulanan"  {{ $jenis_periode === 'bulanan'  ? 'selected' : '' }}>Bulanan</option>
        <option value="tahunan"  {{ $jenis_periode === 'tahunan'  ? 'selected' : '' }}>Tahunan</option>
    </select>

    <input type="text" name="acuan_periode" id="acuan_periode" class="pil form-control"
           value="{{ $acuan_periode }}" autocomplete="off" aria-label="Acuan periode">

    <button type="submit" class="btn-tampilkan">Tampilkan</button>

    <span class="hint-filter" id="petunjukAcuan">Pilih jenis periode terlebih dahulu.</span>
</form>

{{-- tampil_pilihan_periode() saat halaman dibuka lewat route_laporan_penjualan(): belum ada laporan, tampil panduan 3 langkah --}}
@if (!isset($pesan_error) && !isset($data_kosong) && !isset($transaksi))
    <div class="kartu awal">
        <div class="ikon-bulat"><i class="bi bi-graph-up-arrow"></i></div>
        <h6>Belum ada laporan yang ditampilkan</h6>
        <p class="sub">Pilih periode di atas lalu tekan Tampilkan.</p>

        <div class="langkah">
            <div class="item"><b>1. Pilih periode</b><span>Mingguan, bulanan, atau tahunan</span></div>
            <div class="item"><b>2. Isi acuan</b><span>Tanggal, bulan, atau tahun</span></div>
            <div class="item"><b>3. Tampilkan</b><span>Lihat transaksi dan total</span></div>
        </div>
    </div>
@endif

{{-- error_validasi(): periode tidak valid --}}
@isset($pesan_error)
<div id="blokError" hidden>
    <div class="kartu kartu-kosong">
        <i class="bi bi-exclamation-circle text-danger" style="font-size:2.5rem"></i>
        <p class="mt-2 mb-0 text-danger fw-semibold">{{ $pesan_error }}</p>
    </div>
</div>
@endisset

{{-- tampil_data_kosong(): "Data penjualan tidak ditemukan" --}}
@isset($data_kosong)
<div id="blokKosong" hidden>
    <div class="kartu kartu-kosong">
        <i class="bi bi-bar-chart text-muted" style="font-size:2.5rem"></i>
        <p class="mt-2 mb-1 fw-semibold">Data penjualan tidak ditemukan</p>
        <p class="small text-muted mb-0">Periode: {{ $labelPeriode }}</p>
    </div>
</div>
@endisset

{{-- tampil_laporan(): daftar transaksi beserta total penjualan --}}
@isset($transaksi)
<div id="blokLaporan" hidden>
    <div class="row g-3 mb-3">
        <div class="col-12 col-md-6 col-xl-4">
            <div class="kartu-ringkas">
                <div class="label">Total penjualan</div>
                <div class="nilai">{{ $rupiah($total_penjualan) }}</div>
                <div class="ket">Pendapatan produk, di luar ongkir</div>
            </div>
        </div>
        <div class="col-6 col-md-3 col-xl-4">
            <div class="kartu-ringkas kartu-biasa">
                <div class="label">Jumlah transaksi</div>
                <div class="nilai">{{ $transaksi->count() }}</div>
                <div class="ket">Pesanan berstatus Dibayar sampai Selesai</div>
            </div>
        </div>
        <div class="col-6 col-md-3 col-xl-4">
            <div class="kartu-ringkas kartu-biasa">
                <div class="label">Periode</div>
                <div class="nilai nilai-kecil">{{ $labelPeriode }}</div>
                <div class="ket">{{ ucfirst($jenis_periode) }}</div>
            </div>
        </div>
    </div>

    <div class="kartu">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h6 class="judul-kartu">Laporan Penjualan</h6>
            <span class="info-kartu">Periode: {{ $labelPeriode }}</span>
        </div>

        <div class="tabel-rincian table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Tanggal</th>
                        <th>Nama Pelanggan</th>
                        <th class="text-end">Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($transaksi as $t)
                    <tr>
                        <td>{{ $t->IdPesanan }}</td>
                        <td>{{ \Carbon\Carbon::parse($t->Tanggal)->format('d M Y') }}</td>
                        <td>{{ $t->NamaPelanggan }}</td>
                        <td class="text-end">{{ $rupiah($t->TotalHarga) }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3">Total Penjualan</th>
                        <th class="text-end">{{ $rupiah($total_penjualan) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="catatan-tabel">
            Hanya pesanan berstatus Dibayar sampai Selesai. Penjualan produk tidak termasuk ongkir.
        </div>
    </div>
</div>
@endisset
@endsection

@push('scripts')
<script>
    const pilihJenis = document.getElementById('jenis_periode');
    const isiAcuan   = document.getElementById('acuan_periode');
    const petunjuk   = document.getElementById('petunjukAcuan');
    const hariIni    = '{{ $hariIni }}';

    function tampil_pilihan_periode(kosongkan) {
        if (kosongkan) { isiAcuan.value = ''; }

        isiAcuan.removeAttribute('min');
        isiAcuan.removeAttribute('max');
        isiAcuan.removeAttribute('placeholder');

        if (pilihJenis.value === 'mingguan') {
            isiAcuan.type = 'date';
            isiAcuan.max = hariIni;
            isiAcuan.setAttribute('aria-label', 'Tanggal acuan');
            petunjuk.textContent = 'Laporan mencakup 7 hari dihitung dari tanggal acuan.';
        } else if (pilihJenis.value === 'bulanan') {
            isiAcuan.type = 'month';
            isiAcuan.max = hariIni.substring(0, 7);
            isiAcuan.setAttribute('aria-label', 'Bulan dan tahun acuan');
            petunjuk.textContent = 'Pilih bulan dan tahun laporan.';
        } else if (pilihJenis.value === 'tahunan') {
            isiAcuan.type = 'number';
            isiAcuan.min = 2000;
            isiAcuan.max = hariIni.substring(0, 4);
            isiAcuan.placeholder = 'Contoh: ' + hariIni.substring(0, 4);
            isiAcuan.setAttribute('aria-label', 'Tahun acuan');
            petunjuk.textContent = 'Isi tahun laporan.';
        } else {
            isiAcuan.type = 'text';
            isiAcuan.placeholder = 'Acuan periode';
            isiAcuan.setAttribute('aria-label', 'Acuan periode');
            petunjuk.textContent = 'Pilih jenis periode terlebih dahulu.';
        }
    }

    pilihJenis.addEventListener('change', function () { tampil_pilihan_periode(true); });
    tampil_pilihan_periode(false);

    function route_laporan_penjualan() {
        window.location.href = @json(route('laporan.index'));
    }

    function route_filter_laporan(jenis_periode, acuan_periode) {
        const url = new URL(pilihJenis.form.action);
        url.searchParams.set('jenis_periode', jenis_periode);
        url.searchParams.set('acuan_periode', acuan_periode);
        window.location.href = url;
    }

    function tampilBlok(id) {
        const blok = document.getElementById(id);
        if (blok) blok.hidden = false;
    }
    function error_validasi() { tampilBlok('blokError'); }
    function tampil_data_kosong() { tampilBlok('blokKosong'); }
    function tampil_laporan() { tampilBlok('blokLaporan'); }

    pilihJenis.form.addEventListener('submit', function (e) {
        e.preventDefault();
        route_filter_laporan(pilihJenis.value, isiAcuan.value);
    });

    error_validasi();
    tampil_data_kosong();
    tampil_laporan();
</script>
@endpush