@extends('layouts.pelanggan')

@section('judul', 'Custom Order')

@push('styles')
<style>
    .co-wrap { max-width: 1100px; margin: 0 auto; padding: 35px 20px 65px; color: #38252d; }

    /* JUDUL (sama seperti halaman Katalog) */
    .co-label { color: #b03a5b; font-size: 11px; font-weight: 600; letter-spacing: 1.5px; margin-bottom: 8px; }
    .co-judul { font-size: 32px; font-weight: 700; margin-bottom: 5px; }
    .co-subjudul { font-size: 14px; color: #8a7780; margin-bottom: 28px; }
    .co-btn {
        display: inline-block;
        background: #b03a5b;
        color: #fff;
        border: 0;
        border-radius: 10px;
        padding: 11px 22px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s;
    }
    .co-btn:hover { background: #922e4a; color: #fff; transform: translateY(-1px); }

    /* KATEGORI */
    .co-judul-baris { display: flex; align-items: baseline; justify-content: space-between; margin-bottom: 12px; }
    .co-judul-baris h2 { font-size: 20px; font-weight: 600; color: #38252d; margin: 0; }
    .co-judul-baris a { font-size: 13px; font-weight: 500; color: #b03a5b; text-decoration: none; }
    .co-judul-baris a:hover { color: #922e4a; }
    .co-judul-baris .co-petunjuk { font-size: 13px; color: #7a6570; }
    .co-kategori { display: grid; grid-template-columns: repeat(5, 1fr); gap: 14px; margin-bottom: 28px; }
    .co-kat-pilih { position: relative; margin: 0; cursor: pointer; display: block; }
    .co-kat-pilih input { position: absolute; opacity: 0; pointer-events: none; }
    .co-kat-pilih input:checked + .co-kat-card { border-color: #b03a5b; background: #fff0f5; box-shadow: 0 0 0 2px #b03a5b33; }
    .co-kat-pilih input:focus-visible + .co-kat-card { outline: 2px solid #b03a5b; outline-offset: 2px; }
    .co-kat-card {
        display: block;
        background: #fff;
        border: 1px solid #f3d6e1;
        border-radius: 14px;
        padding: 16px 8px 12px;
        text-align: center;
        text-decoration: none;
        color: #4b303b;
        transition: .2s;
    }
    .co-kat-card:hover { background: #fff5f8; transform: translateY(-3px); color: #4b303b; }
    .co-kat-card i { display: block; font-size: 32px; color: #b03a5b; margin-bottom: 6px; }
    .co-kat-card span { font-size: 12px; font-weight: 600; }
    .co-kat-pilih .co-kat-card:hover { background: #fff5f8; transform: translateY(-3px); }

    /* KARTU UMUM */
    .co-grid { display: grid; grid-template-columns: 1fr 340px; gap: 20px; align-items: start; }
    .co-card { background: #fff; border: 1px solid #f3d6e1; border-radius: 16px; padding: 24px 26px; }
    .co-card h3 { font-size: 18px; font-weight: 600; color: #38252d; margin-bottom: 4px; }
    .co-sub { font-size: 12.5px; color: #7a6570; margin-bottom: 18px; }

    /* FORM BARIS */
    .co-bagian { font-size: 12px; font-weight: 700; color: #b03a5b; letter-spacing: .5px;
        text-transform: uppercase; margin: 18px 0 10px; padding-top: 14px; border-top: 1px dashed #f0d3de; }
    .co-bagian:first-of-type { border-top: 0; padding-top: 0; margin-top: 4px; }
    .co-row { display: grid; grid-template-columns: 170px 1fr; gap: 8px 16px; align-items: start; margin-bottom: 12px; }
    .co-row > label { font-size: 13px; font-weight: 600; color: #4b303b; padding-top: 9px; margin: 0; }
    .co-row .opsi { font-weight: 400; color: #9a8590; font-size: 11.5px; }
    .co-input, .co-card textarea.co-input, .co-card input.co-input {
        width: 100%;
        border: 1px solid #f0d3de;
        border-radius: 10px;
        padding: 9px 14px;
        font-size: 13px;
        color: #4b303b;
        background: #fff;
        font-family: inherit;
    }
    .co-input::placeholder { color: #b9a5ae; }
    .co-input:focus { outline: 0; border-color: #b03a5b; box-shadow: 0 0 0 3px rgba(176,58,91,.12); }
    .co-hitung { display: block; font-size: 11px; color: #9a8590; margin-top: 3px; text-align: right; }
    .co-catatan { display: block; font-size: 11.5px; color: #7a6570; margin-top: 4px; }

    /* PILIHAN METODE */
    .co-metode { display: flex; gap: 10px; flex-wrap: wrap; }
    .co-metode input { position: absolute; opacity: 0; pointer-events: none; }
    .co-metode label {
        cursor: pointer;
        border: 1px solid #f0d3de;
        border-radius: 10px;
        padding: 8px 18px;
        font-size: 13px;
        font-weight: 500;
        color: #4b303b;
        transition: .2s;
        margin: 0;
    }
    .co-metode input:checked + label { background: #b03a5b; border-color: #b03a5b; color: #fff; }
    .co-metode input:focus-visible + label { box-shadow: 0 0 0 3px rgba(176,58,91,.25); }

    /* CARA MEMESAN */
    .co-langkah { margin-bottom: 14px; }
    .co-langkah b { display: block; font-size: 13px; font-weight: 600; color: #b03a5b; margin-bottom: 2px; }
    .co-langkah b em { font-style: normal; margin-right: 6px; }
    .co-langkah span { font-size: 12.5px; line-height: 1.6; color: #7a6570; }
    .co-btn-blok { width: 100%; padding: 12px; font-size: 13.5px; margin-top: 6px; }

    .co-error { background: #fff0f3; border: 1px solid #f5c2cf; color: #8a2a44;
        border-radius: 12px; padding: 12px 16px; font-size: 13px; margin-bottom: 18px; }
    .co-error ul { margin: 0; padding-left: 18px; }

    @media (max-width: 991px) {
        .co-grid { grid-template-columns: 1fr; }
        .co-kategori { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 767px) {
        .co-row { grid-template-columns: 1fr; }
        .co-row > label { padding-top: 0; }
        .co-card { padding: 20px 18px; }
    }
</style>
@endpush

@section('isi')
@php
    $metode = old('metode_penerimaan');
    $namaAwal = old('nama_penerima', $pelanggan->Nama ?? '');
    $teleponAwal = old('no_telepon', $pelanggan->NoWhatsapp ?? '');

    $kategori = config('toko.kategori');
    $kategoriAwal = old('kategori');
@endphp

<div class="co-wrap">

    <!-- JUDUL -->
    <div class="baris-kembali">
        @include('partials.tombol_kembali', ['url' => url('/'), 'teks' => 'Kembali'])
        <div class="co-label">PESANAN SPESIAL</div>
    </div>
    <h1 class="co-judul">Custom Order</h1>
    <p class="co-subjudul">Rangkai bunga, warna, dan detail pilihanmu untuk momen yang lebih personal.</p>

    <!-- KATEGORI -->
    <div class="co-judul-baris">
        <h2>Kategori</h2>
        <span class="co-petunjuk">Pilih salah satu kategori untuk custom order Anda</span>
    </div>
    <div class="co-kategori">
        @foreach ($kategori as $nama => $ikon)
            <label class="co-kat-pilih">
                <input type="radio" name="kategori" value="{{ $nama }}" form="formCustomOrder"
                       @checked($kategoriAwal === $nama)>
                <span class="co-kat-card">
                    <i class="bi {{ $ikon }}"></i>
                    <span>{{ $nama }}</span>
                </span>
            </label>
        @endforeach
    </div>

    <div class="co-grid">

        <!-- DETAIL CUSTOM ORDER -->
        <section class="co-card" id="detail-order">
            <h3>Detail Custom Order</h3>
            <p class="co-sub">Isi detail berikut untuk pesanan sesuai keinginan Anda.</p>

            @if ($errors->any())
                <div class="co-error">
                    <ul>
                        @foreach (array_unique($errors->all()) as $pesan)
                            <li>{{ $pesan }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('custom-order.kirim') }}" id="formCustomOrder" novalidate>
                @csrf

                <div class="co-bagian">Metode Penerimaan</div>
                <div class="co-row">
                    <label>Metode</label>
                    <div class="co-metode">
                        <input type="radio" name="metode_penerimaan" id="m_pickup" value="Self Pick Up"
                            {{ $metode === 'Self Pick Up' ? 'checked' : '' }}>
                        <label for="m_pickup">Self Pick Up</label>

                        <input type="radio" name="metode_penerimaan" id="m_delivery" value="Delivery"
                            {{ $metode === 'Delivery' ? 'checked' : '' }}>
                        <label for="m_delivery">Delivery</label>
                    </div>
                </div>

                <div id="bagianPenerima" style="{{ $metode ? '' : 'display:none' }}">
                    <div class="co-row">
                        <label id="labelNama">Nama Pengambil</label>
                        <input type="text" name="nama_penerima" class="co-input" maxlength="50"
                            placeholder="Tulis nama lengkap" value="{{ $namaAwal }}">
                    </div>
                    <div class="co-row">
                        <label id="labelTelepon">Nomor Telepon Pengambil</label>
                        <input type="text" name="no_telepon" class="co-input" inputmode="numeric"
                            maxlength="13" placeholder="08xxxxxxxxxx" value="{{ $teleponAwal }}">
                    </div>
                    <div class="co-row" id="bagianAlamat" style="{{ $metode === 'Delivery' ? '' : 'display:none' }}">
                        <label>Alamat Pengiriman</label>
                        <div>
                            <textarea name="alamat_pengiriman" class="co-input" rows="2" maxlength="255"
                                placeholder="Tulis alamat lengkap pengiriman">{{ old('alamat_pengiriman') }}</textarea>
                            <small class="co-catatan">Ongkos kirim tidak dihitung di website, akan dibahas admin melalui WhatsApp.</small>
                        </div>
                    </div>
                </div>

                <div class="co-bagian">Waktu Penerimaan</div>
                <div class="co-row">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="co-input"
                        min="{{ now()->format('Y-m-d') }}" value="{{ old('tanggal') }}">
                </div>
                <div class="co-row">
                    <label>Jam</label>
                    <input type="time" name="jam" class="co-input" value="{{ old('jam') }}">
                </div>

                <div class="co-bagian">Detail Rangkaian</div>
                <div class="co-row">
                    <label>Deskripsi Rangkaian <span class="text-danger">*</span></label>
                    <div>
                        <textarea name="deskripsi_rangkaian" id="deskripsi" class="co-input" rows="4" maxlength="500"
                            placeholder="Tulis jenis bunga, ukuran buket, warna wrapping, dan detail lain yang diinginkan">{{ old('deskripsi_rangkaian') }}</textarea>
                        <span class="co-hitung"><span data-hitung="deskripsi">0</span>/500</span>
                    </div>
                </div>
                <div class="co-row">
                    <label>Warna Bunga <span class="opsi">(opsional)</span></label>
                    <input type="text" name="warna" id="warna" class="co-input" maxlength="50"
                        placeholder="Tulis pilihan warna bunga" value="{{ old('warna') }}">
                </div>
                <div class="co-row">
                    <label>Ucapan Kartu <span class="opsi">(opsional)</span></label>
                    <div>
                        <textarea name="ucapan" id="ucapan" class="co-input" rows="2" maxlength="255"
                            placeholder="Tulis ucapan untuk penerima">{{ old('ucapan') }}</textarea>
                        <span class="co-hitung"><span data-hitung="ucapan">0</span>/255</span>
                    </div>
                </div>

                <button type="submit" class="co-btn co-btn-blok">Kirim Permintaan</button>
            </form>
        </section>

        <!-- CARA MEMESAN -->
        <aside class="co-card">
            <h3>Cara memesan</h3>
            <p class="co-sub">Tiga langkah mudah untuk custom order.</p>

            <div class="co-langkah">
                <b><em>01</em>Ceritakan keinginanmu</b>
                <span>Tentukan bunga, warna, ukuran buket, dan ucapan kartu.</span>
            </div>
            <div class="co-langkah">
                <b><em>02</em>Admin meninjau permintaan</b>
                <span>Permintaanmu ditinjau admin dan kamu mendapat notifikasi WhatsApp.</span>
            </div>
            <div class="co-langkah">
                <b><em>03</em>Konfirmasi pesanan</b>
                <span>Harga dan waktu pengerjaan dikonfirmasi setelah permintaan disetujui, sebelum pembayaran.</span>
            </div>

            <button type="submit" form="formCustomOrder" class="co-btn co-btn-blok">Kirim Permintaan</button>
        </aside>

    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var radios = document.querySelectorAll('input[name="metode_penerimaan"]');
        var bagianPenerima = document.getElementById('bagianPenerima');
        var bagianAlamat = document.getElementById('bagianAlamat');
        var labelNama = document.getElementById('labelNama');
        var labelTelepon = document.getElementById('labelTelepon');

        function atur() {
            var pilih = document.querySelector('input[name="metode_penerimaan"]:checked');
            if (!pilih) { return; }
            var delivery = pilih.value === 'Delivery';
            bagianPenerima.style.display = '';
            bagianAlamat.style.display = delivery ? '' : 'none';
            labelNama.textContent = delivery ? 'Nama Penerima' : 'Nama Pengambil';
            labelTelepon.textContent = delivery ? 'Nomor Telepon Penerima' : 'Nomor Telepon Pengambil';
        }
        radios.forEach(function (r) { r.addEventListener('change', atur); });
        atur();

        ['deskripsi', 'ucapan'].forEach(function (id) {
            var el = document.getElementById(id);
            var out = document.querySelector('[data-hitung="' + id + '"]');
            function hitung() { out.textContent = el.value.length; }
            el.addEventListener('input', hitung);
            hitung();
        });
    })();
</script>
@endpush