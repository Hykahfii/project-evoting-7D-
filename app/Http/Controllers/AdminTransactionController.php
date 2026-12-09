<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\Package;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminTransactionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        $transactions = $isSuperAdmin
            ? Transaction::with(['user', 'package', 'verifier'])->latest('id')->get()
            : Transaction::with(['package'])->where('user_id', $user->id)->latest('id')->get();

        $packages = Package::orderBy('price')->get();
        $userElection = $user->activeElection();

        return view('admin.transaksi', compact(
            'isSuperAdmin',
            'transactions',
            'packages',
            'userElection'
        ));
    }

    public function verify(Transaction $transaction)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin yang dapat memverifikasi transaksi.');
        }

        if ($transaction->isPaid()) {
            return back()->with('info', "Transaksi {$transaction->invoice_code} sudah lunas.");
        }

        DB::transaction(function () use ($transaction) {
            $transaction->update([
                'status' => 'paid',
                'paid_at' => now(),
                'verified_by' => Auth::id(),
                'notes' => 'Diverifikasi Lunas oleh Super Admin.',
            ]);

            $existing = Election::where('user_id', $transaction->user_id)
                ->where('is_active', true)
                ->latest('id')
                ->first();

            if ($existing) {
                $existing->update([
                    'package_id' => $transaction->package_id,
                    'transaction_id' => $transaction->id,
                    'school_name' => $transaction->school_name,
                    'title' => $transaction->election_title,
                ]);
            } else {
                Election::create([
                    'user_id' => $transaction->user_id,
                    'package_id' => $transaction->package_id,
                    'transaction_id' => $transaction->id,
                    'title' => $transaction->election_title,
                    'slug' => Str::slug($transaction->school_name . '-' . now()->format('Y') . '-' . Str::random(4)),
                    'school_name' => $transaction->school_name,
                    'period' => '2026/2027',
                    'location' => $transaction->school_name,
                    'start_time' => '2026-12-15 07:00:00',
                    'end_time' => '2026-12-18 23:59:59',
                    'panitia_token' => 'PANITIA-' . strtoupper(Str::random(6)),
                    'is_active' => true,
                    'is_result_published' => false,
                ]);
            }
        });

        return back()->with('success', "Transaksi {$transaction->invoice_code} berhasil diverifikasi Lunas & paket Panitia sudah diaktifkan!");
    }

    public function cancel(Transaction $transaction)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403);
        }

        if ($transaction->isPaid()) {
            return back()->with('error', 'Transaksi yang sudah lunas tidak dapat dibatalkan.');
        }

        $transaction->update([
            'status' => 'cancelled',
            'notes' => 'Dibatalkan oleh Super Admin.',
        ]);

        return back()->with('success', "Transaksi {$transaction->invoice_code} telah dibatalkan.");
    }

    public function updatePackage(Request $request, Package $package)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:0'],
            'max_voters' => ['required', 'integer', 'min:1'],
            'max_candidates' => ['required', 'integer', 'min:1'],
            'tagline' => ['nullable', 'string', 'max:200'],
        ]);

        $package->update($data);

        return back()->with('success', "Pengaturan {$package->name} berhasil diperbarui.");
    }
}
