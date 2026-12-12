@extends('layouts.admin')
@section('judul', 'Kelola Produk')
@section('isi')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Kelola Produk</h4>
    <a href="/admin/produk/tambah" class="btn text-white" style="background:#b03a5b">+ Tambah Produk</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($produk as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        @if ($p->Gambar)
                            <img src="{{ asset('images/produk/' . $p->Gambar) }}" alt="{{ $p->NamaProduk }}"
                                 style="width:70px;height:70px;object-fit:cover" class="rounded">
                        @endif
                    </td>
                    <td>
                        <strong>{{ $p->NamaProduk }}</strong><br>
                        <small class="text-muted">{{ \Illuminate\Support\Str::limit($p->Deskripsi, 60) }}</small>
                    </td>
                    <td>Rp {{ number_format($p->Harga, 0, ',', '.') }}</td>
                    <td>
                        <form method="POST" action="/admin/produk/{{ $p->IdProduk }}/status">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select form-select-sm" style="width:120px" onchange="this.form.submit()">
                                <option value="Tersedia" {{ $p->StatusKetersediaan == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="Habis" {{ $p->StatusKetersediaan == 'Habis' ? 'selected' : '' }}>Habis</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        <a href="/admin/produk/{{ $p->IdProduk }}/ubah" class="btn btn-sm btn-warning">Ubah</a>
                        <form method="POST" action="/admin/produk/{{ $p->IdProduk }}" class="d-inline"
                              onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada produk</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection