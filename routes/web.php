<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\Pembeli;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/konser/{konser}', [BerandaController::class, 'show'])->name('konser.show');

/*
|--------------------------------------------------------------------------
| Otentikasi (pendaftaran, login, logout)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/daftar', [AuthController::class, 'formDaftar'])->name('register');
    Route::post('/daftar', [AuthController::class, 'daftar'])->name('register.store');
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    // throttle: maksimal 5 percobaan login per menit (mencegah brute force)
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Pembeli
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:pembeli'])->prefix('pembeli')->name('pembeli.')->group(function () {
    Route::get('/dashboard', [Pembeli\DashboardController::class, 'index'])->name('dashboard');

    // Melihat status pendaftaran akun (+ ajukan ulang jika ditolak)
    Route::get('/status-akun', [Pembeli\AkunController::class, 'status'])->name('akun.status');
    Route::put('/status-akun', [Pembeli\AkunController::class, 'ajukanUlang'])->name('akun.ajukan-ulang');
    Route::get('/status-akun/identitas', [Pembeli\AkunController::class, 'identitas'])->name('akun.identitas');

    // Melihat pengumuman
    Route::get('/pengumuman', [Pembeli\PengumumanController::class, 'index'])->name('pengumuman.index');
    Route::get('/pengumuman/{pengumuman}', [Pembeli\PengumumanController::class, 'show'])->name('pengumuman.show');

    // Fitur di bawah ini hanya untuk akun yang sudah DITERIMA admin
    Route::middleware('akun.diterima')->group(function () {
        Route::get('/konser/{konser}/beli', [Pembeli\PembelianController::class, 'create'])->name('pembelian.create');
        Route::post('/konser/{konser}/beli', [Pembeli\PembelianController::class, 'store'])->name('pembelian.store');
        Route::get('/pembelian', [Pembeli\PembelianController::class, 'index'])->name('pembelian.index');
        Route::get('/pembelian/{pembelian}', [Pembeli\PembelianController::class, 'show'])->name('pembelian.show');
        Route::get('/pembelian/{pembelian}/e-tiket', [Pembeli\PembelianController::class, 'tiket'])->name('pembelian.tiket');

        // Konfirmasi pembayaran (upload bukti transfer)
        Route::post('/pembelian/{pembelian}/pembayaran', [Pembeli\PembayaranController::class, 'store'])->name('pembayaran.store');
        Route::get('/pembayaran/{pembayaran}/bukti', [Pembeli\PembayaranController::class, 'bukti'])->name('pembayaran.bukti');
    });
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Verifikasi pendaftaran akun
    Route::get('/akun', [Admin\AkunController::class, 'index'])->name('akun.index');
    Route::get('/akun/{user}', [Admin\AkunController::class, 'show'])->name('akun.show');
    Route::get('/akun/{user}/identitas', [Admin\AkunController::class, 'identitas'])->name('akun.identitas');
    Route::patch('/akun/{user}/verifikasi', [Admin\AkunController::class, 'verifikasi'])->name('akun.verifikasi');

    // Verifikasi pembelian tiket
    Route::get('/pembelian', [Admin\PembelianController::class, 'index'])->name('pembelian.index');
    Route::get('/pembelian/{pembelian}', [Admin\PembelianController::class, 'show'])->name('pembelian.show');
    Route::patch('/pembelian/{pembelian}/verifikasi', [Admin\PembelianController::class, 'verifikasi'])->name('pembelian.verifikasi');

    // Verifikasi pembayaran
    Route::get('/pembayaran', [Admin\PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('/pembayaran/{pembayaran}', [Admin\PembayaranController::class, 'show'])->name('pembayaran.show');
    Route::get('/pembayaran/{pembayaran}/bukti', [Admin\PembayaranController::class, 'bukti'])->name('pembayaran.bukti');
    Route::patch('/pembayaran/{pembayaran}/verifikasi', [Admin\PembayaranController::class, 'verifikasi'])->name('pembayaran.verifikasi');

    // CRUD pengumuman & konser
    Route::resource('pengumuman', Admin\PengumumanController::class)
        ->except('show')->parameters(['pengumuman' => 'pengumuman']);
    Route::resource('konser', Admin\KonserController::class)
        ->except('show')->parameters(['konser' => 'konser']);

    // Pemantauan kesehatan aplikasi
    Route::get('/status-sistem', [Admin\StatusSistemController::class, 'index'])->name('status-sistem');
});
