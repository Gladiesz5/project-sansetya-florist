{{--
    Tombol kembali untuk halaman pelanggan.

    Pemakaian:
    @include('partials.tombol_kembali', ['url' => '/', 'teks' => 'Kembali'])

    - url   : tujuan cadangan (dan tujuan tetap bila 'tetap' = true)
    - teks  : tulisan tombol (default "Kembali")
    - tetap : true = selalu ke url, false = ikut riwayat browser bila ada (default)
--}}
@once
    @push('styles')
    <style>
        .baris-kembali {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }
        .baris-kembali > * { margin-bottom: 0 !important; }

        .tombol-kembali {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: #fdeef3;
            border: 1px solid #f3d6e1;
            color: #b03a5b;
            text-decoration: none;
            transition: background .2s ease, color .2s ease, border-color .2s ease, transform .2s ease;
        }
        .tombol-kembali i { font-size: 13px; line-height: 1; transition: transform .2s ease; }
        .tombol-kembali:hover { background: #b03a5b; border-color: #b03a5b; color: #fff; }
        .tombol-kembali:hover i { transform: translateX(-2px); }
        .tombol-kembali:active { transform: scale(.92); }
        .tombol-kembali:focus-visible { outline: 2px solid #b03a5b; outline-offset: 2px; }
    </style>
    @endpush

    @push('scripts')
    <script>
        document.querySelectorAll('[data-kembali="riwayat"]').forEach(function (tombol) {
            tombol.addEventListener('click', function (e) {
                var asal = document.referrer;
                var dariSitusIni = asal && new URL(asal).origin === location.origin && asal !== location.href;
                if (dariSitusIni && history.length > 1) {
                    e.preventDefault();
                    history.back();
                }
            });
        });
    </script>
    @endpush
@endonce

<a href="{{ $url }}"
   class="tombol-kembali"
   title="{{ $teks ?? 'Kembali' }}"
   aria-label="{{ $teks ?? 'Kembali' }}"
   data-kembali="{{ ($tetap ?? false) ? 'tetap' : 'riwayat' }}">
    <i class="bi bi-arrow-left"></i>
</a>
