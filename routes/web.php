<?php

use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LupaPasswordController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\VerifikasiEmailController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/buku');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');

    Route::get('/lupa-password', [LupaPasswordController::class, 'create'])->name('password.request');
    Route::post('/lupa-password', [LupaPasswordController::class, 'store'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [LupaPasswordController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [LupaPasswordController::class, 'update'])->middleware('throttle:5,1')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->middleware('throttle:5,1')->name('profil.password');
    Route::resource('buku', BukuController::class)->except(['index', 'show']);

    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang/{buku}', [KeranjangController::class, 'store'])->name('keranjang.store');
    Route::put('/keranjang/{buku}', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang/{buku}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');

    Route::middleware('verified')->group(function () {
        Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    });

    Route::get('/verifikasi-email', [VerifikasiEmailController::class, 'create'])->name('verification.notice');
    Route::post('/verifikasi-email', [VerifikasiEmailController::class, 'store'])->middleware('throttle:5,1')->name('verification.send');
    Route::get('/verifikasi-email/{id}/{hash}', [VerifikasiEmailController::class, 'update'])->middleware('signed')->name('verification.verify');

    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::get('/pesanan/{pesanan}/invoice', [PesananController::class, 'invoice'])->name('pesanan.invoice');
    Route::put('/pesanan/{pesanan}/batalkan', [PesananController::class, 'batalkan'])->name('pesanan.batalkan');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('kategori', KategoriController::class)->except('show');

    Route::get('/admin/pesanan', [AdminPesananController::class, 'index'])->name('admin.pesanan.index');
    Route::put('/admin/pesanan/{pesanan}', [AdminPesananController::class, 'update'])->name('admin.pesanan.update');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/excel', [LaporanController::class, 'excel'])->name('laporan.excel');
});

Route::resource('buku', BukuController::class)->only(['index', 'show']);
