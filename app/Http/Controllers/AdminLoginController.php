<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isSuperAdmin()) {
                return redirect()->route('AdminDashboard');
            }

            if ($user->isPanitia()) {
                return $user->activeElection()
                    ? redirect()->route('panitia.paslon.index')
                    : redirect()->to(route('Home') . '#paket-langganan');
            }
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Hanya akun dengan role superadmin yang boleh login melalui endpoint ini.
        $credentials['role'] = 'superadmin';

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $request->session()->forget([
                'voting_role',
                'voter_token_id',
                'election_id',
                'active_token_code',
                'voter_name',
                'voter_kelas',
            ]);

            return redirect()->intended(route('AdminDashboard'))
                ->with('success', 'Selamat datang, Super Admin!');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password salah, atau akun bukan Super Admin.',
            ])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('AdminLogin')
            ->with('success', 'Anda telah keluar dari akun Super Admin.');
    }
}
