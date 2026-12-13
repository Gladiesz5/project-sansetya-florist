<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginAdminController extends Controller
{
    public function index()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        if (!$request->filled('username') || !$request->filled('password')) {
            return back()->withInput($request->only('username'))
                ->with('error', 'Username dan password wajib diisi');
        }

        $admin = Admin::cariByUsername($request->username);

        if (!$admin || !Hash::check($request->password, $admin->Password)) {
            return back()->withInput($request->only('username'))
                ->with('error', 'Username atau password salah');
        }

        $request->session()->regenerate();
        session(['id_admin' => $admin->IdAdmin, 'username_admin' => $admin->Username]);

        return redirect('/admin/dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin/login')->with('sukses', 'Anda berhasil logout');
    }

    public function formGantiPassword()
    {
        return view('admin.ganti_password');
    }

    public function gantiPassword(Request $request)
    {
        $lama = $request->password_lama;
        $baru = $request->password_baru;
        $konf = $request->konfirmasi_password;

        if (!$lama || !$baru || !$konf) {
            return back()->with('error', 'Semua kolom wajib diisi');
        }

        $admin = Admin::find(session('id_admin'));

        if (!$admin || !Hash::check($lama, $admin->Password)) {
            return back()->with('error', 'Password lama salah');
        }

        if (strlen($baru) < 8 || !preg_match('/[A-Za-z]/', $baru) || !preg_match('/[0-9]/', $baru) || $baru === $lama) {
            return back()->with('error', 'Password baru minimal 8 karakter, mengandung huruf dan angka, dan tidak boleh sama dengan password lama');
        }

        if ($baru !== $konf) {
            return back()->with('error', 'Konfirmasi password tidak sama');
        }

        $admin->Password = Hash::make($baru);
        $admin->save();

        return redirect('/admin/dashboard')->with('sukses', 'Password berhasil diubah');
    }
}