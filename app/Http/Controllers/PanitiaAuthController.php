<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PanitiaAuthController extends Controller
{
    /**
     * Menampilkan halaman login bersama.
     */
    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Super Admin menuju Dashboard Super Admin.
            if ($user->isSuperAdmin()) {
                return redirect()->route('AdminDashboard');
            }

            // Panitia tidak memiliki Dashboard.
            if ($user->isPanitia()) {
                if ($user->activeElection()) {
                    return redirect()->route('panitia.paslon.index');
                }

                return redirect()->to(route('Home') . '#paket-langganan');
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $activeTab = $request->query('tab', 'login');

        return view('landing.login-panitia', compact('activeTab'));
    }

    /**
     * Login bersama untuk Super Admin dan Panitia.
     */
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

        // Autentikasi tanpa membatasi role.
        if (!Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password tidak sesuai.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        // Bersihkan session peserta.
        $request->session()->forget([
            'voting_role',
            'voter_token_id',
            'election_id',
            'active_token_code',
            'voter_name',
            'voter_kelas',
        ]);

        $user = Auth::user();

        // SUPER ADMIN
        if ($user->isSuperAdmin()) {
            return redirect()->route('AdminDashboard')
                ->with('success', 'Selamat datang, Super Admin!');
        }

        // PANITIA
        if ($user->isPanitia()) {

            // Panitia dengan pemilihan aktif.
            if ($user->activeElection()) {
                return redirect()->route('panitia.paslon.index')
                    ->with(
                        'success',
                        'Selamat datang kembali, ' . $user->name . '!'
                    );
            }

            // Panitia belum memiliki pemilihan aktif.
            return redirect()->to(route('Home') . '#paket-langganan')
                ->with(
                    'info',
                    'Halo ' . $user->name .
                    '! Silakan pilih paket untuk mengaktifkan ruang pemilihan sekolahmu.'
                );
        }

        // Role selain Super Admin dan Panitia ditolak.
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('panitia.login')
            ->withErrors([
                'email' => 'Akun tidak memiliki hak akses.',
            ]);
    }

    /**
     * Registrasi akun Panitia.
     */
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

        return redirect()->to(route('Home') . '#paket-langganan')
            ->with(
                'success',
                'Akun Panitia berhasil dibuat! Silakan pilih paket untuk melanjutkan pembayaran QRIS.'
            );
    }

    /**
     * Logout akun Super Admin maupun Panitia.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('Home')
            ->with('success', 'Anda telah keluar dari akun.');
    }
}
