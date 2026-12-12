<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Produk - Sansetya Florist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f6f4f5">
<nav class="navbar navbar-dark" style="background:#b03a5b">
    <div class="container"><span class="navbar-brand">🌸 Sansetya Florist</span></div>
</nav>
<div class="container py-4">
    <h3 class="mb-4">Katalog Produk</h3>

    @if ($produk->isEmpty())
        <div class="alert alert-info text-center">Produk belum tersedia</div>
    @else
        <div class="row g-4">
        @foreach ($produk as $p)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="{{ asset('images/produk/' . $p->Gambar) }}" class="card-img-top" alt="{{ $p->NamaProduk }}"
                         style="height:220px;object-fit:cover;background:#eee">
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title">{{ $p->NamaProduk }}</h6>
                        <p class="card-text small text-muted">{{ $p->Deskripsi }}</p>
                        <div class="mt-auto">
                            <div class="fw-bold mb-2" style="color:#b03a5b">Rp {{ number_format($p->Harga, 0, ',', '.') }}</div>
                            @if ($p->StatusKetersediaan == 'Tersedia')
                                <button class="btn btn-sm w-100 text-white" style="background:#b03a5b" disabled>Tambah ke Keranjang</button>
                            @else
                                <span class="badge bg-secondary w-100 py-2">Tidak tersedia</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        </div>
    @endif
</div>
</body>
</html>
