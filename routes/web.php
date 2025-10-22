<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MapController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| - '/' menampilkan peta (public)
| - '/login' dan '/logout' untuk autentikasi
| - '/dashboard' dan '/profile' untuk user yang sudah login
|
*/

// Halaman utama (peta publik)
Route::get('/', [MapController::class, 'index'])->name('map.index');

// ---------------------------
// 🔐 Auth Routes (manual + Breeze)
// ---------------------------

// Form login (jika kamu punya halaman login sendiri)
Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

// Proses login
Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('guest');

// Proses logout
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// ---------------------------
// 👤 Routes untuk user login
// ---------------------------
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard (contoh)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profil pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ---------------------------
// 📦 Termasuk file Breeze (register, forgot password, dsb.)
// ---------------------------
require __DIR__.'/auth.php';
