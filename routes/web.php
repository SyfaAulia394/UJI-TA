<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes - Secure E-Commerce Lab (Pemisahan Total Admin & Pembeli)
|--------------------------------------------------------------------------
*/

// 1. Rute Utama Katalog & Fitur Ulasan E-Commerce
Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('products.show');
Route::post('/product/{id}/review', [ProductController::class, 'storeReview'])->middleware(['auth'])->name('reviews.store');

// 2. Form Login Khusus Admin (Hanya bisa diakses jika belum login)
Route::get('/admin/login', [AuthenticatedSessionController::class, 'createAdmin'])
     ->middleware('guest')
     ->name('admin.login');

// 3. Logika Pemisahan Dashboard Setelah Registrasi / Login Sukses
Route::get('/dashboard', function () {
    $user = Auth::user();

    // KUNCI UTAMA: Email Resmi khusus Admin Syfa
    $emailAdminUtama = 'syfaa3832@gmail.com';

    if ($user->email === $emailAdminUtama) {
        // Jika yang masuk adalah email Syfa, kunci sebagai Admin
        if ($user->role !== 'admin') {
            $user->update(['role' => 'admin']);
        }
        return redirect()->route('products.index')->with('success', 'Selamat Datang Kembali, Syfa Admin!');
    }

    // SELAIN EMAIL DI ATAS (Semua Pembeli Baru/Lama) otomatis dikunci ke role customer
    if ($user->role !== 'customer') {
        $user->update(['role' => 'customer']);
    }
    return redirect()->route('products.index')->with('success', 'Pendaftaran Berhasil! Selamat berbelanja.');

})->middleware(['auth', 'verified'])->name('dashboard');

// 4. Halaman Panel Khusus Monitoring Log Ulasan Masuk (Proteksi Admin Tunggal Syfa)
Route::get('/admin/logs', [ProductController::class, 'adminLogs'])
     ->middleware(['auth'])
     ->name('admin.logs');

require __DIR__.'/auth.php';