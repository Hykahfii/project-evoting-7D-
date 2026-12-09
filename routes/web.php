<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageCheckoutController;
use App\Http\Controllers\PanitiaAuthController;
use App\Http\Controllers\VoterGateController;
use App\Http\Controllers\ElectionRoomController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminCandidateController;
use App\Http\Controllers\AdminTokenController;
use App\Http\Controllers\AdminTransactionController;
use App\Http\Controllers\AdminSettingController;
use App\Http\Controllers\AdminCalendarController;
use App\Http\Controllers\AdminTableController;
use App\Http\Controllers\AdminFormController;
use App\Http\Controllers\AdminSweetAlertController;
use App\Http\Controllers\AdminLoginController;

// ==========================================
// 1. LANDING PAGE INFORMASI & PAKET (PUBLIC)
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('Home');

Route::get('/paket/{package:slug}', [PackageCheckoutController::class, 'show'])->name('paket.show');
Route::post('/paket/{package:slug}/checkout', [PackageCheckoutController::class, 'checkout'])->name('paket.checkout');
Route::get('/pembayaran/{invoiceCode}', [PackageCheckoutController::class, 'payment'])->name('payment.show');
Route::post('/pembayaran/{invoiceCode}/konfirmasi', [PackageCheckoutController::class, 'confirmPayment'])->name('payment.confirm');

// ==========================================
// 2. AUTENTIKASI PANITIA & SUPER ADMIN
// ==========================================
Route::get('/login-panitia', [PanitiaAuthController::class, 'showLogin'])->name('panitia.login');
Route::post('/login-panitia', [PanitiaAuthController::class, 'login'])->name('panitia.login.submit');
Route::post('/register-panitia', [PanitiaAuthController::class, 'register'])->name('panitia.register.submit');
Route::post('/logout-panitia', [PanitiaAuthController::class, 'logout'])->name('panitia.logout');

// ==========================================
// 3. GERBANG TOKEN PESERTA & TOKEN PANITIA
// ==========================================
Route::get('/masuk-peserta', [VoterGateController::class, 'showGate'])->name('voter.gate');
Route::post('/masuk-peserta', [VoterGateController::class, 'verifyToken'])->name('voter.gate.verify');
Route::post('/keluar-peserta', [VoterGateController::class, 'leaveGate'])->name('voter.gate.leave');

// ==========================================
// 4. RUANG PEMILIHAN & HASIL
// ==========================================
Route::middleware('voter.session')->group(function () {
    Route::get('/kandidat', [ElectionRoomController::class, 'kandidat'])->name('kandidat');
    Route::get('/bilik-suara', [ElectionRoomController::class, 'bilikSuara'])->name('bilik-suara');
    Route::post('/bilik-suara/vote', [ElectionRoomController::class, 'submitVote'])->name('bilik-suara.vote');
});
Route::get('/hasil', [ElectionRoomController::class, 'hasil'])->name('hasil');

// ==========================================
// 5. ADMIN & PANITIA DASHBOARD (DREZOC — TAHAP 2)
// ==========================================
Route::middleware('admin')->group(function () {
    Route::get('/admin-dashboard', [AdminController::class, 'index'])->name('AdminDashboard');

    // CRUD Paslon (dengan kunci kuota Paket A / Paket B)
    Route::get('/admin/paslon', [AdminCandidateController::class, 'index'])->name('admin.paslon.index');
    Route::post('/admin/paslon', [AdminCandidateController::class, 'store'])->name('admin.paslon.store');
    Route::put('/admin/paslon/{candidate}', [AdminCandidateController::class, 'update'])->name('admin.paslon.update');
    Route::delete('/admin/paslon/{candidate}', [AdminCandidateController::class, 'destroy'])->name('admin.paslon.destroy');

    // Kelola Token Peserta 1x Pakai + Token Panitia + Export CSV
    Route::get('/admin/tokens', [AdminTokenController::class, 'index'])->name('admin.tokens.index');
    Route::post('/admin/tokens/single', [AdminTokenController::class, 'storeSingle'])->name('admin.tokens.single');
    Route::post('/admin/tokens/batch', [AdminTokenController::class, 'generateBatch'])->name('admin.tokens.batch');
    Route::post('/admin/tokens/panitia-regenerate', [AdminTokenController::class, 'regeneratePanitiaToken'])->name('admin.tokens.panitia.regenerate');
    Route::delete('/admin/tokens/{voterToken}', [AdminTokenController::class, 'destroy'])->name('admin.tokens.destroy');
    Route::get('/admin/tokens/export', [AdminTokenController::class, 'exportCsv'])->name('admin.tokens.export');

    // Transaksi QRIS & Kelola Paket
    Route::get('/admin/transaksi', [AdminTransactionController::class, 'index'])->name('admin.transaksi.index');
    Route::post('/admin/transaksi/{transaction}/verify', [AdminTransactionController::class, 'verify'])->name('admin.transaksi.verify');
    Route::post('/admin/transaksi/{transaction}/cancel', [AdminTransactionController::class, 'cancel'])->name('admin.transaksi.cancel');
    Route::put('/admin/paket/{package}', [AdminTransactionController::class, 'updatePackage'])->name('admin.paket.update');

    // Pengaturan Pemilihan
    Route::get('/admin/pengaturan', [AdminSettingController::class, 'index'])->name('admin.pengaturan.index');
    Route::put('/admin/pengaturan/{election}', [AdminSettingController::class, 'update'])->name('admin.pengaturan.update');

    // Legacy Drezoc routes (tetap dipertahankan agar tidak broken link)
    Route::get('/admin-calendar', [AdminCalendarController::class, 'index'])->name('AdminCalendar');
    Route::get('/admin-table', [AdminTableController::class, 'index'])->name('AdminTable');
    Route::get('/admin-form', [AdminFormController::class, 'index'])->name('AdminForm');
    Route::get('/admin-sweet-alert', [AdminSweetAlertController::class, 'index'])->name('AdminSweetAlert');
});

Route::get('/admin-login', [AdminLoginController::class, 'index'])->name('AdminLogin');
