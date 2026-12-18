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
    /**
     * Daftar transaksi, ringkasan, pencarian, dan filter.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:pending,proof_uploaded,paid,cancelled'],
            'date_from' => ['nullable', 'date'],
            'date_to' => [
                'nullable',
                'date',
                'after_or_equal:date_from',
            ],
        ]);

        $search = trim($validated['search'] ?? '');
        $status = $validated['status'] ?? '';
        $dateFrom = $validated['date_from'] ?? '';
        $dateTo = $validated['date_to'] ?? '';

        $query = Transaction::query()
            ->with(['user', 'package', 'verifier']);

        if (!$isSuperAdmin) {
            $query->where('user_id', $user->id);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_code', 'like', "%{$search}%")
                    ->orWhere('school_name', 'like', "%{$search}%")
                    ->orWhere('election_title', 'like', "%{$search}%")
                    ->orWhere('payment_method', 'like', "%{$search}%")
                    ->orWhere('sender_name', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($status === 'proof_uploaded') {
            $query->where('status', 'pending')
                ->whereNotNull('payment_proof')
                ->where('payment_proof', '!=', '');
        } elseif ($status !== '') {
            $query->where('status', $status);
        }

        if ($dateFrom !== '') {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo !== '') {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $transactions = $query->latest('id')->get();

        $summary = null;

        if ($isSuperAdmin) {
            $summary = [
                'total' => Transaction::count(),
                'pending' => Transaction::where('status', 'pending')->count(),
                'proof_uploaded' => Transaction::where('status', 'pending')
                    ->whereNotNull('payment_proof')
                    ->where('payment_proof', '!=', '')
                    ->count(),
                'paid' => Transaction::where('status', 'paid')->count(),
                'cancelled' => Transaction::where('status', 'cancelled')->count(),
                'revenue' => Transaction::where('status', 'paid')->sum('amount'),
            ];
        }

        $packages = Package::orderBy('price')->get();
        $userElection = $user->activeElection();

        return view('admin.transaksi', compact(
            'isSuperAdmin',
            'transactions',
            'packages',
            'userElection',
            'summary',
            'search',
            'status',
            'dateFrom',
            'dateTo'
        ));
    }

    /**
     * Verifikasi pembayaran oleh Super Admin.
     */
    public function verify(Transaction $transaction)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin yang dapat memverifikasi transaksi.');
        }

        if ($transaction->isPaid()) {
            return back()->with(
                'info',
                "Transaksi {$transaction->invoice_code} sudah lunas."
            );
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
                    'slug' => Str::slug(
                        $transaction->school_name . '-' .
                        now()->format('Y') . '-' .
                        Str::random(4)
                    ),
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

        return back()->with(
            'success',
            "Transaksi {$transaction->invoice_code} berhasil diverifikasi Lunas & paket Panitia sudah diaktifkan!"
        );
    }

    /**
     * Membatalkan transaksi.
     */
    public function cancel(Transaction $transaction)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403);
        }

        if ($transaction->isPaid()) {
            return back()->with(
                'error',
                'Transaksi yang sudah lunas tidak dapat dibatalkan.'
            );
        }

        $transaction->update([
            'status' => 'cancelled',
            'notes' => 'Dibatalkan oleh Super Admin.',
        ]);

        return back()->with(
            'success',
            "Transaksi {$transaction->invoice_code} telah dibatalkan."
        );
    }

    /**
     * Memperbarui pengaturan paket.
     */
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

        return back()->with(
            'success',
            "Pengaturan {$package->name} berhasil diperbarui."
        );
    }
}
