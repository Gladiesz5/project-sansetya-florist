@extends('layouts.admin')
@section('judul', 'Kelola Pesanan')
@section('subjudul', 'Pantau pesanan masuk, tinjau custom order, dan perbarui status pesanan.')

@section('isi')
@php $label = \App\Models\Pesanan::labelStatus(); @endphp

<div class="row g-3 mb-4">
    @foreach ([
        ['bi-bag', '', 'Total Pesanan', $ringkasan['total'], 'Termasuk ' . $ringkasan['dibatalkan'] . ' dibatalkan'],
        ['bi-box-seam', '', 'Diproses', $ringkasan['diproses'], 'Sedang disiapkan toko'],
        ['bi-box', 'kuning', 'Dikirim', $ringkasan['dikirim'], 'Dalam perjalanan'],
        ['bi-check-circle', 'hijau', 'Selesai', $ringkasan['selesai'], 'Diterima pelanggan'],
    ] as [$ikon, $warna, $judul, $nilai, $ket])
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="kartu d-flex align-items-center gap-3 h-100">
                <div class="ikon-bulat {{ $warna }}"><i class="bi {{ $ikon }}"></i></div>
                <div>
                    <div class="small text-muted">{{ $judul }}</div>
                    <div class="fs-4 fw-bold">{{ $nilai }}</div>
                    <div class="small text-muted">{{ $ket }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="kartu">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h6 class="mb-0">Daftar Pesanan
            <span class="badge-status st-pink ms-2">{{ $pesanan->total() }} pesanan</span>
        </h6>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead style="background:var(--pink-100)">
                <tr>
                    <th style="width:50px">No</th>
                    <th>Nomor Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total Harga</th>
                    <th>Jenis</th>
                    <th>Metode Penerimaan</th>
                    <th>Status</th>
                    <th style="width:80px">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($pesanan as $i => $p)
                @php [$teks, $kelas] = $label[$p->StatusPesanan] ?? [$p->StatusPesanan, 'st-abu']; @endphp
                <tr>
                    <td>{{ $pesanan->firstItem() + $i }}</td>
                    <td class="fw-semibold">{{ $p->NomorPesanan }}</td>
                    <td>{{ $p->NamaPelanggan }}</td>
                    <td>{{ $p->Tanggal->format('d M Y, H.i') }}</td>
                    <td>
                        @if ($p->totalTampil() === 'Belum ditentukan')
                            <span class="text-muted fst-italic">Belum ditentukan</span>
                        @else
                            {{ $p->totalTampil() }}
                        @endif
                    </td>
                    <td>
                        <span class="badge-status {{ $p->JenisPesanan === 'Custom' ? 'st-pink' : 'st-abu' }}">
                            {{ $p->JenisPesanan }}
                        </span>
                    </td>
                    <td>{{ $p->MetodePenerimaan }}</td>
                    <td><span class="badge-status {{ $kelas }}">{{ $teks }}</span></td>
                    <td>
                        <a href="/admin/pesanan/{{ $p->IdPesanan }}" class="btn btn-sm st-pink border-0" title="Lihat detail">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted py-5">Belum ada pesanan</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
        <small class="text-muted">
            @if ($pesanan->total() > 0)
                Menampilkan {{ $pesanan->firstItem() }}-{{ $pesanan->lastItem() }} dari {{ $pesanan->total() }} pesanan
            @endif
        </small>
        {{ $pesanan->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection