<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\ResetPassword;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * SSF-003 Lupa password (reset password) pelanggan.
 * Tautan reset dikirim lewat SMTP, berlaku satu kali dan maksimal 60 menit.
 */
class LupaPasswordController extends Controller
{
    private const MENIT_BERLAKU = 60;

    private const PESAN_TAUTAN_TIDAK_VALID = 'Tautan tidak valid atau kadaluwarsa, silakan minta tautan baru';
    private const PESAN_PASSWORD_BARU = 'Password baru wajib diisi, minimal 8 karakter, mengandung huruf dan angka';

    // Halaman input email
    public function formEmail()
    {
        return view('pelanggan.lupa_password');
    }

    // Mengecek email, membuat token, lalu mengirim tautan reset
    public function kirimTautan(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'max:100'],
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email'    => 'Email tidak valid',
            'email.max'      => 'Email tidak valid',
        ]);

        $pelanggan = Pelanggan::where('Email', $request->email)->first();

        if (!$pelanggan) {
            return back()->withInput()->withErrors(['email' => 'Email tidak terdaftar']);
        }

        // Token asli hanya dikirim lewat email; yang disimpan di database adalah hash-nya
        $token = Str::random(64);

        $reset = ResetPassword::create([
            'IdPelanggan'  => $pelanggan->IdPelanggan,
            'Token'        => hash('sha256', $token),
            'ExpiredAt'    => now()->addMinutes(self::MENIT_BERLAKU),
            'SudahDipakai' => 0,
        ]);

        $tautan = url('/reset-password/' . $token);

        try {
            Mail::send('emails.reset_password', [
                'nama'   => $pelanggan->Nama,
                'tautan' => $tautan,
                'menit'  => self::MENIT_BERLAKU,
            ], function ($pesan) use ($pelanggan) {
                $pesan->to($pelanggan->Email, $pelanggan->Nama)
                      ->subject('Reset Password Sansetya Florist');
            });
        } catch (\Throwable $e) {
            report($e);
            $reset->delete();

            return back()->withInput()
                ->withErrors(['email' => 'Tautan reset gagal dikirim, silakan coba lagi']);
        }

        // Mode pengembangan (MAIL_MAILER=log): email tidak benar-benar terkirim, jadi tautan
        // dicatat utuh di log dan ditampilkan di halaman agar bisa langsung dicoba.
        if (config('mail.default') === 'log') {
            Log::info('[Reset password] Tautan untuk ' . $pelanggan->Email . ': ' . $tautan);

            return redirect('/lupa-password')
                ->with('sukses', 'Tautan reset password telah dikirim ke email Anda. Tautan berlaku '
                    . self::MENIT_BERLAKU . ' menit.')
                ->with('tautan_dev', $tautan);
        }

        return redirect('/lupa-password')
            ->with('sukses', 'Tautan reset password telah dikirim ke email Anda. Tautan berlaku '
                . self::MENIT_BERLAKU . ' menit.');
    }

    // Memeriksa tautan lalu menampilkan halaman password baru
    public function formReset($token)
    {
        if (!$this->cariResetValid($token)) {
            return redirect('/lupa-password')->with('error', self::PESAN_TAUTAN_TIDAK_VALID);
        }

        return view('pelanggan.reset_password', ['token' => $token]);
    }

    // Memvalidasi password baru lalu menyimpannya
    public function simpan(Request $request)
    {
        $reset = $this->cariResetValid((string) $request->token);

        if (!$reset) {
            return redirect('/lupa-password')->with('error', self::PESAN_TAUTAN_TIDAK_VALID);
        }

        $request->validate([
            'password' => ['required', 'min:8', 'regex:/^(?=.*[A-Za-z])(?=.*[0-9]).+$/'],
        ], [
            'password.required' => self::PESAN_PASSWORD_BARU,
            'password.min'      => self::PESAN_PASSWORD_BARU,
            'password.regex'    => self::PESAN_PASSWORD_BARU,
        ]);

        DB::transaction(function () use ($reset, $request) {
            $pelanggan = Pelanggan::find($reset->IdPelanggan);
            $pelanggan->Password = Hash::make($request->password);
            $pelanggan->save();

            // Tautan ini dan semua tautan lain milik pelanggan yang sama tidak bisa dipakai lagi
            ResetPassword::where('IdPelanggan', $reset->IdPelanggan)->update(['SudahDipakai' => 1]);
        });

        return redirect('/login-pelanggan')
            ->with('sukses', 'Password berhasil diubah, silakan login dengan password baru.');
    }

    // Token valid jika ada, belum dipakai, dan belum lewat batas waktu
    private function cariResetValid($token)
    {
        if (!$token) {
            return null;
        }

        return ResetPassword::where('Token', hash('sha256', $token))
            ->where('SudahDipakai', 0)
            ->where('ExpiredAt', '>', now())
            ->first();
    }
}
