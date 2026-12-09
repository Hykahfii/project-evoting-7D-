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
        if (!Auth::check() || !Auth::user()->canViewLiveResults()) {
            return redirect()->route('panitia.login')
                ->with('error', 'Silakan login menggunakan akun Panitia atau Super Admin terlebih dahulu.');
        }

        return $next($request);
    }
}
