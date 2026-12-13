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
                    <th style="width:110px">Status</th>
                    <th style="width:140px">Aksi</th>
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
                        <span class="badge-status {{ $p->StatusKetersediaan == 'Tersedia' ? 'st-hijau' : 'st-abu' }}">
                            {{ $p->StatusKetersediaan }}
                        </span>
                    </td>
                    <td>
                        <a href="/admin/produk/{{ $p->IdProduk }}/ubah" class="btn btn-sm st-pink border-0" title="Ubah produk dan harga">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <button type="button" class="btn btn-sm st-pink border-0" title="Perbarui ketersediaan"
                                data-bs-toggle="modal" data-bs-target="#modalStatus"
                                data-action="/admin/produk/{{ $p->IdProduk }}/status"
                                data-nama="{{ $p->NamaProduk }}"
                                data-status="{{ $p->StatusKetersediaan }}">
                            <i class="bi bi-toggle-on"></i>
                        </button>
                        <button type="button" class="btn btn-sm st-pink border-0" title="Hapus"
                                data-bs-toggle="modal" data-bs-target="#modalHapus"
                                data-action="/admin/produk/{{ $p->IdProduk }}">
                            <i class="bi bi-trash"></i>
                        </button>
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

{{-- Konfirmasi hapus (Ya / Tidak) --}}
<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius:16px">
            <form method="POST" id="formHapus">
                @csrf
                @method('DELETE')
                <div class="modal-body text-center p-4">
                    <i class="bi bi-exclamation-circle text-danger" style="font-size:2.5rem"></i>
                    <h6 class="mt-2 mb-4">Hapus produk ini?</h6>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-outline-brand px-4" data-bs-dismiss="modal">Tidak</button>
                        <button type="submit" class="btn btn-brand px-4">Ya</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Perbarui ketersediaan --}}
<div class="modal fade" id="modalStatus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius:16px">
            <form method="POST" id="formStatus">
                @csrf
                @method('PATCH')
                <div class="modal-body p-4">
                    <h6 class="mb-1">Perbarui Ketersediaan</h6>
                    <p class="small text-muted" id="namaProdukStatus"></p>
                    <select name="status" id="pilihanStatus" class="form-select mb-3">
                        <option value="Tersedia">Tersedia</option>
                        <option value="Habis">Habis</option>
                    </select>
                    <div class="d-flex gap-2 justify-content-end">
                        <button type="button" class="btn btn-outline-brand px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-brand px-3">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('modalHapus').addEventListener('show.bs.modal', function (e) {
        document.getElementById('formHapus').action = e.relatedTarget.dataset.action;
    });
    document.getElementById('modalStatus').addEventListener('show.bs.modal', function (e) {
        const tombol = e.relatedTarget.dataset;
        document.getElementById('formStatus').action = tombol.action;
        document.getElementById('namaProdukStatus').textContent = tombol.nama;
        document.getElementById('pilihanStatus').value = tombol.status;
    });
</script>
@endpush
