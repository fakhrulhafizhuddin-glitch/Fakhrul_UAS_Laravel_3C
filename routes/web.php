<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriPosterController;
use App\Http\Controllers\Admin\NotifikasiController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\Admin\PosterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ===== HALAMAN AWAL: PILIH PERAN (ADMIN / PEMBELI) ===== //
Route::get('/', [HomeController::class, 'pilihPeran'])->name('portal');

// ===== POV PUBLIK / PEMBELI (terbuka untuk umum) ===== //
Route::get('/beranda', [HomeController::class, 'beranda'])->name('user.beranda');
Route::get('/katalog', [HomeController::class, 'katalog'])->name('user.katalog');
Route::get('/poster/{poster}', [HomeController::class, 'detailPoster'])->name('user.poster.show');

// ===== PENGARAH SETELAH LOGIN / REGISTER ===== //
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.beranda');
})->middleware('auth')->name('dashboard');

// ===== PROFIL (semua yang sudah login) ===== //
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== HALAMAN KHUSUS PEMBELI (wajib login DAN role user) ===== //
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('user.keranjang.index');
    Route::post('/keranjang/{poster}', [KeranjangController::class, 'store'])->name('user.keranjang.store');
    Route::patch('/keranjang/{keranjang}', [KeranjangController::class, 'update'])->name('user.keranjang.update');
    Route::delete('/keranjang/{keranjang}', [KeranjangController::class, 'destroy'])->name('user.keranjang.destroy');

    Route::post('/checkout', [PesananController::class, 'checkout'])->name('user.checkout');
    Route::get('/pesanan-saya', [PesananController::class, 'index'])->name('user.pesanan.index');
    Route::patch('/pesanan-saya/{pesanan}/batal', [PesananController::class, 'batal'])->name('user.pesanan.batal');
    Route::get('/pesanan-saya/{pesanan}/unduh/{poster}', [PesananController::class, 'unduh'])->name('user.pesanan.unduh');
});

// ===== POV ADMIN (wajib login DAN role admin) ===== //
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('poster', PosterController::class);
    Route::resource('kategori', KategoriPosterController::class)->except('show');

    Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
    Route::get('/pesanan', [AdminPesananController::class, 'index'])->name('pesanan.index');

    // Notifikasi Admin & Monitoring Keranjang Pembeli
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::patch('/notifikasi/baca-semua', [NotifikasiController::class, 'tandaiSemuaDibaca'])->name('notifikasi.baca-semua');
    Route::patch('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'tandaiDibaca'])->name('notifikasi.baca');
});

// ===== ROUTE LOGIN, REGISTER, LOGOUT, LUPA PASSWORD (dari Breeze) ===== //
require __DIR__.'/auth.php';
