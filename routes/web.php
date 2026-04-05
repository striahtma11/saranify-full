<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\Admin\SiswaController; 

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- 1. PUBLIC ROUTES ---
Route::get('/', function () { 
    return view('landing'); 
})->name('landing');

// --- 2. AUTH ROUTES ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// API Helper untuk mengambil data siswa
Route::get('/api/get-siswa/{nisn}', [AuthController::class, 'getSiswaByNisn']);

// --- 3. ADMIN ROUTES ---
Route::prefix('admin')->middleware('auth:admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'adminDashboard'])->name('dashboard');
    
    // --- KATEGORI ---
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori');
    Route::post('/kategori/store', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/update/{id}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/destroy/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

    // --- SISWA (CRUD) ---
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa'); 
    Route::post('/siswa/store', [SiswaController::class, 'store'])->name('siswa.store');
    Route::put('/siswa/update/{nisn}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::delete('/siswa/destroy/{nisn}', [SiswaController::class, 'destroy'])->name('siswa.destroy');
    
    // --- ASPIRASI (Admin View) ---
    Route::get('/aspirasi', [AspirasiController::class, 'index'])->name('aspirasi.index');
    Route::post('/aspirasi/tanggapi', [AspirasiController::class, 'storeTanggapan'])->name('aspirasi.tanggapi');
});

// --- 4. SISWA ROUTES ---
Route::prefix('siswa')->middleware('auth:siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaController::class, 'dashboardSiswa'])->name('dashboard');
    
    // HANYA ADA SATU MENU UTAMA UNTUK LAPORAN (INPUT & RIWAYAT GABUNG)
    Route::get('/aspirasi', [SiswaController::class, 'showLapor'])->name('aspirasi.index'); // Nama route disederhanakan
    Route::post('/aspirasi/store', [SiswaController::class, 'storeLaporan'])->name('aspirasi.store');
});