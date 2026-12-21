<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminKategoriController;
use App\Http\Controllers\AdminLowonganController;
use App\Http\Controllers\AdminPelamarController;
use App\Http\Controllers\AdminPelatihanController;
use App\Http\Controllers\AdminPerusahaanController;
use App\Http\Controllers\AdminPesertaPelatihanController;
use App\Http\Controllers\AdminStatistikController;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\PelamarAksiController;
use App\Http\Controllers\PelamarAuthController;
use App\Http\Controllers\PelatihanController;
use App\Http\Controllers\PerusahaanAuthController;
use App\Http\Controllers\PerusahaanLamaranController;
use App\Http\Controllers\PerusahaanLowonganController;
use App\Http\Controllers\PasswordResetController;
Route::get('/', function () {
    return view('welcome');
});

// Halaman Lowongan Publik (Terhubung ke MySQL)
Route::get('/lowongan', [LowonganController::class, 'index'])
    ->name('lowongan.index');

Route::get('/lowongan/{lowongan}', [LowonganController::class, 'show'])
    ->name('lowongan.show');

// Halaman Pelatihan Publik (Terhubung ke MySQL)
Route::get('/pelatihan', [PelatihanController::class, 'index'])
    ->name('pelatihan.index');

Route::get('/pelatihan/{pelatihan}', [PelatihanController::class, 'show'])
    ->name('pelatihan.show');

// Login Admin
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.process');

// Dashboard Admin
Route::get('/admin/dashboard', [AdminAuthController::class, 'dashboard'])
    ->middleware('auth')
    ->name('admin.dashboard');

// Logout Admin
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('admin.logout');

// CRUD Lowongan Admin
Route::middleware('auth')->prefix('admin/lowongan')->name('admin.lowongan.')->group(function () {
    Route::get('/', [AdminLowonganController::class, 'index'])->name('index');
    Route::get('/create', [AdminLowonganController::class, 'create'])->name('create');
    Route::post('/', [AdminLowonganController::class, 'store'])->name('store');
    Route::get('/{lowongan}/edit', [AdminLowonganController::class, 'edit'])->name('edit');
    Route::put('/{lowongan}', [AdminLowonganController::class, 'update'])->name('update');
    Route::delete('/{lowongan}', [AdminLowonganController::class, 'destroy'])->name('destroy');
});

// CRUD Kategori Pekerjaan Admin
Route::middleware('auth')->prefix('admin/kategori')->name('admin.kategori.')->group(function () {
    Route::get('/', [AdminKategoriController::class, 'index'])->name('index');
    Route::get('/create', [AdminKategoriController::class, 'create'])->name('create');
    Route::post('/', [AdminKategoriController::class, 'store'])->name('store');
    Route::get('/{kategori}/edit', [AdminKategoriController::class, 'edit'])->name('edit');
    Route::put('/{kategori}', [AdminKategoriController::class, 'update'])->name('update');
    Route::delete('/{kategori}', [AdminKategoriController::class, 'destroy'])->name('destroy');
});

// CRUD Pelatihan Keterampilan Admin
Route::middleware('auth')->prefix('admin/pelatihan')->name('admin.pelatihan.')->group(function () {
    Route::get('/', [AdminPelatihanController::class, 'index'])->name('index');
    Route::get('/create', [AdminPelatihanController::class, 'create'])->name('create');
    Route::post('/', [AdminPelatihanController::class, 'store'])->name('store');
    Route::get('/{pelatihan}/edit', [AdminPelatihanController::class, 'edit'])->name('edit');
    Route::put('/{pelatihan}', [AdminPelatihanController::class, 'update'])->name('update');
    Route::delete('/{pelatihan}', [AdminPelatihanController::class, 'destroy'])->name('destroy');
});

// Manajemen Peserta Pelatihan Admin
Route::middleware('auth')->prefix('admin/peserta-pelatihan')->name('admin.peserta_pelatihan.')->group(function () {
    Route::get('/', [AdminPesertaPelatihanController::class, 'index'])->name('index');
    Route::patch('/{pendaftaran}/status', [AdminPesertaPelatihanController::class, 'updateStatus'])->name('status');
});

// Manajemen Data Pelamar Admin
Route::middleware('auth')->prefix('admin/pelamar')->name('admin.pelamar.')->group(function () {
    Route::get('/', [AdminPelamarController::class, 'index'])->name('index');
    Route::get('/create', [AdminPelamarController::class, 'create'])->name('create');
    Route::post('/', [AdminPelamarController::class, 'store'])->name('store');
    Route::get('/{pelamar}', [AdminPelamarController::class, 'show'])->name('show');
    Route::get('/{pelamar}/edit', [AdminPelamarController::class, 'edit'])->name('edit');
    Route::put('/{pelamar}', [AdminPelamarController::class, 'update'])->name('update');
    Route::delete('/{pelamar}', [AdminPelamarController::class, 'destroy'])->name('destroy');
});

// Manajemen & Verifikasi Perusahaan Admin
Route::middleware('auth')->prefix('admin/perusahaan')->name('admin.perusahaan.')->group(function () {
    Route::get('/', [AdminPerusahaanController::class, 'index'])->name('index');
    Route::get('/create', [AdminPerusahaanController::class, 'create'])->name('create');
    Route::post('/', [AdminPerusahaanController::class, 'store'])->name('store');
    Route::get('/{perusahaan}', [AdminPerusahaanController::class, 'show'])->name('show');
    Route::get('/{perusahaan}/edit', [AdminPerusahaanController::class, 'edit'])->name('edit');
    Route::put('/{perusahaan}', [AdminPerusahaanController::class, 'update'])->name('update');
    Route::patch('/{perusahaan}/verifikasi', [AdminPerusahaanController::class, 'verifikasi'])->name('verifikasi');
    Route::delete('/{perusahaan}', [AdminPerusahaanController::class, 'destroy'])->name('destroy');
});

// Statistik & Pemetaan Kebutuhan Tenaga Kerja Admin
Route::middleware('auth')->get('/admin/statistik', [AdminStatistikController::class, 'index'])
    ->name('admin.statistik.index');

// Portal Registrasi, Login, & Dashboard Perusahaan
Route::prefix('perusahaan')->name('perusahaan.')->group(function () {
    Route::get('/register', [PerusahaanAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [PerusahaanAuthController::class, 'register'])->name('register.process');
    Route::get('/login', [PerusahaanAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [PerusahaanAuthController::class, 'login'])->name('login.process');
    Route::get('/dashboard', [PerusahaanAuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [PerusahaanAuthController::class, 'logout'])->name('logout');

    // CRUD Lowongan Mandiri oleh Perusahaan Terverifikasi
    Route::prefix('lowongan')->name('lowongan.')->group(function () {
        Route::get('/', [PerusahaanLowonganController::class, 'index'])->name('index');
        Route::get('/create', [PerusahaanLowonganController::class, 'create'])->name('create');
        Route::post('/', [PerusahaanLowonganController::class, 'store'])->name('store');
        Route::get('/{lowongan}/edit', [PerusahaanLowonganController::class, 'edit'])->name('edit');
        Route::put('/{lowongan}', [PerusahaanLowonganController::class, 'update'])->name('update');
        Route::delete('/{lowongan}', [PerusahaanLowonganController::class, 'destroy'])->name('destroy');
    });

    // Daftar Pelamar Masuk & Seleksi oleh Perusahaan
    Route::get('/lamaran', [PerusahaanLamaranController::class, 'index'])->name('lamaran.index');
    Route::patch('/lamaran/{lamaran}/status', [PerusahaanLamaranController::class, 'updateStatus'])->name('lamaran.status');
});

// Portal Registrasi, Login, Dashboard, Profil, & Aksi Pelamar (Pencari Kerja)
Route::prefix('pelamar')->name('pelamar.')->group(function () {
    Route::get('/register', [PelamarAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [PelamarAuthController::class, 'register'])->name('register.process');
    Route::get('/login', [PelamarAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [PelamarAuthController::class, 'login'])->name('login.process');
    Route::get('/dashboard', [PelamarAuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/profil', [PelamarAuthController::class, 'editProfil'])->name('profil.edit');
    Route::put('/profil', [PelamarAuthController::class, 'updateProfil'])->name('profil.update');
    Route::post('/logout', [PelamarAuthController::class, 'logout'])->name('logout');

    // Aksi Melamar Lowongan & Mendaftar Pelatihan
    Route::post('/lowongan/{lowongan}/lamar', [PelamarAksiController::class, 'lamar'])->name('lowongan.lamar');
    Route::post('/pelatihan/{pelatihan}/daftar', [PelamarAksiController::class, 'daftarPelatihan'])->name('pelatihan.daftar');
});

// Lupa & Reset Password (Berlaku untuk Pelamar, Perusahaan, dan Admin)
Route::get('/lupa-password', [PasswordResetController::class, 'showForgotForm'])
    ->name('password.request');

Route::post('/lupa-password', [PasswordResetController::class, 'sendResetLink'])
    ->name('password.email');

Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
    ->name('password.reset');

Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])
    ->name('password.update');