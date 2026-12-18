<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('AdminLogin')
                ->with('error', 'Silakan login menggunakan akun Super Admin terlebih dahulu.');
        }

        // Panel Admin (Drezoc) khusus Super Admin; Panitia tetap di halaman Landing.
        if (!Auth::user()->isSuperAdmin()) {
            return redirect()->route('panitia.paslon.index')
                ->with('info', 'Menu kelola pemilihan untuk Panitia tersedia langsung di halaman ini (tab Paslon & Token Peserta).');
        }

        return $next($request);
    }
}
