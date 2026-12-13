@csrf
<div class="row g-4">
    <div class="col-12 col-lg-7">
        <div class="mb-3">
            <label class="form-label">Nama produk *</label>
            <input type="text" name="nama_produk" class="form-control" maxlength="100"
                   placeholder="Contoh: Buket Mawar Merah"
                   value="{{ old('nama_produk', $produk->NamaProduk ?? '') }}">
        </div>
        <div class="row g-3 mb-3">
            <div class="col-12 col-md-6">
                <label class="form-label">Harga *</label>
                <div class="input-group">
                    <span class="input-group-text bg-white">Rp</span>
                    <input type="number" name="harga" class="form-control" min="1" step="1" placeholder="0"
                           value="{{ old('harga', isset($produk) ? (int) $produk->Harga : '') }}">
                </div>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label">Status ketersediaan *</label>
                <select name="status" class="form-select">
                    @php $statusSekarang = old('status', $produk->StatusKetersediaan ?? 'Tersedia'); @endphp
                    <option value="Tersedia" {{ $statusSekarang == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Habis" {{ $statusSekarang == 'Habis' ? 'selected' : '' }}>Habis</option>
                </select>
            </div>
        </div>
        <div class="mb-1">
            <label class="form-label">Deskripsi singkat *</label>
            <textarea name="deskripsi" id="deskripsi" rows="5" maxlength="200" class="form-control"
                      placeholder="Tuliskan jenis bunga, warna, dan detail singkat produk...">{{ old('deskripsi', $produk->Deskripsi ?? '') }}</textarea>
            <div class="d-flex justify-content-between small text-muted mt-1">
                <span>Maksimal 200 karakter.</span>
                <span id="hitungDeskripsi">0/200</span>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <label class="form-label">Foto produk *</label>
        <label for="inputFoto" class="d-flex flex-column align-items-center justify-content-center text-center rounded-4 p-3"
               style="border:2px dashed var(--pink-300);background:var(--pink-100);min-height:210px;cursor:pointer;overflow:hidden">
            @if (isset($produk) && $produk->Gambar && file_exists(public_path('images/produk/' . $produk->Gambar)))
                <img id="pratinjau" src="{{ asset('images/produk/' . $produk->Gambar) }}" class="w-100 rounded-3" style="max-height:200px;object-fit:cover">
                <span id="teksFoto" class="small text-muted mt-2">Klik untuk ganti foto</span>
            @else
                <img id="pratinjau" class="w-100 rounded-3 d-none" style="max-height:200px;object-fit:cover">
                <span id="ikonFoto" class="ikon-bulat mb-2"><i class="bi bi-plus-lg"></i></span>
                <strong id="teksFoto">Tambahkan foto produk</strong>
                <span class="small text-muted">Klik untuk pilih foto dari perangkat</span>
            @endif
        </label>
        <input type="file" name="gambar" id="inputFoto" class="d-none" accept=".jpg,.jpeg,.png">
        <div class="small text-muted mt-2">
            Format JPG, JPEG, atau PNG. Maksimal 2 MB.
            @if (isset($produk)) Kosongkan jika tidak ingin mengganti foto. @endif
        </div>
    </div>
</div>

<hr class="my-4">
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
    <small class="text-muted">Periksa kembali detail produk sebelum menyimpan.</small>
    <div class="d-flex gap-2">
        <a href="/admin/produk" class="btn btn-outline-brand px-4">Batal</a>
        <button class="btn btn-brand px-4">{{ isset($produk) ? 'Simpan Perubahan' : 'Simpan Produk' }}</button>
    </div>
</div>

@push('scripts')
<script>
    const deskripsi = document.getElementById('deskripsi');
    const hitung = () => document.getElementById('hitungDeskripsi').textContent = deskripsi.value.length + '/200';
    deskripsi.addEventListener('input', hitung); hitung();

    document.getElementById('inputFoto').addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const gambar = document.getElementById('pratinjau');
        gambar.src = URL.createObjectURL(file);
        gambar.classList.remove('d-none');
        const ikon = document.getElementById('ikonFoto'); if (ikon) ikon.classList.add('d-none');
        document.getElementById('teksFoto').textContent = file.name;
    });
</script>
@endpush
