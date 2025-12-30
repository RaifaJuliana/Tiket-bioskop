<?php

use Illuminate\Support\Facades\Route;

// Landing page utama
Route::get('/', function() { return view('landing'); });

// Portal pemesanan tiket konser (form publik)
Route::get('/pesan-tiket', [App\Http\Controllers\TiketController::class, 'formulirPemesanan'])->name('formulir.pemesanan');
Route::post('/pesan', [App\Http\Controllers\TiketController::class, 'prosesPemesanan'])->name('proses.pemesanan');

// Login admin
Route::get('/admin/login', [App\Http\Controllers\LoginController::class, 'tampilkanLogin'])->name('login.admin');
Route::post('/admin/login', [App\Http\Controllers\LoginController::class, 'prosesLogin'])->name('proses.login');
Route::get('/admin/logout', [App\Http\Controllers\LoginController::class, 'logout'])->name('logout.admin');

// Admin landing page
Route::get('/admin', function() {
    if (!session('admin_logged_in')) {
        return redirect()->route('login.admin');
    }
    return view('admin_landing');
})->name('admin.landing');

// Modul admin: daftar pesanan, hapus tiket, edit tiket
Route::get('/admin/daftar-pemesan', [App\Http\Controllers\PenggunaController::class, 'daftarPemesan'])->name('admin.daftar.pesanan');
Route::get('/admin/edit-pemesanan/{id}', [App\Http\Controllers\PenggunaController::class, 'formEditTiket']);
Route::put('/admin/edit-pemesanan/{id}', [App\Http\Controllers\PenggunaController::class, 'updateTiket']);
Route::delete('/admin/hapus/{id}', [App\Http\Controllers\PenggunaController::class, 'hapusPemesanan'])->name('admin.hapus.pemesanan');

// Modul check-in tiket
Route::get('/admin/checkin', [App\Http\Controllers\CheckinController::class, 'formulirCheckin'])->name('admin.formulir.checkin');
Route::post('/admin/checkin', [App\Http\Controllers\CheckinController::class, 'prosesCheckin'])->name('admin.proses.checkin');

// Modul laporan kehadiran
Route::get('/admin/laporan', [App\Http\Controllers\PenggunaController::class, 'laporanKehadiran'])->name('admin.laporan.kehadiran');
