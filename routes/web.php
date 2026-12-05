<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\DashboardController;

// Halaman utama
Route::get('/', [HomeController::class, 'index']);

// Halaman tentang
Route::get('/tentang', [HomeController::class, 'tentang']);

// Halaman kontak
Route::get('/kontak', [HomeController::class, 'kontak']);

// Halaman dashboard (tujuan redirect setelah login, dipakai juga oleh AuthenticatedLayout)
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth','verified'])->name('dashboard');

// Halaman profil (dipakai dropdown pengguna di AuthenticatedLayout)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route buku hanya dapat diakses setelah login
Route::middleware(['auth'])->group(function () {
    Route::get('books/search', [BookController::class, 'search'])->name('books.search');
    Route::get('members/search', [MemberController::class, 'search'])->name('members.search');
    Route::get('members/cek-nis', [MemberController::class, 'cekNis'])->name('members.cek-nis');

    Route::resource('books', BookController::class);
    Route::resource('members', MemberController::class);
    Route::resource('loans', LoanController::class);
    Route::patch('loans/{loan}/kembalikan', [LoanController::class, 'kembalikan'])->name('loans.kembalikan');
});

// Memuat route autentikasi Laravel Breeze
require __DIR__ . '/auth.php';
