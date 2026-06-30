<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KrsController;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        Route::resource('dosen', DosenController::class);
        Route::resource('mahasiswa', MahasiswaController::class);
        Route::resource('mata-kuliah', MataKuliahController::class)->parameters(['mata-kuliah' => 'mata_kuliah']);
        Route::resource('jadwal', JadwalController::class);
        Route::get('/admin/krs', [KrsController::class, 'indexAdmin'])->name('admin.krs');
    });

    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/jadwal-kuliah', [JadwalController::class, 'lihatJadwal'])->name('mahasiswa.jadwal');
        Route::get('/krs', [KrsController::class, 'index'])->name('krs.index');
        Route::post('/krs', [KrsController::class, 'store'])->name('krs.store');
        Route::delete('/krs/{kr}', [KrsController::class, 'destroy'])->name('krs.destroy');
        Route::get('/krs-export', [KrsController::class, 'export'])->name('krs.export');
    });
});
