<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pembayaran;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class PembayaranController extends Controller
{
    // Konfigurasi Midtrans
    private function konfigurasiMidtrans()
    {
        Config::$serverKey = config('services.midtrans.server_key');

        Config::$isProduction = config(
            'services.midtrans.is_production'
        );

        Config::$isSanitized = config(
            'services.midtrans.is_sanitized'
        );

        Config::$is3ds = config(
            'services.midtrans.is_3ds'
        );
    }

    // Membuat transaksi pembayaran
    public function bayar($id)
    {
        $idPelanggan = session('id_pelanggan');

        $this->konfigurasiMidtrans();

        try {

            $hasil = DB::transaction(function () use (
                $id,
                $idPelanggan
            ) {

                // Mengambil pesanan milik pelanggan
                $pesanan = Pesanan::where('IdPesanan', $id)
                    ->where('IdPelanggan', $idPelanggan)
                    ->lockForUpdate()
                    ->first();

                if (!$pesanan) {
                    abort(404, 'Pesanan tidak ditemukan.');
                }

                // Memastikan pesanan dapat dibayar
                if (
                    $pesanan->StatusPesanan !==
                    'MenungguPembayaran'
                ) {
                    return [
                        'error' => 'Pesanan belum dapat dibayar.'
                    ];
                }

                // Memastikan Custom Order telah disetujui
                if ($pesanan->JenisPesanan === 'Custom') {

                    $custom = $pesanan->customOrder;

                    if (
                        !$custom ||
                        $custom->StatusCustom !== 'Disetujui'
                    ) {
                        return [
                            'error' =>
                                'Custom Order belum disetujui admin.'
                        ];
                    }
                }

                // Memastikan total harga valid
                if (
                    $pesanan->TotalHarga <= 0 ||
                    floor((float) $pesanan->TotalHarga) !=
                    (float) $pesanan->TotalHarga
                ) {
                    return [
                        'error' => 'Total harga pesanan tidak valid.'
                    ];
                }

                // Memeriksa pembayaran yang sudah berhasil
                $sudahDibayar = Pembayaran::where(
                    'IdPesanan',
                    $pesanan->IdPesanan
                )
                    ->where('StatusPembayaran', 'Success')
                    ->exists();

                if ($sudahDibayar) {
                    return [
                        'error' => 'Pesanan sudah dibayar.'
                    ];
                }

                // Memeriksa transaksi yang masih pending
                $pembayaran = Pembayaran::where(
                    'IdPesanan',
                    $pesanan->IdPesanan
                )
                    ->where('StatusPembayaran', 'Pending')
                    ->orderByDesc('IdPembayaran')
                    ->first();

                if ($pembayaran) {

                    // Memeriksa status langsung ke Midtrans
                    try {

                        $status = Transaction::status(
                            $pembayaran->OrderIdMidtrans
                        );

                        $this->perbaruiStatus(
                            $pesanan,
                            $pembayaran,
                            $status
                        );

                        $pembayaran->refresh();

                    } catch (\Exception $e) {

                        // Status 404 dapat terjadi apabila
                        // metode pembayaran belum dipilih
                        if (
                            (int) $e->getCode() !== 404 &&
                            !str_contains(
                                $e->getMessage(),
                                '404'
                            )
                        ) {
                            throw $e;
                        }
                    }

                    if (
                        $pembayaran->StatusPembayaran ===
                        'Success'
                    ) {
                        return [
                            'sukses' =>
                                'Pembayaran sudah berhasil.'
                        ];
                    }

                    // Menggunakan kembali token pending
                    if (
                        $pembayaran->StatusPembayaran ===
                        'Pending'
                    ) {

                        if ($pembayaran->SnapToken) {
                            return [
                                'pesanan' => $pesanan,
                                'snapToken' =>
                                    $pembayaran->SnapToken,
                            ];
                        }

                        return [
                            'error' =>
                                'Transaksi sebelumnya masih perlu diperiksa.'
                        ];
                    }
                }

                // Mengambil data pelanggan
                $pelanggan = Pelanggan::findOrFail(
                    $idPelanggan
                );

                // Menghitung percobaan pembayaran
                $percobaan = Pembayaran::where(
                    'IdPesanan',
                    $pesanan->IdPesanan
                )->count() + 1;

                // Membuat Order ID Midtrans
                $orderId = 'ORDER-PSN-TEST-' . str_pad(
                    (string) $pesanan->IdPesanan,
                    3,
                    '0',
                    STR_PAD_LEFT
                );

                // Tambahan nomor untuk pembayaran ulang
                if ($percobaan > 1) {
                    $orderId .= '-' . str_pad(
                        (string) $percobaan,
                        3,
                        '0',
                        STR_PAD_LEFT
                    );
                }

                // Parameter transaksi Midtrans
                $params = [

                    'transaction_details' => [
                        'order_id' => $orderId,

                        'gross_amount' =>
                            (int) $pesanan->TotalHarga,
                    ],

                    'customer_details' => [
                        'first_name' => $pelanggan->Nama,

                        'email' => $pelanggan->Email,

                        'phone' => $pelanggan->NoWhatsapp,
                    ],

                    'item_details' => [
                        [
                            'id' => 'PESANAN-' .
                                $pesanan->IdPesanan,

                            'price' =>
                                (int) $pesanan->TotalHarga,

                            'quantity' => 1,

                            'name' =>
                                'Pesanan Sansetya Florist',
                        ],
                    ],

                    'callbacks' => [
                        'finish' => route(
                            'riwayat.detail',
                            $pesanan->IdPesanan
                        ),
                    ],

                ];

                // Meminta Snap Token dari Midtrans
                $snapToken = Snap::getSnapToken($params);

                // Menyimpan transaksi ke database
                Pembayaran::create([
                    'IdPesanan' => $pesanan->IdPesanan,

                    'OrderIdMidtrans' => $orderId,

                    'SnapToken' => $snapToken,

                    'Metode' => null,

                    'StatusPembayaran' => 'Pending',
                ]);

                return [
                    'pesanan' => $pesanan,
                    'snapToken' => $snapToken,
                ];

            });

        } catch (
            \Symfony\Component\HttpKernel\Exception\HttpException $e
        ) {

            throw $e;

        } catch (\Exception $e) {

            report($e);

            return redirect()
                ->route('riwayat.detail', $id)
                ->with(
                    'error',
                    'Gagal memproses pembayaran. Silakan coba kembali.'
                );
        }

        if (isset($hasil['error'])) {

            return redirect()
                ->route('riwayat.detail', $id)
                ->with('error', $hasil['error']);
        }

        if (isset($hasil['sukses'])) {

            return redirect()
                ->route('riwayat.detail', $id)
                ->with('sukses', $hasil['sukses']);
        }

        return view('pelanggan.pembayaran', [
            'pesanan' => $hasil['pesanan'],

            'snapToken' => $hasil['snapToken'],
        ]);
    }

    // Menerima notifikasi pembayaran dari Midtrans
    public function webhook(Request $request)
    {
        $this->konfigurasiMidtrans();

        // Validasi data notifikasi
        $data = $request->validate([
            'order_id' => ['required', 'string', 'max:100'],
            'status_code' => ['required', 'string'],
            'gross_amount' => ['required', 'string', 'numeric'],
            'signature_key' => ['required', 'string'],
        ]);

        // Mengambil Signature Secret Key Midtrans
$signatureSecretKey = config(
    'services.midtrans.signature_secret_key'
);

// Memastikan Signature Secret Key tersedia
if (empty($signatureSecretKey)) {
    return response()->json([
        'message' => 'Signature Secret Key belum dikonfigurasi.'
    ], 500);
}

// Menghitung signature Midtrans
$signature = hash(
    'sha512',
    $data['order_id'] .
    $data['status_code'] .
    $data['gross_amount'] .
    $signatureSecretKey
);

        // Menolak notifikasi dengan signature tidak valid
        if (
            !hash_equals(
                $signature,
                $data['signature_key']
            )
        ) {
            return response()->json([
                'message' => 'Signature Midtrans tidak valid.'
            ], 403);
        }

        try {

            // Memastikan status langsung ke server Midtrans
            $status = Transaction::status(
                $data['order_id']
            );

            $dataPembayaran = Pembayaran::where(
                'OrderIdMidtrans',
                $data['order_id']
            )->first();

            if (!$dataPembayaran) {

                return response()->json([
                    'message' => 'Pembayaran tidak ditemukan.'
                ], 404);
            }

            DB::transaction(function () use (
                $dataPembayaran,
                $status
            ) {

                // Mengunci pesanan
                $pesanan = Pesanan::where(
                    'IdPesanan',
                    $dataPembayaran->IdPesanan
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                // Mengunci transaksi pembayaran
                $pembayaran = Pembayaran::where(
                    'IdPembayaran',
                    $dataPembayaran->IdPembayaran
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                $this->perbaruiStatus(
                    $pesanan,
                    $pembayaran,
                    $status
                );
            });

            return response()->json([
                'message' => 'Notifikasi berhasil diproses.'
            ], 200);

        } catch (\Exception $e) {

            report($e);

            return response()->json([
                'message' => 'Notifikasi gagal diproses.'
            ], 500);
        }
    }

    // Memperbarui status pembayaran dan pesanan
    private function perbaruiStatus(
        Pesanan $pesanan,
        Pembayaran $pembayaran,
        $status
    ) {

        // Memastikan Order ID sesuai
        if (
            ($status->order_id ?? null) !==
            $pembayaran->OrderIdMidtrans
        ) {
            throw new \RuntimeException(
                'Order ID Midtrans tidak sesuai.'
            );
        }

        // Memastikan nominal pembayaran sesuai
        if (
            !isset($status->gross_amount) ||
            (float) $status->gross_amount !==
            (float) $pesanan->TotalHarga
        ) {
            throw new \RuntimeException(
                'Nominal pembayaran tidak sesuai.'
            );
        }

        // Pembayaran berhasil tidak boleh kembali pending
        if (
            $pembayaran->StatusPembayaran === 'Success'
        ) {
            return;
        }

        $statusTransaksi = $status->transaction_status ?? '';

        $statusFraud = $status->fraud_status ?? null;

        $metode = $status->payment_type ?? null;

        // Menyimpan metode pembayaran
        if ($metode) {
            $pembayaran->Metode = $metode;
        }

        // Pembayaran berhasil
        if (
            $statusTransaksi === 'settlement' ||
            (
                $statusTransaksi === 'capture' &&
                $statusFraud === 'accept'
            )
        ) {

            $pembayaran->StatusPembayaran = 'Success';

            // Hanya pesanan menunggu pembayaran
            // yang dapat diubah menjadi Dibayar
            if (
                $pesanan->StatusPesanan ===
                'MenungguPembayaran'
            ) {
                $pesanan->StatusPesanan = 'Dibayar';

                $pesanan->save();
            }

        // Pembayaran kedaluwarsa
        } elseif ($statusTransaksi === 'expire') {

            $pembayaran->StatusPembayaran = 'Expired';

        // Pembayaran gagal atau dibatalkan
        } elseif (
            in_array(
                $statusTransaksi,
                ['deny', 'cancel', 'failure'],
                true
            ) ||
            (
                $statusTransaksi === 'capture' &&
                $statusFraud === 'deny'
            )
        ) {

            $pembayaran->StatusPembayaran = 'Failed';

        // Pembayaran masih menunggu
        } elseif (
            $statusTransaksi === 'pending' ||
            (
                $statusTransaksi === 'capture' &&
                $statusFraud === 'challenge'
            )
        ) {

            if (
                $pembayaran->StatusPembayaran ===
                'Pending'
            ) {
                $pembayaran->StatusPembayaran = 'Pending';
            }
        }

        $pembayaran->save();
    }
}