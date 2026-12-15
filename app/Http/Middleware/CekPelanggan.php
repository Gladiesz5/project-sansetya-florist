<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekPelanggan
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('id_pelanggan')) {
            // Setelah login, pelanggan dikembalikan ke halaman yang tadi dibuka
            if ($request->isMethod('GET')) {
                session(['url.intended' => $request->fullUrl()]);
            }

            return redirect('/login-pelanggan')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        return $next($request);
    }
}
