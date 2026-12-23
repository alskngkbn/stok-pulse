<?php

use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Pegawai\DashboardController as PegawaiDashboardController;
use App\Http\Controllers\Shared\BarangBrowseController;
use App\Http\Controllers\Shared\RiwayatStokController;
use App\Http\Controllers\Shared\StokKeluarController;
use App\Http\Controllers\Shared\StokMasukController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Manajemen Stok Barang
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('pegawai.dashboard');
    }
    return redirect()->route('login');
});

// Autentikasi (Login & Logout)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Redirect generic dashboard
    Route::get('/dashboard', function () {
        return Auth::user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('pegawai.dashboard');
    })->name('dashboard');

    // Fitur Bersama (Shared: Admin & Pegawai)
    Route::get('/stok/masuk', [StokMasukController::class, 'create'])->name('stock.in');
    Route::post('/stok/masuk', [StokMasukController::class, 'store'])->name('stock.in.store');

    Route::get('/stok/keluar', [StokKeluarController::class, 'create'])->name('stock.out');
    Route::post('/stok/keluar', [StokKeluarController::class, 'store'])->name('stock.out.store');

    Route::get('/stok/history', RiwayatStokController::class)->name('stock.history');
    Route::get('/barang/browse', [BarangBrowseController::class, 'index'])->name('barang.browse');

    // Area Khusus Pegawai
    Route::middleware('role:pegawai')->prefix('pegawai')->name('pegawai.')->group(function () {
        Route::get('/dashboard', PegawaiDashboardController::class)->name('dashboard');
    });

    // Area Khusus Admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

        // CRUD Kategori
        Route::resource('kategori', KategoriController::class)->except(['show']);

        // CRUD Barang
        Route::resource('barang', BarangController::class)->except(['show']);

        // CRUD User (Khusus Pegawai - Admin Tunggal Terjaga)
        Route::resource('users', UserController::class)->except(['show']);

        // Laporan & Cetak
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/print', [LaporanController::class, 'print'])->name('laporan.print');
    });
});
