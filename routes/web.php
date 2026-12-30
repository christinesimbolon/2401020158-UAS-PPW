<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RuangController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route Aplikasi Daftar Ruang Kampus (Paket D)
|--------------------------------------------------------------------------
| - Tamu hanya bisa membuka /login.
| - Semua pengguna yang sudah login bisa membuka /ruang (daftar, cari, filter).
| - Hanya admin (middleware role:admin) yang boleh membuka route tulis.
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('ruang.index');
});

// Route untuk tamu (belum login).
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

// Logout hanya untuk user yang sudah login.
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Route yang membutuhkan login.
Route::middleware('auth')->group(function () {
    // READ: daftar, pencarian (nama), dan filter (gedung) untuk admin & pembaca.
    Route::get('/ruang', [RuangController::class, 'index'])->name('ruang.index');

    // CREATE, UPDATE, DELETE: khusus admin (dicek di server oleh RoleMiddleware).
    Route::middleware('role:admin')->group(function () {
        Route::get('/ruang/create', [RuangController::class, 'create'])->name('ruang.create');
        Route::post('/ruang', [RuangController::class, 'store'])->name('ruang.store');
        Route::get('/ruang/{ruang}/edit', [RuangController::class, 'edit'])->name('ruang.edit');
        Route::put('/ruang/{ruang}', [RuangController::class, 'update'])->name('ruang.update');
        Route::delete('/ruang/{ruang}', [RuangController::class, 'destroy'])->name('ruang.destroy');
    });
});
