@php
    // Kalau ada gambar latar (mis. foto bunga pink), taruh di public/images/auth-bg.jpeg
    $fotoLatar = file_exists(public_path('images/auth-bg.jpeg')) ? asset('images/auth-bg.jpeg') : null;
@endphp
<style>
    .auth-bg { padding: 14px 0 26px; display: flex; justify-content: center; }

    /* kartu dua sisi: form di kiri, foto bunga di kanan */
    .auth-box {
        display: flex; width: 100%; max-width: 920px; min-height: 520px; background: #fff;
        border: 1px solid #f3dce5; border-radius: 22px; overflow: hidden;
        box-shadow: 0 18px 50px rgba(176, 58, 91, .13);
    }
    .auth-form-side {
        flex: 1 1 50%; padding: 44px 46px; background: #fdf7f9;
        display: flex; flex-direction: column; justify-content: center;
    }
    .auth-foto-side {
        flex: 1 1 50%; position: relative; overflow: hidden; min-height: 320px;
        background: linear-gradient(150deg, #f9d3e1 0%, #f1a9c3 55%, #d97a9f 100%);
        @if ($fotoLatar)
        background-image: url('{{ $fotoLatar }}'); background-size: cover; background-position: center;
        @endif
        display: flex; align-items: flex-end;
    }
    .auth-foto-side::before {
        content: ''; position: absolute; inset: 0;
        background: linear-gradient(to top, rgba(110, 30, 60, .45), rgba(110, 30, 60, 0) 55%);
    }
    .auth-foto-hias {
        position: absolute; color: rgba(255, 255, 255, .28); line-height: 1;
    }
    .auth-foto-teks { position: relative; z-index: 1; color: #fff; padding: 28px 30px; }
    .auth-foto-teks b { display: block; font-size: 1.25rem; font-weight: 600; margin-bottom: 3px; }
    .auth-foto-teks span { font-size: .82rem; opacity: .92; }

    .auth-box h3 { font-size: 1.6rem; font-weight: 600; color: #38252d; margin: 0 0 4px; }
    .auth-box .auth-sapa { font-size: .8rem; color: #8a7780; margin-bottom: 20px; }
    .auth-box label { font-size: .78rem; font-weight: 500; color: #4b303b; margin-bottom: 5px; display: block; }
    .auth-field { margin-bottom: 14px; position: relative; }
    .auth-field input {
        width: 100%; border: 1px solid #f0d3de; border-radius: 10px; padding: 10px 12px;
        font-size: .85rem; color: #38252d; background: #fff; transition: .2s;
    }
    .auth-field input::placeholder { color: #b9a6af; }
    .auth-field input:focus { outline: 0; border-color: #d28aa4; box-shadow: 0 0 0 3px rgba(176, 58, 91, .09); }
    .auth-field.ada-mata input { padding-right: 42px; }
    .auth-lupa { text-align: right; margin-top: 6px; }
    .auth-lupa a { font-size: .74rem; color: #b03a5b; text-decoration: none; }
    .auth-lupa a:hover { text-decoration: underline; }
    .auth-field.salah input { border-color: #e08a9d; }
    .auth-input { position: relative; }
    .auth-mata {
        position: absolute; right: 4px; top: 50%; transform: translateY(-50%); width: 36px; height: 36px;
        border: 0; background: transparent; color: #9a8590; cursor: pointer; padding: 0;
        display: flex; align-items: center; justify-content: center;
    }
    .auth-mata:hover { color: #b03a5b; }
    .auth-field .pesan-salah { color: #c0394f; font-size: .72rem; margin-top: 4px; display: block; }
    .auth-info { font-size: .7rem; color: #9a8590; margin-top: 4px; }

    .auth-btn {
        display: block; width: 100%; border: 0; border-radius: 10px; padding: 11px; margin-top: 8px;
        background: #b03a5b; color: #fff; font-size: .88rem; font-weight: 600; text-align: center;
        text-decoration: none; transition: .2s; cursor: pointer;
    }
    .auth-btn:hover { background: #922e4a; color: #fff; }
    .auth-btn-lembut { background: #fbe4ec; color: #b03a5b; margin-top: 10px; }
    .auth-btn-lembut:hover { background: #f7d3e0; color: #922e4a; }
    .auth-teks-kecil { text-align: center; font-size: .75rem; color: #8a7780; margin: 16px 0 0; }

    @media (max-width: 767px) {
        .auth-foto-side { display: none; }
        .auth-box { min-height: 0; }
        .auth-form-side { padding: 30px 22px; }
    }
</style>
<script>
    document.addEventListener('click', function (e) {
        var tombol = e.target.closest('[data-lihat-password]');
        if (!tombol) { return; }
        var kolom = document.getElementById(tombol.getAttribute('data-lihat-password'));
        var tampil = kolom.type === 'password';
        kolom.type = tampil ? 'text' : 'password';
        tombol.querySelector('i').className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
    });
</script>
