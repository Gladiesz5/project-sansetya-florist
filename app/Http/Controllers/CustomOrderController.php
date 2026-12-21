<?php

namespace App\Http\Controllers;

use App\Models\CustomOrder;
use App\Models\Notifikasi;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Services\WhatsappService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * SSF-004 Custom Order (pelanggan harus login, dijaga middleware cek.pelanggan)
 */
class CustomOrderController extends Controller
{
    private const PESAN_NAMA_TELEPON  = 'Nama dan nomor telepon wajib diisi dengan benar';
    private const PESAN_TANGGAL_JAM   = 'Tanggal dan jam wajib diisi dan tidak boleh sebelum waktu sekarang';

    // Menampilkan formulir custom order beserta pilihan metode penerimaan
    public function index()
    {
        return view('custom_order.form', [
            'pelanggan' => Pelanggan::find(session('id_pelanggan')),
        ]);
    }

    // Memvalidasi isian, menyimpan permintaan, lalu mengirim notifikasi WhatsApp
    public function kirim(Request $request)
    {
        $metode = $request->metode_penerimaan;

        $validator = Validator::make($request->all(), [
            'kategori'            => ['required', Rule::in(array_keys(config('toko.kategori')))],
            'metode_penerimaan'   => ['required', Rule::in(['Self Pick Up', 'Delivery'])],
            'nama_penerima'       => ['required', 'max:50', 'regex:/^[A-Za-z ]+$/'],
            'no_telepon'          => ['required', 'regex:/^(08|62)[0-9]{8,11}$/'],
            'alamat_pengiriman'   => [Rule::requiredIf($metode === 'Delivery'), 'nullable', 'max:255'],
            'tanggal'             => ['required', 'date_format:Y-m-d'],
            'jam'                 => ['required', 'date_format:H:i'],
            'deskripsi_rangkaian' => ['required', 'max:500'],
            'warna'               => ['nullable', 'max:50'],
            'ucapan'              => ['nullable', 'max:255'],
        ], [
            'kategori.required'          => 'Pilih kategori custom order',
            'kategori.in'                => 'Pilih kategori custom order',
            'metode_penerimaan.required' => 'Pilih metode penerimaan',
            'metode_penerimaan.in'       => 'Pilih metode penerimaan',
            'nama_penerima.required'     => self::PESAN_NAMA_TELEPON,
            'nama_penerima.max'          => self::PESAN_NAMA_TELEPON,
            'nama_penerima.regex'        => self::PESAN_NAMA_TELEPON,
            'no_telepon.required'        => self::PESAN_NAMA_TELEPON,
            'no_telepon.regex'           => self::PESAN_NAMA_TELEPON,
            'alamat_pengiriman.required' => 'Alamat pengiriman wajib diisi',
            'alamat_pengiriman.max'      => 'Alamat pengiriman maksimal 255 karakter',
            'tanggal.required'           => self::PESAN_TANGGAL_JAM,
            'tanggal.date_format'        => self::PESAN_TANGGAL_JAM,
            'jam.required'               => self::PESAN_TANGGAL_JAM,
            'jam.date_format'            => self::PESAN_TANGGAL_JAM,
            'deskripsi_rangkaian.required' => 'Deskripsi rangkaian wajib diisi',
            'deskripsi_rangkaian.max'      => 'Deskripsi rangkaian maksimal 500 karakter',
            'warna.max'                  => 'Warna maksimal 50 karakter',
            'ucapan.max'                 => 'Ucapan maksimal 255 karakter',
        ]);

        // Tanggal dan jam tidak boleh sebelum waktu sekarang
        $validator->after(function ($v) use ($request) {
            if ($v->errors()->has('tanggal') || $v->errors()->has('jam')) {
                return;
            }

            $waktu = Carbon::createFromFormat('Y-m-d H:i', $request->tanggal . ' ' . $request->jam);

            if ($waktu->lt(now()->startOfMinute())) {
                $v->errors()->add('tanggal', self::PESAN_TANGGAL_JAM);
            }
        });

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $pelanggan = Pelanggan::find(session('id_pelanggan'));
        $delivery  = $metode === 'Delivery';

        // Simpan pesanan berjenis Custom beserta data custom order
        try {
            $pesanan = DB::transaction(function () use ($request, $pelanggan, $delivery, $metode) {
                $pesanan = new Pesanan();
                $pesanan->forceFill([
                    'IdPelanggan'       => $pelanggan->IdPelanggan,
                    'NomorPesanan'      => $this->buatNomorPesanan(),
                    'JenisPesanan'      => 'Custom',
                    'Tanggal'           => now(),
                    'TotalHarga'        => null,
                    'MetodePenerimaan'  => $metode,
                    'NamaPenerima'      => trim($request->nama_penerima),
                    'NoTeleponPenerima' => $request->no_telepon,
                    'AlamatPengiriman'  => $delivery ? trim($request->alamat_pengiriman) : null,
                    'TanggalPenerimaan' => $request->tanggal,
                    'JamPenerimaan'     => $request->jam . ':00',
                    'StatusPesanan'     => 'MenungguPersetujuanAdmin',
                ])->save();

                CustomOrder::create([
                    'IdPesanan'          => $pesanan->IdPesanan,
                    'Kategori'           => $request->kategori,
                    'DeskripsiRangkaian' => trim($request->deskripsi_rangkaian),
                    'Warna'              => trim((string) $request->warna),
                    'Ucapan'             => $request->filled('ucapan') ? trim($request->ucapan) : null,
                    'StatusCustom'       => 'Menunggu',
                ]);

                return $pesanan;
            });
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Permintaan gagal disimpan, silakan coba lagi');
        }

        // Notifikasi "Permintaan Diterima"; jika gagal, permintaan tetap tersimpan
        $terkirim = $this->kirimNotifikasiDiterima($pesanan, $pelanggan, $delivery);

        $pesan = 'Permintaan custom order berhasil dikirim dan menunggu persetujuan admin.';
        if ($delivery) {
            $pesan .= ' Ongkos kirim akan dibahas admin bersama Anda melalui WhatsApp.';
        }

        if (!$terkirim) {
            return redirect('/riwayat-pesanan/' . $pesanan->IdPesanan)
                ->with('error', 'Permintaan terkirim, tetapi notifikasi WhatsApp gagal terkirim');
        }

        return redirect('/riwayat-pesanan/' . $pesanan->IdPesanan)->with('sukses', $pesan);
    }

    private function buatNomorPesanan()
    {
        do {
            $nomor = 'SST-' . now()->format('ymd') . '-' . strtoupper(Str::random(4));
        } while (Pesanan::where('NomorPesanan', $nomor)->exists());

        return $nomor;
    }

    private function kirimNotifikasiDiterima($pesanan, $pelanggan, $delivery)
    {
        $isi = "Halo {$pelanggan->Nama}, permintaan custom order Anda dengan nomor pesanan {$pesanan->NomorPesanan} "
             . 'telah kami terima dan sedang menunggu konfirmasi admin.';

        if ($delivery) {
            $isi .= ' Ongkos kirim akan dibahas bersama admin melalui WhatsApp.';
        }

        $berhasil = WhatsappService::kirim($pelanggan->NoWhatsapp, $isi);

        try {
            Notifikasi::create([
                'IdPesanan'       => $pesanan->IdPesanan,
                'JenisNotifikasi' => 'Permintaan Diterima',
                'IsiPesan'        => $isi,
                'TanggalKirim'    => now(),
                'StatusKirim'     => $berhasil ? 'Terkirim' : 'Gagal',
            ]);
        } catch (\Throwable $e) {
            // pencatatan gagal tidak boleh membatalkan permintaan yang sudah tersimpan
        }

        return $berhasil;
    }
}
