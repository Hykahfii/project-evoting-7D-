<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    /**
     * Daftar pelanggan/panitia.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $users = User::query()
            ->where('role', 'panitia')
            ->with([
                'transactions' => function ($query) {
                    $query->with('package')
                        ->latest('created_at');
                },
                'elections.package',
                'elections.voterTokens',
            ])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('school_name', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->get();

        return view('admin.pengguna.index', compact(
            'users',
            'search'
        ));
    }

    /**
     * Detail pelanggan/panitia.
     */
    public function show(User $user)
    {
        // Pastikan hanya akun panitia yang dapat ditampilkan.
        abort_unless($user->isPanitia(), 404);

        // Ambil data transaksi, paket, room, dan token.
        $user->load([
            'transactions' => function ($query) {
                $query->with('package')
                    ->latest('created_at');
            },
            'elections.package',
            'elections.voterTokens',
        ]);

        // Ambil transaksi terbaru.
        $transaction = $user->transactions->first();

        return view('admin.pengguna.show', compact(
            'user',
            'transaction'
        ));
    }
}
