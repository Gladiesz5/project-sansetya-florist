<?php

$wa = preg_replace('/\D+/', '', (string) env('TOKO_WHATSAPP', '6281213673962'));
if (str_starts_with($wa, '0')) {
    $wa = '62' . substr($wa, 1);
}

return [
    // Kategori produk & custom order (nama => ikon Bootstrap Icons)
    'kategori'  => [
        'Fresh Flower' => 'bi-flower1',
        'Uang'         => 'bi-cash-stack',
        'Artificial'   => 'bi-flower2',
        'Vas Bunga'    => 'bi-flower3',
        'Bloom Box'    => 'bi-gift',
    ],
    'whatsapp'  => 'https://wa.me/' . $wa . '?text=' . rawurlencode('Halo Sansetya Florist, saya ingin bertanya.'),
    'maps'      => env('TOKO_MAPS_URL', 'https://maps.app.goo.gl/b4VHGk9Bdy8dFsbu7'),
    'instagram' => env('TOKO_INSTAGRAM_URL', 'https://www.instagram.com/sansetya_florist.id?fqnt=OHppZnFvenNobTZy'),
    'tiktok'    => env('TOKO_TIKTOK_URL', 'https://www.tiktok.com/@bukett_jogja?_r=1&_t=ZS-9CIxhPjdMjU'),
];
