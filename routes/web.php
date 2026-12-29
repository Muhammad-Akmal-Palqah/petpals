<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return match (Auth::user()->role) {
            'ADMIN' => redirect()->route('admin.dashboard'),
            'PENGASUH' => redirect()->route('pengasuh.dashboard'),
            default => redirect()->route('pemilik.dashboard'),
        };
    }

    return redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard sementara per peran (akan diisi modul lengkap pada tahap berikutnya)
Route::middleware(['auth', 'role:PEMILIK'])->prefix('pemilik')->name('pemilik.')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard-placeholder', ['title' => 'Portal Pemilik Hewan']))->name('dashboard');
});

Route::middleware(['auth', 'role:PENGASUH'])->prefix('pengasuh')->name('pengasuh.')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard-placeholder', ['title' => 'Dashboard Pengasuh (Host)']))->name('dashboard');
});

Route::middleware(['auth', 'role:ADMIN'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard-placeholder', ['title' => 'Dashboard Administrator PetPals']))->name('dashboard');
});