<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PemilikController;
use App\Http\Controllers\PengasuhController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// =========================================================================
// 1. HALAMAN PUBLIK & AUTENTIKASI
// =========================================================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cari-pengasuh', [HomeController::class, 'catalog'])->name('caretakers.index');
Route::redirect('/pengasuh', '/cari-pengasuh');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Pengarah otomatis jika mengakses /dashboard
Route::get('/dashboard', function () {
    return match (strtoupper((string) Auth::user()->role)) {
        'ADMIN'    => redirect()->route('admin.dashboard'),
        'PENGASUH' => redirect()->route('pengasuh.dashboard'),
        default    => redirect()->route('pemilik.dashboard'),
    };
})->middleware('auth')->name('dashboard');

// =========================================================================
// 2. PORTAL PEMILIK HEWAN (PEMILIK)
// =========================================================================
Route::middleware(['auth', 'role:PEMILIK'])
    ->prefix('pemilik')
    ->name('pemilik.')
    ->group(function () {
        Route::get('/dashboard', [PemilikController::class, 'dashboard'])->name('dashboard');

        Route::get('/hewan-saya', [PemilikController::class, 'petsIndex'])->name('pets.index');
        Route::post('/hewan-saya', [PemilikController::class, 'petsStore'])->name('pets.store');
        Route::put('/hewan-saya/{pet}', [PemilikController::class, 'petsUpdate'])->name('pets.update');
        Route::delete('/hewan-saya/{pet}', [PemilikController::class, 'petsDestroy'])->name('pets.destroy');

        Route::get('/reservasi/ajukan/{caretaker}', [PemilikController::class, 'bookingCreate'])->name('bookings.create');
        Route::post('/reservasi/ajukan/{caretaker}', [PemilikController::class, 'bookingStore'])->name('bookings.store');
        Route::get('/reservasi/{booking}', [PemilikController::class, 'bookingShow'])->name('bookings.show');
        Route::patch('/reservasi/{booking}/batal', [PemilikController::class, 'bookingCancel'])->name('bookings.cancel');

        Route::get('/reservasi/{booking}/bayar', [PemilikController::class, 'paymentCreate'])->name('payments.create');
        Route::post('/reservasi/{booking}/bayar', [PemilikController::class, 'paymentStore'])->name('payments.store');

        Route::get('/reservasi/{booking}/ulasan', [PemilikController::class, 'reviewCreate'])->name('reviews.create');
        Route::post('/reservasi/{booking}/ulasan', [PemilikController::class, 'reviewStore'])->name('reviews.store');
    });

// =========================================================================
// 3. PORTAL MITRA PENGASUH (PENGASUH)
// =========================================================================
Route::middleware(['auth', 'role:PENGASUH'])
    ->prefix('pengasuh')
    ->name('pengasuh.')
    ->group(function () {
        Route::get('/dashboard', [PengasuhController::class, 'dashboard'])->name('dashboard');

        Route::get('/pengajuan-masuk', [PengasuhController::class, 'requestsIndex'])->name('requests.index');
        Route::patch('/pengajuan/{booking}/terima', [PengasuhController::class, 'requestApprove'])->name('requests.approve');
        Route::patch('/pengajuan/{booking}/tolak', [PengasuhController::class, 'requestReject'])->name('requests.reject');

        Route::get('/penitipan-aktif', [PengasuhController::class, 'activeIndex'])->name('active.index');
        Route::patch('/penitipan/{booking}/checkin', [PengasuhController::class, 'bookingCheckIn'])->name('active.checkin');
        Route::patch('/penitipan/{booking}/checkout', [PengasuhController::class, 'bookingCheckOut'])->name('active.checkout');

        Route::get('/riwayat-rating', [PengasuhController::class, 'historyIndex'])->name('history.index');

        Route::get('/profil-tarif', [PengasuhController::class, 'profileEdit'])->name('profile.edit');
        Route::put('/profil-tarif', [PengasuhController::class, 'profileUpdate'])->name('profile.update');
        Route::delete('/profil-tarif/foto/{photo}', [PengasuhController::class, 'photoDestroy'])->name('profile.photos.destroy');
    });

// =========================================================================
// 4. PORTAL ADMIN OPERASIONAL (ADMIN)
// =========================================================================
Route::middleware(['auth', 'role:ADMIN'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::get('/verifikasi-pengasuh', [AdminController::class, 'caretakersIndex'])->name('caretakers.index');
        Route::patch('/verifikasi-pengasuh/{caretaker}/terima', [AdminController::class, 'caretakerApprove'])->name('caretakers.approve');
        Route::patch('/verifikasi-pengasuh/{caretaker}/tolak', [AdminController::class, 'caretakerReject'])->name('caretakers.reject');

        Route::get('/verifikasi-pembayaran', [AdminController::class, 'paymentsIndex'])->name('payments.index');
        Route::patch('/verifikasi-pembayaran/{payment}/terima', [AdminController::class, 'paymentApprove'])->name('payments.approve');
        Route::patch('/verifikasi-pembayaran/{payment}/tolak', [AdminController::class, 'paymentReject'])->name('payments.reject');

        Route::get('/transaksi', [AdminController::class, 'transactionsIndex'])->name('transactions.index');
        Route::patch('/transaksi/{booking}/status', [AdminController::class, 'transactionUpdateStatus'])->name('transactions.status');
    });

// =========================================================================
// 5. DETAIL PROFIL PENGASUH PUBLIK (DITARUH PALING BAWAH + KHUSUS ANGKA)
// =========================================================================
Route::get('/pengasuh/{caretaker}', [HomeController::class, 'show'])
    ->whereNumber('caretaker')
    ->name('caretakers.show');