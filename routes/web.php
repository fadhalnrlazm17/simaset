<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriAsetController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\AsetController;
use App\Http\Controllers\MutasiAsetController;

// Redirect awal ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Route untuk Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Route untuk Authenticated User (Sudah Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Asumsi halaman welcome/dashboard kamu ada di view welcome.blade.php
    Route::get('/dashboard', function () {
        return view('welcome', [
            'totalAset' => \App\Models\Aset::count(),
            'totalKategori' => \App\Models\KategoriAset::count(),
            'totalLokasi' => \App\Models\Lokasi::count(),
            'totalMutasi' => \App\Models\MutasiAset::count(),
        ]);
    })->name('dashboard');

    // 🌟 ROUTE UNTUK SEMUA ROLE (Admin, Operator, Viewer)
    Route::middleware('role:admin,operator,viewer')->group(function () {
        // Viewer hanya boleh melihat index aset
        Route::get('/aset', [AsetController::class, 'index'])->name('aset.index');
    });

    // 🔒 ROUTE KHUSUS ADMIN & OPERATOR
    Route::middleware('role:admin,operator')->group(function () {
        Route::resource('kategori-aset', KategoriAsetController::class);
        Route::resource('lokasi', LokasiController::class);
        Route::resource('mutasi-aset', MutasiAsetController::class);

        // Daftarkan resource aset, tapi KECUALIKAN method index karena sudah dideklarasikan di atas
        Route::resource('aset', AsetController::class)->except(['index']);
    });
});
