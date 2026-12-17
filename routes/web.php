<?php

use App\Http\Controllers\Admin\AnggaranController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GajiController;
use App\Http\Controllers\Admin\KaryawanController;
use App\Http\Controllers\Admin\KasController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\ProduksiController;
use App\Http\Controllers\Admin\VerifikasiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\HasilKerjaController;
use App\Http\Controllers\User\ProfilController;
use App\Http\Controllers\User\RiwayatController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/kas', [KasController::class, 'index'])->name('kas');
    Route::post('/kas', [KasController::class, 'store'])->name('kas.store');
    Route::delete('/kas/{transaction:code}', [KasController::class, 'destroy'])->name('kas.destroy');

    Route::get('/anggaran', [AnggaranController::class, 'index'])->name('anggaran');
    Route::post('/anggaran', [AnggaranController::class, 'store'])->name('anggaran.store');
    Route::put('/anggaran/{budget:code}', [AnggaranController::class, 'update'])->name('anggaran.update');
    Route::delete('/anggaran/{budget:code}', [AnggaranController::class, 'destroy'])->name('anggaran.destroy');

    Route::get('/produksi', [ProduksiController::class, 'index'])->name('produksi');

    Route::get('/verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi');
    Route::post('/verifikasi/{production:code}/verify', [VerifikasiController::class, 'verify'])->name('verifikasi.verify');
    Route::post('/verifikasi/{production:code}/reject', [VerifikasiController::class, 'reject'])->name('verifikasi.reject');

    Route::get('/gaji', [GajiController::class, 'index'])->name('gaji');
    Route::post('/gaji/pay', [GajiController::class, 'pay'])->name('gaji.pay');

    Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan');
    Route::post('/karyawan', [KaryawanController::class, 'store'])->name('karyawan.store');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('/laporan/csv', [LaporanController::class, 'exportCsv'])->name('laporan.csv');

    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan');
    Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
    Route::post('/pengaturan/reset', [PengaturanController::class, 'reset'])->name('pengaturan.reset');
});

Route::prefix('user')->middleware(['auth', 'role:user'])->name('user.')->group(function () {
    Route::get('/', fn () => redirect()->route('user.dashboard'));
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::post('/produksi/send-drafts', [UserDashboardController::class, 'sendDrafts'])->name('produksi.send-drafts');

    Route::get('/hasil-kerja', [HasilKerjaController::class, 'create'])->name('hasil-kerja');
    Route::post('/hasil-kerja', [HasilKerjaController::class, 'store'])->name('hasil-kerja.store');
    Route::get('/hasil-kerja/sukses/{production:code}', [HasilKerjaController::class, 'success'])->name('hasil-kerja.sukses');

    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat');
    Route::post('/produksi/{production:code}/send', [RiwayatController::class, 'send'])->name('produksi.send');
    Route::delete('/produksi/{production:code}', [RiwayatController::class, 'destroy'])->name('produksi.destroy');

    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::post('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
});

// Redirect URL lama (.html / /konveksifin/*) ke rute Laravel PHP
Route::get('/index.html', fn () => redirect()->route('home'));
Route::get('/login.html', fn () => redirect()->route('login'));
Route::get('/konveksifin', fn () => redirect()->route('home'));
Route::get('/konveksifin/index.html', fn () => redirect()->route('home'));
Route::get('/konveksifin/login.html', fn () => redirect()->route('login'));
Route::get('/konveksifin/admin/{page}.html', fn (string $page) => redirect('/admin/'.$page));
Route::get('/konveksifin/user/{page}.html', fn (string $page) => redirect('/user/'.$page));
Route::get('/admin/{page}.html', fn (string $page) => redirect('/admin/'.$page));
Route::get('/user/{page}.html', fn (string $page) => redirect('/user/'.$page));
