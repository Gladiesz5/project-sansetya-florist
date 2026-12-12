@csrf
<div class="mb-3">
    <label class="form-label">Nama Produk</label>
    <input type="text" name="nama_produk" class="form-control" maxlength="100"
           value="{{ old('nama_produk', $produk->NamaProduk ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $produk->Deskripsi ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label">Harga (Rp)</label>
    <input type="number" name="harga" class="form-control" min="1" step="1"
           value="{{ old('harga', isset($produk) ? (int) $produk->Harga : '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Foto Produk (JPG/JPEG/PNG, maks. 2 MB)</label>
    @if (isset($produk) && $produk->Gambar)
        <div class="mb-2">
            <img src="{{ asset('images/produk/' . $produk->Gambar) }}" style="width:120px" class="rounded">
            <div class="form-text">Kosongkan jika tidak ingin mengganti foto.</div>
        </div>
    @endif
    <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png">
</div>
<button class="btn btn-brand">Simpan</button>
<a href="/admin/produk" class="btn btn-secondary">Batal</a>
