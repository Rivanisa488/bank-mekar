<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\CicilanController;
use App\Models\Peminjam;
use App\Models\Cicilan;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Ini adalah file untuk mendefinisikan semua rute web aplikasi Anda.
|
*/

// Halaman landing page
Route::get('/', function () {
    return view('welcome');
});

// Halaman dashboard dengan data statistik (hanya untuk user yang login & verifikasi email)
Route::get('/dashboard', function () {
    $totalPeminjam = Peminjam::count();
    $totalPinjaman = Cicilan::sum('jumlah'); // Perbaikan di sini: ambil dari tabel 'cicilans'
    $totalCicilan = Cicilan::count();

    return view('dashboard', compact('totalPeminjam', 'totalPinjaman', 'totalCicilan'));
})->middleware(['auth', 'verified'])->name('dashboard');

// Rute yang memerlukan autentikasi
Route::middleware(['auth'])->group(function () {

    // ===== Profile =====
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('peminjams', PeminjamController::class);
    Route::resource('cicilans', CicilanController::class);
    Route::resource('peminjams', \App\Http\Controllers\PeminjamController::class);



    // ===== CRUD Peminjam =====
    Route::resource('peminjams', PeminjamController::class);

    // ===== CRUD Cicilan =====
    Route::resource('cicilans', CicilanController::class);
});

// Autentikasi default dari Laravel Breeze atau Fortify
require __DIR__.'/auth.php';
