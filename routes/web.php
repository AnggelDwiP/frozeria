<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Dashboard (halaman utama)
Route::get('/', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// Barang — hanya route yang dipakai (tanpa index, karena index ada di dashboard)
Route::middleware('auth')->group(function () {
    Route::get   ('/barang/create',       [BarangController::class, 'create'])->name('barang.create');
    Route::post  ('/barang',              [BarangController::class, 'store']) ->name('barang.store');
    Route::get   ('/barang/{barang}',     [BarangController::class, 'show'])  ->name('barang.show');
    Route::get   ('/barang/{barang}/edit',[BarangController::class, 'edit'])  ->name('barang.edit');
    Route::put   ('/barang/{barang}',     [BarangController::class, 'update'])->name('barang.update');
    Route::delete('/barang/{barang}',     [BarangController::class, 'destroy'])->name('barang.destroy');

    // Kategori
    Route::resource('kategori', KategoriController::class)->except(['show']);

    // Bantuan
    Route::get('/bantuan', fn() => view('bantuan.index'))->name('bantuan');

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
    Route::put('/profile/password', [ProfileController::class, 'passwordUpdate'])->name('profile.password.update');
});
