<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Sansetya Florist</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --primary: #a8174f; --primary-dark: #8a1241; --teks: #3f1f2d; --pudar: #8a6a78; }
        * { box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif; color: var(--teks); min-height: 100vh; margin: 0;
            background: linear-gradient(135deg, #fff5f9 0%, #fde3ee 50%, #f9cfe0 100%) fixed;
            display: flex; align-items: center; justify-content: center; padding: 1.5rem; overflow-x: hidden;
        }

        /* hiasan latar */
        .bulatan { position: fixed; border-radius: 50%; filter: blur(2px); z-index: 0; }
        .b1 { width: 380px; height: 380px; background: rgba(247, 193, 213, .55); top: -120px; left: -100px; }
        .b2 { width: 300px; height: 300px; background: rgba(214, 51, 108, .12); bottom: -110px; right: -80px; }
        .b3 { width: 160px; height: 160px; background: rgba(255, 255, 255, .6); top: 55%; left: 38%; }
        .bunga { position: fixed; color: rgba(168, 23, 79, .12); z-index: 0; }

        .wadah {
            position: relative; z-index: 1; width: 100%; max-width: 900px; min-height: 520px;
            display: flex; background: #fff; border-radius: 28px; overflow: hidden;
            box-shadow: 0 25px 60px rgba(168, 23, 79, .18);
        }

        /* panel kiri */
        .panel-merek {
            flex: 1; padding: 3rem 2.5rem; color: #fff; position: relative; overflow: hidden;
            background: linear-gradient(160deg, #d6336c 0%, #a8174f 60%, #7d0f3a 100%);
            display: flex; flex-direction: column; justify-content: center;
        }
        .panel-merek::before, .panel-merek::after {
            content: ''; position: absolute; border-radius: 50%; background: rgba(255, 255, 255, .1);
        }
        .panel-merek::before { width: 260px; height: 260px; top: -90px; right: -90px; }
        .panel-merek::after { width: 200px; height: 200px; bottom: -70px; left: -60px; }
        .panel-merek .isi { position: relative; z-index: 1; }
        .logo-bulat {
            width: 92px; height: 92px; border-radius: 50%; background: #fff; padding: 6px;
            display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .2);
        }
        .logo-bulat img { width: 100%; height: 100%; object-fit: contain; border-radius: 50%; }
        .merek {
            font-family: 'Playfair Display', Georgia, serif; font-size: 2.3rem; font-weight: 700; line-height: 1.1; margin-bottom: .4rem;
        }
        .tagline { font-size: .95rem; opacity: .92; margin-bottom: 1.8rem; }
        .poin { list-style: none; padding: 0; margin: 0; font-size: .9rem; }
        .poin li { display: flex; align-items: center; gap: .6rem; margin-bottom: .7rem; opacity: .95; }
        .poin i { width: 30px; height: 30px; border-radius: 50%; background: rgba(255, 255, 255, .2);
                  display: flex; align-items: center; justify-content: center; flex-shrink: 0; }

        /* panel kanan */
        .panel-form { flex: 1; padding: 3rem 2.5rem; display: flex; flex-direction: column; justify-content: center; }
        .panel-form h2 { font-family: 'Playfair Display', Georgia, serif; font-weight: 700; margin-bottom: .25rem; }
        .panel-form .sapa { color: var(--pudar); font-size: .92rem; margin-bottom: 1.6rem; }
        .form-label { font-weight: 500; font-size: .88rem; }
        .input-group-text { background: #fff5f9; border-color: #f0cfdb; color: var(--primary); border-radius: 12px 0 0 12px; }
        .form-control { border-color: #f0cfdb; padding: .7rem .9rem; border-radius: 0 12px 12px 0; }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 .18rem rgba(168, 23, 79, .12); }
        .btn-lihat { border: 1px solid #f0cfdb; border-left: 0; background: #fff; color: var(--pudar); border-radius: 0 12px 12px 0; }
        .input-group > .form-control.dengan-mata { border-radius: 0; }
        .btn-masuk {
            background: linear-gradient(135deg, #d6336c, #a8174f); color: #fff; border: 0; border-radius: 12px;
            padding: .8rem; font-weight: 600; letter-spacing: .02em; transition: .2s;
        }
        .btn-masuk:hover { color: #fff; transform: translateY(-1px); box-shadow: 0 8px 18px rgba(168, 23, 79, .3); }
        .catatan { text-align: center; font-size: .8rem; color: var(--pudar); margin-top: 1.4rem; }

        @media (max-width: 768px) {
            .wadah { flex-direction: column; max-width: 440px; }
            .panel-merek { padding: 1.8rem 1.5rem; text-align: center; align-items: center; }
            .panel-merek .poin, .panel-merek .tagline { display: none; }
            .logo-bulat { width: 70px; height: 70px; margin-bottom: .8rem; }
            .merek { font-size: 1.7rem; margin-bottom: 0; }
            .panel-form { padding: 2rem 1.5rem; }
        }
    </style>
    <style>
        /* Sembunyikan ikon mata bawaan Edge, pakai tombol mata milik website */
        input::-ms-reveal, input::-ms-clear { display: none; }
    </style>
</head>
<body>

<span class="bulatan b1"></span>
<span class="bulatan b2"></span>
<span class="bulatan b3"></span>
<i class="bi bi-flower1 bunga" style="font-size:90px; top:8%; right:12%"></i>
<i class="bi bi-flower2 bunga" style="font-size:70px; bottom:10%; left:8%"></i>
<i class="bi bi-flower3 bunga" style="font-size:55px; top:60%; right:5%"></i>

<div class="wadah">

    <div class="panel-merek">
        <div class="isi">
            <div class="logo-bulat">
                <img src="{{ asset('images/logo/logo.png') }}" alt="Sansetya Florist">
            </div>
            <div class="merek">Sansetya<br>Florist</div>
            <p class="tagline">Merangkai kebahagiaan dalam setiap kelopak bunga.</p>
            <ul class="poin">
                <li><i class="bi bi-box-seam"></i> Kelola produk dan ketersediaan</li>
                <li><i class="bi bi-bag-check"></i> Pantau pesanan pelanggan</li>
                <li><i class="bi bi-bar-chart"></i> Lihat laporan penjualan</li>
            </ul>
        </div>
    </div>

    <div class="panel-form">
        <h2>Selamat Datang👋</h2>
        <p class="sapa">Masuk sebagai admin untuk mengelola toko Sansetya Florist.</p>

        @if (session('error'))
            <div class="alert alert-danger py-2">{{ session('error') }}</div>
        @endif
        @if (session('sukses'))
            <div class="alert alert-success py-2">{{ session('sukses') }}</div>
        @endif

        <form method="POST" action="/admin/login">
            @csrf
            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username"
                           value="{{ old('username') }}" autofocus>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="password" class="form-control dengan-mata" placeholder="Masukkan password">
                    <button type="button" class="btn btn-lihat" id="lihatPassword" title="Tampilkan password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
            <button class="btn btn-masuk w-100">Login</button>
        </form>

        <p class="catatan"><i class="bi bi-shield-lock"></i> Halaman ini khusus admin Sansetya Florist.</p>
    </div>

</div>

<script>
    document.getElementById('lihatPassword').addEventListener('click', function () {
        const kolom = document.getElementById('password');
        const tampil = kolom.type === 'password';
        kolom.type = tampil ? 'text' : 'password';
        this.querySelector('i').className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
    });
</script>
</body>
</html>