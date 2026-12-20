<?php

use App\Http\Controllers\Pegawai\AntreanController;
use App\Http\Controllers\Pegawai\DashboardController;
use App\Http\Controllers\Pegawai\NotifikasiController;
use App\Http\Controllers\Pegawai\PengaduanController;
use App\Http\Controllers\Pegawai\ProfilController;
use App\Http\Controllers\Pegawai\RiwayatController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
Route::get('/notifikasi/{id}/baca', [NotifikasiController::class, 'baca'])
    ->whereNumber('id')->name('notifikasi.baca');

Route::prefix('pengaduan')->name('pengaduan.')->group(function () {
    Route::get('/', [PengaduanController::class, 'index'])->name('index');
    Route::get('/langsung', [PengaduanController::class, 'create'])->name('create');
    Route::post('/langsung', [PengaduanController::class, 'store'])->name('store');

    Route::get('/{id}', [PengaduanController::class, 'show'])->whereNumber('id')->name('show');
    Route::post('/{id}/tanggapi', [PengaduanController::class, 'tanggapi'])->whereNumber('id')->name('tanggapi');
    Route::get('/{id}/lampiran/{lampiranId}', [PengaduanController::class, 'lampiran'])
        ->whereNumber(['id', 'lampiranId'])->name('lampiran');
});

Route::prefix('antrean')->name('antrean.')->group(function () {
    Route::get('/', [AntreanController::class, 'index'])->name('index');
    Route::get('/validasi', [AntreanController::class, 'validasiForm'])->name('validasi');
    Route::post('/validasi', [AntreanController::class, 'validasiProses'])->name('validasi.proses');
    Route::get('/langsung', [AntreanController::class, 'create'])->name('create');
    Route::post('/langsung', [AntreanController::class, 'store'])->name('store');

    Route::post('/{id}/panggil', [AntreanController::class, 'panggil'])->whereNumber('id')->name('panggil');
    Route::post('/{id}/mulai', [AntreanController::class, 'mulai'])->whereNumber('id')->name('mulai');
    Route::post('/{id}/selesai', [AntreanController::class, 'selesai'])->whereNumber('id')->name('selesai');
    Route::post('/{id}/lewati', [AntreanController::class, 'lewati'])->whereNumber('id')->name('lewati');
});

Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');

Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
