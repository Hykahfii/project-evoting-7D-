<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageCheckoutController;
use App\Http\Controllers\PanitiaAuthController;
use App\Http\Controllers\PanitiaScheduleController;
use App\Http\Controllers\PanitiaWorkspaceController;
use App\Http\Controllers\VoterGateController;
use App\Http\Controllers\ElectionRoomController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminCandidateController;
use App\Http\Controllers\AdminTokenController;
use App\Http\Controllers\AdminTransactionController;
use App\Http\Controllers\AdminSettingController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\AdminPackageController;
use App\Http\Controllers\AdminUserController;

// ==========================================
// 1. LANDING PAGE INFORMASI & PAKET (PUBLIC)
// ==========================================
Route::get('/', [HomeController::class, 'index'])
    ->name('Home');

Route::get('/paket/{package:slug}', [PackageCheckoutController::class, 'show'])
    ->name('paket.show');

Route::post('/paket/{package:slug}/checkout', [PackageCheckoutController::class, 'checkout'])
    ->name('paket.checkout');

Route::get('/pembayaran/{invoiceCode}', [PackageCheckoutController::class, 'payment'])
    ->name('payment.show');

Route::post('/pembayaran/{invoiceCode}/bukti', [PackageCheckoutController::class, 'uploadProof'])
    ->name('payment.proof.upload');

Route::post('/pembayaran/{invoiceCode}/konfirmasi', [PackageCheckoutController::class, 'confirmPayment'])
    ->name('payment.confirm');

// ==========================================
// 2. AUTENTIKASI PANITIA & SUPER ADMIN
// ==========================================
Route::get('/login-panitia', [PanitiaAuthController::class, 'showLogin'])
    ->name('panitia.login');

Route::post('/login-panitia', [PanitiaAuthController::class, 'login'])
    ->name('panitia.login.submit');

Route::post('/register-panitia', [PanitiaAuthController::class, 'register'])
    ->name('panitia.register.submit');

Route::post('/logout-panitia', [PanitiaAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('panitia.logout');

// ==========================================
// 3. LOGIN & LOGOUT KHUSUS SUPER ADMIN
// ==========================================
Route::get('/admin-login', [AdminLoginController::class, 'index'])
    ->name('AdminLogin');

Route::post('/admin-login', [AdminLoginController::class, 'login'])
    ->name('AdminLogin.submit');

Route::post('/admin-logout', [AdminLoginController::class, 'logout'])
    ->middleware('superadmin')
    ->name('AdminLogout');

// ==========================================
// 4. PORTAL PANITIA DI LANDING (2 TAB: PASLON & TOKEN)
// ==========================================
Route::middleware('panitia')->prefix('panitia')->group(function () {
    Route::get('/jadwal', [PanitiaScheduleController::class, 'index'])
        ->name('panitia.jadwal.index');

    Route::put('/jadwal', [PanitiaScheduleController::class, 'update'])
        ->name('panitia.jadwal.update');

    Route::get('/paslon', [PanitiaWorkspaceController::class, 'index'])
        ->name('panitia.paslon.index');

    Route::post('/paslon', [PanitiaWorkspaceController::class, 'storeCandidate'])
        ->name('panitia.paslon.store');

    Route::put('/paslon/{candidate}', [PanitiaWorkspaceController::class, 'updateCandidate'])
        ->name('panitia.paslon.update');

    Route::delete('/paslon/{candidate}', [PanitiaWorkspaceController::class, 'destroyCandidate'])
        ->name('panitia.paslon.destroy');

    Route::post('/tokens/single', [PanitiaWorkspaceController::class, 'storeSingleToken'])
        ->name('panitia.tokens.single');

    Route::post('/tokens/batch', [PanitiaWorkspaceController::class, 'generateBatchTokens'])
        ->name('panitia.tokens.batch');

    Route::post('/tokens/panitia-regenerate', [PanitiaWorkspaceController::class, 'regeneratePanitiaToken'])
        ->name('panitia.tokens.panitia.regenerate');

    Route::delete('/tokens/{voterToken}', [PanitiaWorkspaceController::class, 'destroyToken'])
        ->name('panitia.tokens.destroy');

    Route::get('/tokens/export', [PanitiaWorkspaceController::class, 'exportTokensCsv'])
        ->name('panitia.tokens.export');
});

// ==========================================
// 5. GERBANG TOKEN PESERTA & TOKEN PANITIA
// ==========================================
Route::get('/masuk-peserta', [VoterGateController::class, 'showGate'])
    ->name('voter.gate');

Route::post('/masuk-peserta', [VoterGateController::class, 'verifyToken'])
    ->name('voter.gate.verify');

Route::post('/keluar-peserta', [VoterGateController::class, 'leaveGate'])
    ->name('voter.gate.leave');

// ==========================================
// 6. RUANG PEMILIHAN PESERTA & HASIL
// ==========================================
Route::middleware('voter.session')->group(function () {
    Route::get('/kandidat', [ElectionRoomController::class, 'kandidat'])
        ->name('kandidat');

    Route::get('/bilik-suara', [ElectionRoomController::class, 'bilikSuara'])
        ->name('bilik-suara');

    Route::post('/bilik-suara/vote', [ElectionRoomController::class, 'submitVote'])
        ->name('bilik-suara.vote');
});

Route::get('/hasil', [ElectionRoomController::class, 'hasil'])
    ->name('hasil');

// ==========================================
// 7. PANEL SUPER ADMIN (DREZOC)
// Catatan: Middleware 'superadmin' & 'admin' otomatis
// mengarahkan tamu ke /admin-login dan Panitia ke /panitia/paslon.
// ==========================================
Route::middleware('superadmin')->group(function () {
    // DASHBOARD UTAMA
    Route::get('/admin-dashboard', [AdminController::class, 'index'])
        ->name('AdminDashboard');

    // RIWAYAT PENJUALAN
    Route::get('/admin/penjualan/{paket}', [AdminController::class, 'salesHistory'])
        ->name('admin.penjualan.index');

    // MANAJEMEN PAKET (SINKRON KE LANDING PAGE)
    Route::get('/admin/paket', [AdminPackageController::class, 'index'])
        ->name('admin.paket.index');

    Route::get('/admin/paket/create', [AdminPackageController::class, 'create'])
        ->name('admin.paket.create');

    Route::post('/admin/paket', [AdminPackageController::class, 'store'])
        ->name('admin.paket.store');

    Route::get('/admin/paket/{package}/edit', [AdminPackageController::class, 'edit'])
        ->name('admin.paket.edit');

    Route::put('/admin/paket/{package}', [AdminPackageController::class, 'update'])
        ->name('admin.paket.update');

    Route::patch('/admin/paket/{package}/status', [AdminPackageController::class, 'toggleStatus'])
        ->name('admin.paket.status');

    Route::delete('/admin/paket/{package}', [AdminPackageController::class, 'destroy'])
        ->name('admin.paket.destroy');

    // MANAJEMEN PENGGUNA / PANITIA
    Route::get('/admin/pengguna', [AdminUserController::class, 'index'])
        ->name('admin.pengguna.index');

    Route::get('/admin/pengguna/{user}', [AdminUserController::class, 'show'])
        ->name('admin.pengguna.show');

    // VERIFIKASI TRANSAKSI QRIS
    Route::get('/admin/transaksi', [AdminTransactionController::class, 'index'])
        ->name('admin.transaksi.index');

    Route::post('/admin/transaksi/{transaction}/verify', [AdminTransactionController::class, 'verify'])
        ->name('admin.transaksi.verify');

    Route::post('/admin/transaksi/{transaction}/cancel', [AdminTransactionController::class, 'cancel'])
        ->name('admin.transaksi.cancel');

    Route::put('/admin/transaksi/paket/{package}', [AdminTransactionController::class, 'updatePackage'])
        ->name('admin.transaksi.paket.update');
});

// OPERASIONAL CADANGAN KHUSUS SUPER ADMIN (PASLON, TOKEN, PENGATURAN)
Route::middleware('admin')->group(function () {
    Route::get('/admin/paslon', [AdminCandidateController::class, 'index'])
        ->name('admin.paslon.index');

    Route::post('/admin/paslon', [AdminCandidateController::class, 'store'])
        ->name('admin.paslon.store');

    Route::put('/admin/paslon/{candidate}', [AdminCandidateController::class, 'update'])
        ->name('admin.paslon.update');

    Route::delete('/admin/paslon/{candidate}', [AdminCandidateController::class, 'destroy'])
        ->name('admin.paslon.destroy');

    Route::get('/admin/tokens', [AdminTokenController::class, 'index'])
        ->name('admin.tokens.index');

    Route::post('/admin/tokens/single', [AdminTokenController::class, 'storeSingle'])
        ->name('admin.tokens.single');

    Route::post('/admin/tokens/batch', [AdminTokenController::class, 'generateBatch'])
        ->name('admin.tokens.batch');

    Route::post('/admin/tokens/panitia-regenerate', [AdminTokenController::class, 'regeneratePanitiaToken'])
        ->name('admin.tokens.panitia.regenerate');

    Route::delete('/admin/tokens/{voterToken}', [AdminTokenController::class, 'destroy'])
        ->name('admin.tokens.destroy');

    Route::get('/admin/tokens/export', [AdminTokenController::class, 'exportCsv'])
        ->name('admin.tokens.export');

    Route::get('/admin/pengaturan', [AdminSettingController::class, 'index'])
        ->name('admin.pengaturan.index');

    Route::put('/admin/pengaturan/{election}', [AdminSettingController::class, 'update'])
        ->name('admin.pengaturan.update');
});
