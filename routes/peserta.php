<?php

use App\Http\Controllers\Peserta\AntreanController;
use App\Http\Controllers\Peserta\DashboardController;
use App\Http\Controllers\Peserta\NotifikasiController;
use App\Http\Controllers\Peserta\PengaduanController;
use App\Http\Controllers\Peserta\ProfilController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');

Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
Route::get('/notifikasi/{id}/baca', [NotifikasiController::class, 'baca'])
    ->whereNumber('id')->name('notifikasi.baca');

Route::prefix('pengaduan')->name('pengaduan.')->group(function () {
    Route::get('/', [PengaduanController::class, 'index'])->name('index');
    Route::get('/riwayat', [PengaduanController::class, 'riwayat'])->name('riwayat');
    Route::get('/buat', [PengaduanController::class, 'create'])->name('create');
    Route::post('/', [PengaduanController::class, 'store'])->middleware('throttle:10,1')->name('store');
    Route::get('/lacak', [PengaduanController::class, 'lacak'])->name('lacak');

    Route::get('/{id}', [PengaduanController::class, 'show'])->whereNumber('id')->name('show');
    Route::post('/{id}/balas', [PengaduanController::class, 'balas'])->whereNumber('id')->name('balas');
    Route::post('/{id}/nilai', [PengaduanController::class, 'nilai'])->whereNumber('id')->name('nilai');
    Route::get('/{id}/lampiran/{lampiranId}', [PengaduanController::class, 'lampiran'])
        ->whereNumber(['id', 'lampiranId'])->name('lampiran');
});

Route::prefix('antrean')->name('antrean.')->group(function () {
    Route::get('/', [AntreanController::class, 'index'])->name('index');
    Route::get('/riwayat', [AntreanController::class, 'riwayat'])->name('riwayat');
    Route::get('/buat', [AntreanController::class, 'create'])->name('create');
    Route::get('/jadwal', [AntreanController::class, 'jadwal'])->name('jadwal');
    Route::post('/', [AntreanController::class, 'store'])->middleware('throttle:10,1')->name('store');

    Route::get('/{id}', [AntreanController::class, 'show'])->whereNumber('id')->name('show');
    Route::get('/{id}/qr', [AntreanController::class, 'qr'])->whereNumber('id')->name('qr');
    Route::post('/{id}/batal', [AntreanController::class, 'batal'])->whereNumber('id')->name('batal');
    Route::post('/{id}/nilai', [AntreanController::class, 'nilai'])->whereNumber('id')->name('nilai');
});
