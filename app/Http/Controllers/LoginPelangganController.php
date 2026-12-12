<?php

namespace App\Http\Controllers;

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
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:pelanggan,Email',
            'no_whatsapp' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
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
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $pelanggan = Pelanggan::where('Email', $request->email)->first();

        if (!$pelanggan || !Hash::check(
            $request->password,
            $pelanggan->Password
        )) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Email atau password salah.');
        }

        $request->session()->regenerate();

        session([
            'id_pelanggan' => $pelanggan->IdPelanggan
        ]);

        return redirect()->intended('/')
            ->with('sukses', 'Berhasil login. Selamat datang!');
    }

    // Logout pelanggan
    public function logout(Request $request)
    {
        $request->session()->forget('id_pelanggan');

        $request->session()->regenerateToken();

        return redirect('/')
            ->with('sukses', 'Anda berhasil logout.');
    }
}
