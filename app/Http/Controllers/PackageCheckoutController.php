<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\Package;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PackageCheckoutController extends Controller
{
    public function show(Package $package)
    {
        abort_unless($package->is_active, 404);

        $allPackages = Package::where('is_active', true)->orderBy('price')->get();
        $userElection = Auth::check() ? Auth::user()->activeElection() : null;
        $isUpgrade = $userElection && $userElection->package_id !== $package->id && $package->price > ($userElection->package->price ?? 0);
        $isCurrentPackage = $userElection && $userElection->package_id === $package->id;

        return view('landing.paket-checkout', compact(
            'package',
            'allPackages',
            'userElection',
            'isUpgrade',
            'isCurrentPackage'
        ));
    }

    public function checkout(Request $request, Package $package)
    {
        abort_unless($package->is_active, 404);

        $rules = [
            'school_name' => ['required', 'string', 'max:150'],
            'election_title' => ['required', 'string', 'max:180'],
        ];

        // Jika belum login, izinkan pendaftaran cepat Panitia langsung di halaman checkout
        if (!Auth::check()) {
            $rules['name'] = ['required', 'string', 'max:120'];
            $rules['email'] = ['required', 'email', 'max:150', 'unique:users,email'];
            $rules['password'] = ['required', 'string', 'min:6'];
        }

        $validated = $request->validate($rules, [
            'school_name.required' => 'Nama sekolah / organisasi wajib diisi.',
            'election_title.required' => 'Nama kegiatan pemilihan wajib diisi.',
            'name.required' => 'Nama penanggung jawab panitia wajib diisi.',
            'email.required' => 'Email panitia wajib diisi.',
            'email.unique' => 'Email sudah terdaftar. Silakan login panitia terlebih dahulu.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $transaction = DB::transaction(function () use ($validated, $package, $request) {
            if (!Auth::check()) {
                $user = User::create([
                    'name' => $validated['name'],
                    'school_name' => $validated['school_name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => 'panitia',
                ]);
                Auth::login($user);
                $request->session()->regenerate();
            } else {
                $user = Auth::user();
            }

            $invoiceCode = 'INV-EV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

            return Transaction::create([
                'invoice_code' => $invoiceCode,
                'user_id' => $user->id,
                'package_id' => $package->id,
                'school_name' => $validated['school_name'],
                'election_title' => $validated['election_title'],
                'amount' => $package->price,
                'payment_method' => 'QRIS',
                'status' => 'pending',
                'notes' => 'Order ' . $package->name . ' via QRIS.',
            ]);
        });

        return redirect()->route('payment.show', $transaction->invoice_code)
            ->with('info', 'Invoice QRIS berhasil dibuat! Silakan selesaikan pembayaran untuk membuka fitur ' . $package->name . '.');
    }

    public function payment(string $invoiceCode)
    {
        $transaction = Transaction::with(['package', 'user', 'election'])
            ->where('invoice_code', $invoiceCode)
            ->firstOrFail();

        if (!Auth::check() || (Auth::id() !== $transaction->user_id && !Auth::user()->isSuperAdmin())) {
            return redirect()->route('panitia.login')
                ->with('error', 'Silakan login dengan akun Panitia pemilik transaksi ini.');
        }

        $election = $transaction->user->activeElection();

        return view('landing.payment-qris', compact('transaction', 'election'));
    }

    public function confirmPayment(Request $request, string $invoiceCode)
    {
        $transaction = Transaction::with(['package', 'user'])
            ->where('invoice_code', $invoiceCode)
            ->firstOrFail();

        if (!Auth::check() || (Auth::id() !== $transaction->user_id && !Auth::user()->isSuperAdmin())) {
            abort(403);
        }

        if ($transaction->isPaid()) {
            return redirect()->route('payment.show', $transaction->invoice_code)
                ->with('success', 'Pembayaran ini sudah lunas dan paket sudah aktif.');
        }

        DB::transaction(function () use ($transaction) {
            $transaction->update([
                'status' => 'paid',
                'paid_at' => now(),
                'verified_by' => Auth::id(),
                'notes' => 'Pembayaran QRIS terkonfirmasi.',
            ]);

            $existingElection = Election::where('user_id', $transaction->user_id)
                ->where('is_active', true)
                ->latest('id')
                ->first();

            if ($existingElection) {
                // Upgrade atau perbarui paket yang terkunci pada pemilihan aktif panitia
                $existingElection->update([
                    'package_id' => $transaction->package_id,
                    'transaction_id' => $transaction->id,
                    'school_name' => $transaction->school_name,
                    'title' => $transaction->election_title,
                ]);
            } else {
                // Buat ruang pemilihan baru dan generate Token Panitia (berkali-kali pakai)
                $panitiaToken = 'PANITIA-' . strtoupper(Str::random(6));
                $slug = Str::slug($transaction->school_name . '-' . now()->format('Y') . '-' . Str::random(4));

                Election::create([
                    'user_id' => $transaction->user_id,
                    'package_id' => $transaction->package_id,
                    'transaction_id' => $transaction->id,
                    'title' => $transaction->election_title,
                    'slug' => $slug,
                    'school_name' => $transaction->school_name,
                    'period' => '2026/2027',
                    'location' => $transaction->school_name,
                    'start_time' => '2026-12-15 07:00:00',
                    'end_time' => '2026-12-18 23:59:59',
                    'panitia_token' => $panitiaToken,
                    'is_active' => true,
                    'is_result_published' => false,
                ]);
            }
        });

        return redirect()->route('payment.show', $transaction->invoice_code)
            ->with('success', 'Pembayaran QRIS Lunas! Fitur ' . $transaction->package->name . ' sekarang sudah terbuka dan terkunci untuk pemilihan sekolahmu.');
    }
}
