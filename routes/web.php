<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\UbahPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\KomponenBiayaController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\TagihanPenghuniController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\VerifikasiPembayaranController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [RegisterController::class, 'showRegisterForm'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.store');

Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

Route::get('/lupa-password', [ForgotPasswordController::class, 'showLinkRequestForm'])
    ->name('password.request');

Route::post('/lupa-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->name('password.email');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])
    ->name('password.reset');

Route::post('/reset-password', [ResetPasswordController::class, 'reset'])
    ->name('password.update');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

Route::get(
    '/dashboard',
    [DashboardController::class, 'index']
)
    ->middleware(['auth', 'pemilik'])
    ->name('dashboard');

Route::get('/penghuni/dashboard', function () {
    return view('penghuni.dashboard');
})
    ->middleware(['auth', 'penghuni'])
    ->name('penghuni.dashboard');

Route::get(
    '/penghuni/ubah-password',
    [UbahPasswordController::class, 'edit']
)
    ->middleware(['auth', 'penghuni'])
    ->name('penghuni.password.edit');

Route::put(
    '/penghuni/ubah-password',
    [UbahPasswordController::class, 'update']
)
    ->middleware(['auth', 'penghuni'])
    ->name('penghuni.password.update');

Route::get(
    '/penghuni/tagihan',
    [TagihanPenghuniController::class, 'index']
)
    ->middleware(['auth', 'penghuni'])
    ->name('penghuni.tagihan.index');

Route::get(
    '/penghuni/riwayat',
    [TagihanPenghuniController::class, 'riwayat']
)
    ->middleware(['auth', 'penghuni'])
    ->name('penghuni.riwayat');

Route::get(
    '/penghuni/tagihan/{tagihan}',
    [TagihanPenghuniController::class, 'show']
)
    ->middleware(['auth', 'penghuni'])
    ->name('penghuni.tagihan.show');

Route::post(
    '/penghuni/tagihan/{tagihan}/pembayaran',
    [PembayaranController::class, 'store']
)
    ->middleware(['auth', 'penghuni'])
    ->name('penghuni.pembayaran.store');

Route::resource('kamar', KamarController::class)
    ->only([
        'index',
        'create',
        'store',
        'edit',
        'update',
        'destroy',
    ])
    ->middleware(['auth', 'pemilik']);

Route::resource('penghuni', PenghuniController::class)
    ->only([
        'index',
        'create',
        'store',
        'edit',
        'update',
    ])
    ->middleware(['auth', 'pemilik']);

Route::resource('komponen-biaya', KomponenBiayaController::class)
    ->only(['index','create','store','edit','update','destroy'])
    ->middleware(['auth', 'pemilik']);

Route::resource('tagihan', TagihanController::class)
    ->only(['index','create','store','show','edit','update',
    ])
    ->middleware(['auth', 'pemilik']);

Route::get(
    '/verifikasi-pembayaran',
    [VerifikasiPembayaranController::class, 'index']
)
    ->middleware(['auth', 'pemilik'])
    ->name('verifikasi-pembayaran.index');

Route::get(
    '/verifikasi-pembayaran/{pembayaran}',
    [VerifikasiPembayaranController::class, 'show']
)
    ->middleware(['auth', 'pemilik'])
    ->name('verifikasi-pembayaran.show');

Route::post(
    '/verifikasi-pembayaran/{pembayaran}/terima',
    [VerifikasiPembayaranController::class, 'terima']
)
    ->middleware(['auth', 'pemilik'])
    ->name('verifikasi-pembayaran.terima');

Route::post(
    '/verifikasi-pembayaran/{pembayaran}/tolak',
    [VerifikasiPembayaranController::class, 'tolak']
)
    ->middleware(['auth', 'pemilik'])
    ->name('verifikasi-pembayaran.tolak');

Route::get('/laporan',
    [LaporanController::class, 'index']
)
    ->middleware(['auth', 'pemilik'])
    ->name('laporan.index');