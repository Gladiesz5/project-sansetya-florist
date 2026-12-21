@extends('layouts.admin')
@section('judul', 'Detail Pesanan')
@section('subjudul', 'Pesanan ' . $pesanan->NomorPesanan)

@section('isi')
@php
    $label   = \App\Models\Pesanan::labelStatus();
    $rupiah  = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
    $p       = $pesanan;
    $co      = $p->customOrder;
    $bayar   = $p->pembayaran->sortByDesc('IdPembayaran')->first();
    $ambil   = $p->MetodePenerimaan === 'Self Pick Up';
    [$teksStatus, $kelasStatus] = $label[$p->StatusPesanan] ?? [$p->StatusPesanan, 'st-abu'];
    $dibayar = \App\Models\Pesanan::sudahDibayar($p->StatusPesanan);
@endphp

<a href="/admin/pesanan" class="btn btn-outline-brand btn-sm mb-3"><i class="bi bi-arrow-left"></i> Kembali ke daftar</a>

<div class="row g-3">
    {{-- KOLOM KIRI --}}
    <div class="col-12 col-xl-8">

        {{-- Ringkasan pesanan --}}
        <div class="kartu mb-3">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                    <h6 class="mb-1">{{ $p->NomorPesanan }}</h6>
                    <div class="small text-muted">{{ $p->Tanggal->format('d M Y, H.i') }}</div>
                </div>
                <div class="d-flex gap-2">
                    <span class="badge-status {{ $p->JenisPesanan === 'Custom' ? 'st-pink' : 'st-abu' }}">{{ $p->JenisPesanan }}</span>
                    <span class="badge-status {{ $kelasStatus }}">{{ $teksStatus }}</span>
                </div>
            </div>
            <div class="small text-muted">Total Harga</div>
            <div class="fs-4 fw-bold" style="color:var(--primary)">
                @if ($p->totalTampil() === 'Belum ditentukan')
                    <span class="fs-6 fst-italic text-muted">Belum ditentukan</span>
                @else
                    {{ $p->totalTampil() }}
                @endif
            </div>
        </div>

        {{-- Produk (pesanan dari katalog) --}}
        @if ($p->JenisPesanan !== 'Custom')
            <div class="kartu mb-3">
                <h6 class="mb-3"><i class="bi bi-flower1 text-danger me-2"></i>Produk Dipesan</h6>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead style="background:var(--pink-100)">
                            <tr>
                                <th>Produk</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse ($p->detailPesanan as $d)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($d->produk && $d->produk->Gambar && file_exists(public_path('images/produk/' . $d->produk->Gambar)))
                                            <img src="{{ asset('images/produk/' . $d->produk->Gambar) }}" alt=""
                                                 style="width:46px;height:46px;object-fit:cover" class="rounded-3">
                                        @else
                                            <div class="ikon-bulat" style="width:46px;height:46px;border-radius:12px"><i class="bi bi-flower1"></i></div>
                                        @endif
                                        <span class="fw-semibold">{{ $d->produk->NamaProduk ?? '-' }}</span>
                                    </div>
                                </td>
                                <td class="text-end">{{ $rupiah($d->HargaSatuan) }}</td>
                                <td class="text-center">{{ $d->Jumlah }}</td>
                                <td class="text-end">{{ $rupiah($d->HargaSatuan * $d->Jumlah) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada produk</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- Custom order --}}
        @if ($co)
            <div class="kartu mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0"><i class="bi bi-brush text-danger me-2"></i>Custom Order</h6>
                    <span class="badge-status {{ ['Menunggu' => 'st-kuning', 'Disetujui' => 'st-hijau', 'Ditolak' => 'st-merah'][$co->StatusCustom] ?? 'st-abu' }}">
                        {{ $co->StatusCustom }}
                    </span>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12">
                        <div class="small text-muted">Kategori</div>
                        <div class="fw-semibold">{{ $co->Kategori ?: '-' }}</div>
                    </div>
                    <div class="col-12">
                        <div class="small text-muted">Deskripsi Rangkaian</div>
                        <div>{{ $co->DeskripsiRangkaian }}</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="small text-muted">Warna</div>
                        <div>{{ $co->Warna ?: '-' }}</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="small text-muted">Ucapan Khusus</div>
                        <div>{{ $co->Ucapan ?: '-' }}</div>
                    </div>
                </div>

                @if ($co->StatusCustom === 'Menunggu')
                    {{-- Form keputusan admin --}}
                    <hr>
                    <form method="POST" action="/admin/pesanan/{{ $p->IdPesanan }}/keputusan">
                        @csrf
                        <div class="fw-semibold mb-2">Keputusan Admin</div>

                        <div class="d-flex gap-4 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="keputusan" id="keputusanSetuju"
                                       value="Setuju" {{ old('keputusan') === 'Setuju' ? 'checked' : '' }}>
                                <label class="form-check-label" for="keputusanSetuju">Setuju</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="keputusan" id="keputusanTolak"
                                       value="Tolak" {{ old('keputusan') === 'Tolak' ? 'checked' : '' }}>
                                <label class="form-check-label" for="keputusanTolak">Tolak</label>
                            </div>
                        </div>

                        <div id="blokHarga" class="mb-3" style="display:none">
                            <label for="harga" class="form-label small text-muted">Harga (Rp)</label>
                            <input type="number" name="harga" id="harga" class="form-control" min="1" step="1"
                                   value="{{ old('harga') }}" placeholder="Contoh: 250000">
                        </div>

                        <div id="blokAlasan" class="mb-3" style="display:none">
                            <label for="alasan_penolakan" class="form-label small text-muted">Alasan Penolakan</label>
                            <textarea name="alasan_penolakan" id="alasan_penolakan" rows="3" class="form-control"
                                      placeholder="Tuliskan alasan penolakan">{{ old('alasan_penolakan') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-brand px-4">Simpan</button>
                    </form>
                @else
                    {{-- Keputusan sudah ada --}}
                    <hr>
                    <div class="small text-muted">Keputusan Admin</div>
                    @if ($co->StatusCustom === 'Disetujui')
                        <div>Disetujui dengan harga <strong>{{ $rupiah($p->TotalHarga) }}</strong></div>
                    @else
                        <div>Ditolak. Alasan: {{ $co->AlasanPenolakan }}</div>
                    @endif
                @endif
            </div>
        @endif

        {{-- Riwayat notifikasi WhatsApp --}}
        @if ($p->notifikasi->count() > 0)
            <div class="kartu">
                <h6 class="mb-3"><i class="bi bi-whatsapp text-danger me-2"></i>Notifikasi WhatsApp</h6>
                @foreach ($p->notifikasi->sortByDesc('IdNotifikasi') as $n)
                    <div class="d-flex justify-content-between align-items-start gap-3 {{ $loop->last ? '' : 'mb-3 pb-3 border-bottom' }}">
                        <div>
                            <div class="fw-semibold">{{ $n->JenisNotifikasi }}</div>
                            <div class="small text-muted">{{ \Carbon\Carbon::parse($n->TanggalKirim)->format('d M Y, H.i') }}</div>
                            <div class="small mt-1">{{ $n->IsiPesan }}</div>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <span class="badge-status {{ $n->StatusKirim === 'Terkirim' ? 'st-hijau' : 'st-merah' }}">{{ $n->StatusKirim }}</span>
                            @if ($n->StatusKirim === 'Gagal')
                                <form method="POST" action="/admin/pesanan/{{ $p->IdPesanan }}/notifikasi/{{ $n->IdNotifikasi }}/kirim-ulang" class="mt-2">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-brand btn-sm">Kirim Ulang</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- KOLOM KANAN --}}
    <div class="col-12 col-xl-4">

        {{-- Pelanggan --}}
        <div class="kartu mb-3">
            <h6 class="mb-3"><i class="bi bi-person text-danger me-2"></i>Pelanggan</h6>
            <div class="fw-semibold">{{ $p->pelanggan->Nama ?? '-' }}</div>
            <div class="small text-muted">{{ $p->pelanggan->Email ?? '-' }}</div>
            <div class="small text-muted">{{ $p->pelanggan->NoWhatsapp ?? '-' }}</div>
        </div>

        {{-- Penerimaan --}}
        <div class="kartu mb-3">
            <h6 class="mb-3"><i class="bi bi-geo-alt text-danger me-2"></i>Metode Penerimaan</h6>
            <span class="badge-status st-pink mb-3 d-inline-block">{{ $p->MetodePenerimaan }}</span>

            <div class="small text-muted">{{ $ambil ? 'Nama Pengambil' : 'Nama Penerima' }}</div>
            <div class="mb-2">{{ $p->NamaPenerima }}</div>

            <div class="small text-muted">{{ $ambil ? 'Nomor Telepon' : 'Nomor Telepon Penerima' }}</div>
            <div class="mb-2">{{ $p->NoTeleponPenerima }}</div>

            @unless ($ambil)
                <div class="small text-muted">Alamat Pengiriman</div>
                <div class="mb-2">{{ $p->AlamatPengiriman }}</div>
            @endunless

            <div class="small text-muted">{{ $ambil ? 'Tanggal dan Jam Pengambilan' : 'Tanggal dan Jam Pengiriman' }}</div>
            <div>
                {{ \Carbon\Carbon::parse($p->TanggalPenerimaan)->format('d M Y') }},
                {{ substr($p->JamPenerimaan, 0, 5) }}
            </div>
        </div>

        {{-- Pembayaran --}}
        <div class="kartu mb-3">
            <h6 class="mb-3"><i class="bi bi-credit-card text-danger me-2"></i>Status Pembayaran</h6>
            @if ($bayar)
                @php $statusBayar = $bayar->labelStatus(); @endphp
                <span class="badge-status {{ $statusBayar === 'Berhasil' ? 'st-hijau' : ($statusBayar === 'Menunggu' ? 'st-kuning' : 'st-merah') }}">
                    {{ $statusBayar }}
                </span>
                <div class="small text-muted mt-3">Metode</div>
                <div class="mb-2">{{ $bayar->Metode ?: '-' }}</div>
                <div class="small text-muted">Order ID Midtrans</div>
                <div class="small">{{ $bayar->OrderIdMidtrans }}</div>
            @else
                <span class="badge-status st-abu">Belum dibayar</span>
            @endif
        </div>

        {{-- Ubah status --}}
        <div class="kartu">
            <h6 class="mb-3"><i class="bi bi-arrow-repeat text-danger me-2"></i>Ubah Status Pesanan</h6>
            <form method="POST" action="/admin/pesanan/{{ $p->IdPesanan }}/status">
                @csrf
                @method('PATCH')
                <select name="status" class="form-select mb-3">
                    @foreach ($pilihanStatus as $s)
                        <option value="{{ $s }}" {{ $p->StatusPesanan === $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-brand w-100">Simpan</button>
            </form>
            @unless ($dibayar)
                <div class="small text-muted mt-2">Status hanya dapat diubah setelah pesanan dibayar.</div>
            @endunless
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const radioKeputusan = document.querySelectorAll('input[name="keputusan"]');
    const blokHarga      = document.getElementById('blokHarga');
    const blokAlasan     = document.getElementById('blokAlasan');

    function aturBlok() {
        const dipilih = document.querySelector('input[name="keputusan"]:checked');
        if (!blokHarga || !blokAlasan) { return; }
        blokHarga.style.display  = dipilih && dipilih.value === 'Setuju' ? 'block' : 'none';
        blokAlasan.style.display = dipilih && dipilih.value === 'Tolak'  ? 'block' : 'none';
    }

    radioKeputusan.forEach(function (r) { r.addEventListener('change', aturBlok); });
    aturBlok();
</script>
@endpush