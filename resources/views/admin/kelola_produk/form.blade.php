@csrf

<div class="row g-4">

    <div class="col-12 col-lg-7">

        <!-- NAMA PRODUK -->

        <div class="mb-3">
            <label class="form-label">Nama produk *</label>

            <input type="text"
                   name="nama_produk"
                   class="form-control"
                   maxlength="100"
                   placeholder="Contoh: Buket Mawar Merah"
                   value="{{ old('nama_produk', $produk->NamaProduk ?? '') }}">
        </div>

        <!-- KATEGORI -->

        <div class="mb-3">
            <label class="form-label">Kategori *</label>

            <select name="kategori" class="form-select" required>

                <option value="">Pilih kategori produk</option>

                @foreach (['Buket', 'Bunga Hias Mobil', 'Bloom Box', 'Artificial', 'Vas Bunga', 'Custom'] as $kategori)

                    <option value="{{ $kategori }}"
                        @selected(old('kategori', $produk->Kategori ?? '') === $kategori)>

                        {{ $kategori }}

                    </option>

                @endforeach

            </select>

            @error('kategori')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- HARGA -->

        <div class="mb-3">
            <label class="form-label">Harga *</label>

            <div class="input-group">

                <span class="input-group-text bg-white">Rp</span>

                <input type="number"
                       name="harga"
                       class="form-control"
                       min="1"
                       step="1"
                       placeholder="0"
                       value="{{ old('harga', isset($produk) ? (int) $produk->Harga : '') }}">

            </div>
        </div>

        <!-- DESKRIPSI -->

        <div class="mb-3">
            <label class="form-label">Deskripsi *</label>

            <textarea name="deskripsi"
                      rows="5"
                      class="form-control"
                      placeholder="Tuliskan deskripsi singkat produk...">{{ old('deskripsi', $produk->Deskripsi ?? '') }}</textarea>
        </div>

    </div>

    <!-- FOTO PRODUK -->

    <div class="col-12 col-lg-5">

        <label class="form-label">Foto produk *</label>

        <label for="inputFoto"
               class="d-flex flex-column align-items-center justify-content-center text-center rounded-4 p-3"
               style="border:2px dashed var(--pink-300);background:var(--pink-100);min-height:210px;cursor:pointer;overflow:hidden">

            @if (isset($produk) && $produk->Gambar && file_exists(public_path('images/produk/' . $produk->Gambar)))

                <img id="pratinjau"
                     src="{{ asset('images/produk/' . $produk->Gambar) }}"
                     class="w-100 rounded-3"
                     style="max-height:200px;object-fit:cover">

                <span id="teksFoto" class="small text-muted mt-2">
                    Klik untuk ganti foto
                </span>

            @else

                <img id="pratinjau"
                     class="w-100 rounded-3 d-none"
                     style="max-height:200px;object-fit:cover">

                <span id="ikonFoto" class="ikon-bulat mb-2">
                    <i class="bi bi-plus-lg"></i>
                </span>

                <strong id="teksFoto">
                    Tambahkan foto produk
                </strong>

                <span class="small text-muted">
                    Klik untuk pilih foto dari perangkat
                </span>

            @endif

        </label>

        <input type="file"
               name="gambar"
               id="inputFoto"
               class="d-none"
               accept=".jpg,.jpeg,.png">

        <div class="small text-muted mt-2">

            Format JPG, JPEG, atau PNG. Maksimal 2 MB.

            @if (isset($produk))
                Kosongkan jika tidak ingin mengganti foto.
            @endif

        </div>

    </div>

</div>

<!-- TOMBOL AKSI -->

<hr class="my-4">

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

    <small class="text-muted">
        Periksa kembali detail produk sebelum menyimpan.
    </small>

    <div class="d-flex gap-2">

        <a href="/admin/produk"
           class="btn btn-outline-brand px-4">
            Batal
        </a>

        <button type="submit" class="btn btn-brand px-4">
            {{ isset($produk) ? 'Simpan Perubahan' : 'Simpan Produk' }}
        </button>

    </div>

</div>

<!-- PREVIEW FOTO -->

@push('scripts')

<script>
    document.getElementById('inputFoto').addEventListener('change', function () {

        const file = this.files[0];

        if (!file) return;

        const gambar = document.getElementById('pratinjau');

        gambar.src = URL.createObjectURL(file);

        gambar.classList.remove('d-none');

        const ikon = document.getElementById('ikonFoto');

        if (ikon) ikon.classList.add('d-none');

        document.getElementById('teksFoto').textContent = file.name;

    });
</script>

@endpush