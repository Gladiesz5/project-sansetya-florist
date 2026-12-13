@extends('layouts.admin')
@section('judul', 'Kelola Produk')
@section('subjudul', 'Atur koleksi bunga dan ketersediaan produk toko Anda.')

@section('isi')

<div class="row g-3 mb-4">
    @foreach ([
        ['bi-box-seam', '', 'Total Produk', $totalProduk, 'Seluruh koleksi toko'],
        ['bi-check-circle', 'hijau', 'Produk Tersedia', $totalTersedia, 'Siap dipesan pelanggan'],
        ['bi-box', 'abu', 'Produk Habis', $totalHabis, 'Perlu diperbarui'],
    ] as [$ikon, $warna, $label, $nilai, $ket])
        <div class="col-12 col-md-4">
            <div class="kartu d-flex align-items-center gap-3 h-100">
                <div class="ikon-bulat {{ $warna }}"><i class="bi {{ $ikon }}"></i></div>
                <div>
                    <div class="small text-muted">{{ $label }}</div>
                    <div class="fs-4 fw-bold">{{ $nilai }}</div>
                    <div class="small text-muted">{{ $ket }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="kartu">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h6 class="mb-0">Daftar Produk
            <span class="badge-status st-pink ms-2">{{ $produk->total() }} produk</span>
        </h6>
        <a href="/admin/produk/tambah" class="btn btn-brand"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
    </div>

    {{-- Pencarian & filter --}}
    <form method="GET" action="/admin/produk" class="row g-2 mb-3">
        <div class="col-12 col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control border-start-0"
                       placeholder="Cari nama produk...">
            </div>
        </div>
        <div class="col-6 col-md-3">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">Semua status</option>
                <option value="Tersedia" {{ request('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="Habis" {{ request('status') == 'Habis' ? 'selected' : '' }}>Habis</option>
            </select>
        </div>
        <div class="col-6 col-md-3 d-flex gap-2">
            <button class="btn btn-outline-brand flex-fill">Cari</button>
            <a href="/admin/produk" class="btn btn-link text-danger text-decoration-none">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead style="background:var(--pink-100)">
                <tr>
                    <th style="width:50px">No</th>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th style="width:150px">Status</th>
                    <th style="width:120px">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($produk as $i => $p)
                <tr>
                    <td>{{ $produk->firstItem() + $i }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            @if ($p->Gambar && file_exists(public_path('images/produk/' . $p->Gambar)))
                                <img src="{{ asset('images/produk/' . $p->Gambar) }}" alt="{{ $p->NamaProduk }}"
                                     style="width:46px;height:46px;object-fit:cover" class="rounded-3">
                            @else
                                <div class="ikon-bulat" style="width:46px;height:46px;border-radius:12px"><i class="bi bi-flower1"></i></div>
                            @endif
                            <div>
                                <div class="fw-semibold">{{ $p->NamaProduk }}</div>
                                <div class="small text-muted">{{ \Illuminate\Support\Str::limit($p->Deskripsi, 55) }}</div>
                            </div>
                        </div>
                    </td>
                    <td>Rp {{ number_format($p->Harga, 0, ',', '.') }}</td>
                    <td>
                        <form method="POST" action="/admin/produk/{{ $p->IdProduk }}/status">
                            @csrf
                            @method('PATCH')
                            <select name="status" onchange="this.form.submit()"
                                    class="form-select form-select-sm badge-status {{ $p->StatusKetersediaan == 'Tersedia' ? 'st-hijau' : 'st-abu' }}"
                                    style="border:none;cursor:pointer">
                                <option value="Tersedia" {{ $p->StatusKetersediaan == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="Habis" {{ $p->StatusKetersediaan == 'Habis' ? 'selected' : '' }}>Habis</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        <a href="/admin/produk/{{ $p->IdProduk }}/ubah" class="btn btn-sm st-pink border-0" title="Ubah">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="/admin/produk/{{ $p->IdProduk }}" class="d-inline"
                              onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm st-pink border-0" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-5">Belum ada produk</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
        <small class="text-muted">
            @if ($produk->total() > 0)
                Menampilkan {{ $produk->firstItem() }}-{{ $produk->lastItem() }} dari {{ $produk->total() }} produk
            @endif
        </small>
        {{ $produk->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
