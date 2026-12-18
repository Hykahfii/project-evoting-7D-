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
use Illuminate\Validation\Rule;

class PackageCheckoutController extends Controller
{
    /**
     * Menampilkan halaman pilihan paket & metode pembayaran.
     */
    public function show(Package $package)
    {
        abort_unless($package->is_active, 404);

        $allPackages = Package::where('is_active', true)
            ->orderBy('price')
            ->get();

        $userElection = Auth::check()
            ? Auth::user()->activeElection()
            : null;

        $isUpgrade = $userElection
            && $userElection->package_id !== $package->id
            && $package->price > ($userElection->package->price ?? 0);

        $isCurrentPackage = $userElection
            && $userElection->package_id === $package->id;

        // Jika panitia sudah punya paket aktif, cegah bayar ulang paket yang sama / lebih rendah
        if ($userElection && !$isUpgrade) {
            if ($isCurrentPackage) {
                $paidTrx = Transaction::where('user_id', Auth::id())
                    ->where('election_id', $userElection->id)
                    ->where('status', 'paid')
                    ->latest('paid_at')
                    ->first();

                if ($paidTrx) {
                    return redirect()->route('payment.show', $paidTrx->invoice_code)
                        ->with('info', 'Paket ' . $package->name . ' Anda sudah aktif dan lunas. Anda tidak perlu membayar ulang.');
                }
            }

            return redirect()->route('panitia.paslon.index')
                ->with('info', 'Akun Anda sudah memiliki paket aktif (' . ($userElection->package->name ?? 'Aktif') . '). Pilih paket yang lebih tinggi jika ingin upgrade.');
        }

        $paymentGroups = Transaction::paymentMethods();

        return view('landing.paket-checkout', compact(
            'package',
            'allPackages',
            'userElection',
            'isUpgrade',
            'isCurrentPackage',
            'paymentGroups'
        ));
    }

    /**
     * Proses checkout dan pembuatan invoice dengan metode pembayaran pilihan Panitia.
     */
    public function checkout(Request $request, Package $package)
    {
        abort_unless($package->is_active, 404);

        // Cegah panitia yang sudah login membayar ulang paket aktif yang sama atau lebih rendah
        if (Auth::check()) {
            $activeElection = Auth::user()->activeElection();
            if ($activeElection) {
                $isUpgrade = $activeElection->package_id !== $package->id
                    && $package->price > ($activeElection->package->price ?? 0);

                if (!$isUpgrade) {
                    return redirect()->route('panitia.paslon.index')
                        ->with('info', 'Paket Anda sudah aktif (' . ($activeElection->package->name ?? 'Aktif') . '). Anda tidak perlu melakukan pembayaran ulang.');
                }
            }
        }

        $allowedChannels = array_keys(Transaction::flatPaymentChannels());

        $rules = [
            'school_name' => ['required', 'string', 'max:150'],
            'election_title' => ['required', 'string', 'max:180'],
            'payment_channel' => ['required', 'string', Rule::in($allowedChannels)],
        ];

        if (!Auth::check()) {
            $rules['name'] = ['required', 'string', 'max:120'];
            $rules['email'] = ['required', 'email', 'max:150', 'unique:users,email'];
            $rules['password'] = ['required', 'string', 'min:6'];
        }

        $validated = $request->validate($rules, [
            'school_name.required' => 'Nama sekolah / organisasi wajib diisi.',
            'election_title.required' => 'Nama kegiatan pemilihan wajib diisi.',
            'payment_channel.required' => 'Silakan pilih metode pembayaran terlebih dahulu.',
            'payment_channel.in' => 'Metode pembayaran yang dipilih tidak valid.',
            'name.required' => 'Nama penanggung jawab panitia wajib diisi.',
            'email.required' => 'Email panitia wajib diisi.',
            'email.unique' => 'Email sudah terdaftar. Silakan login panitia terlebih dahulu.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $channelKey = strtolower($validated['payment_channel']);
        $channelInfo = Transaction::findChannel($channelKey);

        $transaction = DB::transaction(function () use ($validated, $package, $request, $channelKey, $channelInfo) {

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
                'payment_method' => $channelInfo['display'],
                'payment_category' => $channelInfo['category'],
                'payment_channel' => $channelKey,
                'status' => 'pending',
                'notes' => 'Order ' . $package->name . ' via ' . $channelInfo['display'] . '.',
            ]);
        });

        return redirect()
            ->route('payment.show', $transaction->invoice_code)
            ->with(
                'info',
                'Invoice berhasil dibuat! Silakan lakukan pembayaran via ' . $channelInfo['display'] . ' lalu upload bukti transfer agar Super Admin dapat memverifikasi.'
            );
    }

    /**
     * Menampilkan detail pembayaran & form upload bukti transfer.
     */
    public function payment(string $invoiceCode)
    {
        $transaction = Transaction::with([
            'package',
            'user',
            'election',
            'verifier',
        ])
            ->where('invoice_code', $invoiceCode)
            ->firstOrFail();

        if (
            !Auth::check()
            || (
                Auth::id() !== $transaction->user_id
                && !Auth::user()->isSuperAdmin()
            )
        ) {
            return redirect()
                ->route('panitia.login')
                ->with(
                    'error',
                    'Silakan login dengan akun Panitia pemilik transaksi ini.'
                );
        }

        $election = $transaction->user->activeElection();
        $channelInfo = $transaction->channelInfo();

        return view('landing.payment-qris', compact(
            'transaction',
            'election',
            'channelInfo'
        ));
    }

    /**
     * Upload foto bukti transfer oleh Panitia pemilik transaksi.
     */
    public function uploadProof(Request $request, string $invoiceCode)
    {
        $transaction = Transaction::where('invoice_code', $invoiceCode)->firstOrFail();

        if (
            !Auth::check()
            || (
                Auth::id() !== $transaction->user_id
                && !Auth::user()->isSuperAdmin()
            )
        ) {
            abort(403, 'Anda tidak memiliki izin mengunggah bukti untuk transaksi ini.');
        }

        if ($transaction->isPaid()) {
            return redirect()
                ->route('payment.show', $transaction->invoice_code)
                ->with('info', 'Transaksi ini sudah lunas dan terverifikasi.');
        }

        if ($transaction->status === 'cancelled') {
            return redirect()
                ->route('payment.show', $transaction->invoice_code)
                ->with('error', 'Transaksi yang sudah dibatalkan tidak dapat diunggah bukti transfernya.');
        }

        $validated = $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'sender_name' => ['nullable', 'string', 'max:120'],
        ], [
            'payment_proof.required' => 'Pilih foto/screenshot bukti transfer terlebih dahulu.',
            'payment_proof.image' => 'File bukti pembayaran harus berupa gambar.',
            'payment_proof.mimes' => 'Format gambar yang didukung: JPG, JPEG, PNG, atau WEBP.',
            'payment_proof.max' => 'Ukuran foto bukti maksimal 3 MB.',
        ]);

        $dir = public_path('landing/img/bukti-pembayaran');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        // Hapus file bukti lama jika Panitia mengunggah ulang
        if ($transaction->payment_proof) {
            $oldFullPath = public_path($transaction->payment_proof);
            if (is_file($oldFullPath)) {
                @unlink($oldFullPath);
            }
        }

        $file = $request->file('payment_proof');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $safeInvoice = preg_replace('/[^A-Za-z0-9\-]/', '', $transaction->invoice_code);
        $filename = 'bukti_' . $safeInvoice . '_' . time() . '.' . $ext;
        $file->move($dir, $filename);

        $relativePath = 'landing/img/bukti-pembayaran/' . $filename;
        $senderName = trim((string) ($validated['sender_name'] ?? ''));

        $transaction->update([
            'payment_proof' => $relativePath,
            'proof_uploaded_at' => now(),
            'sender_name' => $senderName !== '' ? $senderName : $transaction->sender_name,
            'notes' => 'Bukti transfer diunggah oleh Panitia. Menunggu verifikasi Super Admin.',
        ]);

        return redirect()
            ->route('payment.show', $transaction->invoice_code)
            ->with(
                'success',
                'Bukti pembayaran berhasil diunggah! Mohon tunggu Super Admin memeriksa dan memverifikasi pembayaran Anda.'
            );
    }

    /**
     * Konfirmasi pembayaran hanya boleh dilakukan Super Admin.
     */
    public function confirmPayment(Request $request, string $invoiceCode)
    {
        if (!Auth::check()) {
            abort(403, 'Silakan login terlebih dahulu.');
        }

        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin yang dapat memverifikasi pembayaran.');
        }

        $transaction = Transaction::with(['package', 'user'])
            ->where('invoice_code', $invoiceCode)
            ->firstOrFail();

        if ($transaction->isPaid()) {
            return redirect()
                ->route('payment.show', $transaction->invoice_code)
                ->with('info', 'Pembayaran ini sudah lunas.');
        }

        if ($transaction->status === 'cancelled') {
            return redirect()
                ->route('payment.show', $transaction->invoice_code)
                ->with('error', 'Transaksi yang sudah dibatalkan tidak dapat diverifikasi.');
        }

        DB::transaction(function () use ($transaction) {
            $lockedTransaction = Transaction::whereKey($transaction->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedTransaction->status === 'paid') {
                return;
            }

            if ($lockedTransaction->status === 'cancelled') {
                abort(422, 'Transaksi sudah dibatalkan.');
            }

            $lockedTransaction->update([
                'status' => 'paid',
                'paid_at' => now(),
                'verified_by' => Auth::id(),
                'notes' => 'Diverifikasi Lunas oleh Super Admin.',
            ]);

            $existingElection = Election::where('user_id', $lockedTransaction->user_id)
                ->where('is_active', true)
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if ($existingElection) {
                $existingElection->update([
                    'package_id' => $lockedTransaction->package_id,
                    'transaction_id' => $lockedTransaction->id,
                    'school_name' => $lockedTransaction->school_name,
                    'title' => $lockedTransaction->election_title,
                ]);
            } else {
                Election::create([
                    'user_id' => $lockedTransaction->user_id,
                    'package_id' => $lockedTransaction->package_id,
                    'transaction_id' => $lockedTransaction->id,
                    'title' => $lockedTransaction->election_title,
                    'slug' => Str::slug(
                        $lockedTransaction->school_name
                        . '-' . now()->format('Y')
                        . '-' . Str::random(4)
                    ),
                    'school_name' => $lockedTransaction->school_name,
                    'period' => '2026/2027',
                    'location' => $lockedTransaction->school_name,
                    'start_time' => '2026-12-15 07:00:00',
                    'end_time' => '2026-12-18 23:59:59',
                    'panitia_token' => 'PANITIA-' . strtoupper(Str::random(6)),
                    'is_active' => true,
                    'is_result_published' => false,
                ]);
            }
        });

        return redirect()
            ->route('payment.show', $transaction->invoice_code)
            ->with(
                'success',
                'Pembayaran berhasil diverifikasi oleh Super Admin dan paket telah diaktifkan.'
            );
    }
}
