<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LokasiController;
use App\Http\Controllers\KelolaLaporanController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return match (request()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'petugas' => redirect()->route('petugas.dashboard'),
            'mahasiswa' => redirect()->route('laporan.create'),
            default => redirect()->route('mahasiswa.dashboard'),
        };
    })->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');

        Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
        Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store');
        Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/admin/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
        Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
        Route::get('/admin/lokasi', [LokasiController::class, 'index'])->name('admin.lokasi.index');
        Route::get('/admin/lokasi/create', [LokasiController::class, 'create'])->name('admin.lokasi.create');
        Route::post('/admin/lokasi', [LokasiController::class, 'store'])->name('admin.lokasi.store');
        Route::get('/admin/lokasi/{lokasi}/edit', [LokasiController::class, 'edit'])->name('admin.lokasi.edit');
        Route::put('/admin/lokasi/{lokasi}', [LokasiController::class, 'update'])->name('admin.lokasi.update');
        Route::delete('/admin/lokasi/{lokasi}', [LokasiController::class, 'destroy'])->name('admin.lokasi.destroy');
    });

    // Bagian Anggota 3: kelola laporan (petugas dan admin)
    Route::middleware('role:petugas,admin')->prefix('kelola')->name('kelola.')->group(function () {
        Route::get('/dashboard', [KelolaLaporanController::class, 'dashboard'])->name('dashboard');
        Route::get('/laporan', [KelolaLaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/{laporan}', [KelolaLaporanController::class, 'show'])->name('laporan.show');
        Route::put('/laporan/{laporan}', [KelolaLaporanController::class, 'update'])->name('laporan.update');
        Route::get('/tracking', [KelolaLaporanController::class, 'tracking'])->name('tracking');
    });

    Route::middleware('role:petugas')->group(function () {
        Route::get('/petugas/dashboard', [KelolaLaporanController::class, 'dashboard'])
            ->name('petugas.dashboard');
    });

    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/mahasiswa/dashboard', function () {
            return view('dashboard.mahasiswa');
        })->name('mahasiswa.dashboard');

        Route::get('/mahasiswa/laporan/create', [LaporanController::class, 'create'])->name('laporan.create');
        Route::post('/mahasiswa/laporan', [LaporanController::class, 'store'])->name('laporan.store');
        Route::get('/mahasiswa/laporan', [LaporanController::class, 'index'])->name('mahasiswa.laporan.index');
        Route::get('/mahasiswa/laporan/{id}', [LaporanController::class, 'show'])->name('laporan.show');
    });
});

Route::get('/', function () {
    return redirect()->route('login');
});