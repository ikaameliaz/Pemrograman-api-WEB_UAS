<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;

Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
Route::get('/anggota', [AnggotaController::class, 'index'])->name('anggota.index');
Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');

// Halaman utama (Dashboard)
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Route untuk Buku
Route::resource('buku', BukuController::class);

// Route untuk Anggota
Route::resource('anggota', AnggotaController::class);
// Route untuk Peminjaman

Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
Route::resource('peminjaman', PeminjamanController::class);



