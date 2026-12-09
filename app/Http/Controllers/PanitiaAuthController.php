<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PanitiaAuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('AdminDashboard');
        }

        $activeTab = $request->query('tab', 'login');
        return view('landing.login-panitia', compact('activeTab'));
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

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $request->session()->forget([
                'voting_role',
                'voter_token_id',
                'active_token_code',
                'voter_name',
                'voter_kelas',
            ]);

            $user = Auth::user();
            if ($user->isSuperAdmin() || $user->activeElection()) {
                return redirect()->intended(route('AdminDashboard'))
                    ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
            }

            return redirect()->intended(route('AdminDashboard'))
                ->with('info', 'Halo ' . $user->name . '! Pilih Paket A atau Paket B untuk mengaktifkan ruang pemilihan sekolahmu.');
        }

        return back()
            ->withErrors(['email' => 'Email atau password tidak sesuai.'])
            ->onlyInput('email');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'school_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap panitia wajib diisi.',
            'school_name.required' => 'Nama sekolah / organisasi wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan login.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'school_name' => $data['school_name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'panitia',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('Home') . '#paket-langganan')
            ->with('success', 'Akun Panitia berhasil dibuat! Sekarang pilih Paket A atau Paket B untuk melanjutkan pembayaran QRIS.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('Home')->with('success', 'Anda telah keluar dari akun.');
    }
}
