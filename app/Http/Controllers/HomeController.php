<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\Package;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        // Mengambil semua paket yang aktif.
        // Urutan berdasarkan ID agar paket tampil sesuai urutan penambahan.
        $packages = Package::where('is_active', true)
            ->orderBy('id', 'asc')
            ->get();

        // Mengambil pemilihan yang sedang aktif.
        $activeElection = Election::with('package')
            ->withCount([
                'candidates',
                'voterTokens',
                'votes'
            ])
            ->where('is_active', true)
            ->latest('id')
            ->first();

        // Mengambil pemilihan aktif milik pengguna yang sedang login.
        $userElection = Auth::check()
            ? Auth::user()->activeElection()
            : null;

        return view(
            'landing.home',
            compact(
                'packages',
                'activeElection',
                'userElection'
            )
        );
    }
}
