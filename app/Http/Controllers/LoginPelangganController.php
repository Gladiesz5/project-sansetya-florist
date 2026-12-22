<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginPelangganController extends Controller
{
    // Menampilkan halaman login
    public function index()
    {
        return view('pelanggan.login');
    }

    // Menampilkan halaman registrasi
    public function formRegister()
    {
        return view('pelanggan.register');
    }

    // Memproses registrasi pelanggan
    public function register(Request $request)
    {
        $request->validate([
            'nama'        => ['required', 'max:50', 'regex:/^[A-Za-z ]+$/'],
            'email'       => ['required', 'email', 'max:100', 'unique:pelanggan,Email'],
            'no_whatsapp' => ['required', 'regex:/^(08|62)[0-9]{8,11}$/'],
            'password'    => ['required', 'min:8', 'regex:/^(?=.*[A-Za-z])(?=.*[0-9]).+$/', 'confirmed'],
        ], [
            'nama.required'        => 'Nama wajib diisi',
            'nama.max'             => 'Nama tidak valid',
            'nama.regex'           => 'Nama tidak valid',
            'email.required'       => 'Email wajib diisi',
            'email.email'          => 'Email tidak valid',
            'email.max'            => 'Email tidak valid',
            'email.unique'         => 'Email sudah digunakan',
            'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi',
            'no_whatsapp.regex'    => 'Nomor WhatsApp tidak valid',
            'password.required'    => 'Password wajib diisi',
            'password.min'         => 'Password tidak valid, minimal 8 karakter, mengandung huruf dan angka',
            'password.regex'       => 'Password tidak valid, minimal 8 karakter, mengandung huruf dan angka',
            'password.confirmed'   => 'Konfirmasi password tidak sama',
        ]);

        $pelanggan = new Pelanggan();

        $pelanggan->Nama = $request->nama;
        $pelanggan->Email = $request->email;
        $pelanggan->NoWhatsapp = $request->no_whatsapp;
        $pelanggan->Password = Hash::make($request->password);

        $pelanggan->save();

        return redirect('/login-pelanggan')
            ->with('sukses', 'Registrasi berhasil! Silakan login.');
    }

    // Memproses login pelanggan
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Email tidak valid',
            'password.required' => 'Password wajib diisi',
        ]);

        $pelanggan = Pelanggan::where('Email', $request->email)->first();

        if (!$pelanggan || !Hash::check(
            $request->password,
            $pelanggan->Password
        )) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Email atau password salah');
        }

        $request->session()->regenerate();

        session([
            'id_pelanggan' => $pelanggan->IdPelanggan
        ]);

        // Keranjang yang dibuat sebelum login dihubungkan ke akun pelanggan
        Keranjang::hubungkanKeAkun(session('token_keranjang'), $pelanggan->IdPelanggan);
        session()->forget('token_keranjang');

        return redirect()->intended(route('katalog.index'))
            ->with('sukses', 'Berhasil login. Selamat datang!');
    }

    // Logout pelanggan
// Logout pelanggan
public function logout(Request $request)
{
    $request->session()->forget([
        'id_pelanggan',
        'checkout_produk',
        'url.intended',
        'token_keranjang'
    ]);

    $request->session()->regenerate();
    $request->session()->regenerateToken();

    return redirect()->route('katalog.index')
        ->with('sukses', 'Anda berhasil logout.');
}
}
