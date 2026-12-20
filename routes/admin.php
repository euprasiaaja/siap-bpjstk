<?php

use App\Http\Controllers\Admin\AktivitasUserController;
use App\Http\Controllers\Admin\AntreanController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JadwalLayananController;
use App\Http\Controllers\Admin\JenisLayananController;
use App\Http\Controllers\Admin\KategoriPengaduanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LoketController;
use App\Http\Controllers\Admin\NotifikasiController;
use App\Http\Controllers\Admin\PegawaiController;
use App\Http\Controllers\Admin\PengaduanController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\PesertaController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
Route::get('/notifikasi/{id}/baca', [NotifikasiController::class, 'baca'])
    ->whereNumber('id')->name('notifikasi.baca');

Route::prefix('peserta')->name('peserta.')->group(function () {
    Route::get('/', [PesertaController::class, 'index'])->name('index');
    Route::get('/{id}', [PesertaController::class, 'show'])->whereNumber('id')->name('show');
    Route::post('/{id}/status', [PesertaController::class, 'toggleStatus'])->whereNumber('id')->name('status');
});

Route::prefix('pegawai')->name('pegawai.')->group(function () {
    Route::get('/', [PegawaiController::class, 'index'])->name('index');
    Route::get('/buat', [PegawaiController::class, 'create'])->name('create');
    Route::post('/', [PegawaiController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [PegawaiController::class, 'edit'])->whereNumber('id')->name('edit');
    Route::put('/{id}', [PegawaiController::class, 'update'])->whereNumber('id')->name('update');
    Route::post('/{id}/status', [PegawaiController::class, 'toggleStatus'])->whereNumber('id')->name('status');
});

Route::prefix('loket')->name('loket.')->group(function () {
    Route::get('/', [LoketController::class, 'index'])->name('index');
    Route::post('/', [LoketController::class, 'store'])->name('store');
    Route::put('/{id}', [LoketController::class, 'update'])->whereNumber('id')->name('update');
    Route::post('/{id}/status', [LoketController::class, 'toggleStatus'])->whereNumber('id')->name('status');
});

Route::prefix('kategori')->name('kategori.')->group(function () {
    Route::get('/', [KategoriPengaduanController::class, 'index'])->name('index');
    Route::post('/', [KategoriPengaduanController::class, 'store'])->name('store');
    Route::put('/{id}', [KategoriPengaduanController::class, 'update'])->whereNumber('id')->name('update');
    Route::post('/{id}/status', [KategoriPengaduanController::class, 'toggleStatus'])->whereNumber('id')->name('status');
});

Route::prefix('layanan')->name('layanan.')->group(function () {
    Route::get('/', [JenisLayananController::class, 'index'])->name('index');
    Route::post('/', [JenisLayananController::class, 'store'])->name('store');
    Route::put('/{id}', [JenisLayananController::class, 'update'])->whereNumber('id')->name('update');
    Route::post('/{id}/status', [JenisLayananController::class, 'toggleStatus'])->whereNumber('id')->name('status');
});

Route::prefix('jadwal')->name('jadwal.')->group(function () {
    Route::get('/', [JadwalLayananController::class, 'index'])->name('index');
    Route::get('/konfigurasi', [JadwalLayananController::class, 'konfigurasi'])->name('konfigurasi');
    Route::put('/operasional', [JadwalLayananController::class, 'operasional'])->name('operasional');
    Route::post('/template', [JadwalLayananController::class, 'storeTemplate'])->name('template.store');
    Route::put('/template/{id}', [JadwalLayananController::class, 'updateTemplate'])->whereNumber('id')->name('template.update');
    Route::delete('/template/{id}', [JadwalLayananController::class, 'destroyTemplate'])->whereNumber('id')->name('template.destroy');
    Route::post('/generate', [JadwalLayananController::class, 'generate'])->name('generate');
    Route::post('/', [JadwalLayananController::class, 'store'])->name('store');
    Route::put('/{id}', [JadwalLayananController::class, 'update'])->whereNumber('id')->name('update');
    Route::post('/{id}/status', [JadwalLayananController::class, 'toggleStatus'])->whereNumber('id')->name('status');
});

Route::prefix('pengaduan')->name('pengaduan.')->group(function () {
    Route::get('/', [PengaduanController::class, 'index'])->name('index');
    Route::get('/{id}', [PengaduanController::class, 'show'])->whereNumber('id')->name('show');
    Route::post('/{id}/verifikasi', [PengaduanController::class, 'verifikasi'])->whereNumber('id')->name('verifikasi');
    Route::post('/{id}/tugaskan', [PengaduanController::class, 'tugaskan'])->whereNumber('id')->name('tugaskan');
    Route::post('/{id}/tolak', [PengaduanController::class, 'tolak'])->whereNumber('id')->name('tolak');
    Route::get('/{id}/lampiran/{lampiranId}', [PengaduanController::class, 'lampiran'])
        ->whereNumber(['id', 'lampiranId'])->name('lampiran');
});

Route::prefix('antrean')->name('antrean.')->group(function () {
    Route::get('/', [AntreanController::class, 'index'])->name('index');
    Route::get('/{id}', [AntreanController::class, 'show'])->whereNumber('id')->name('show');
    Route::post('/{id}/batal', [AntreanController::class, 'batal'])->whereNumber('id')->name('batal');
});

Route::prefix('laporan')->name('laporan.')->group(function () {
    Route::get('/', [LaporanController::class, 'index'])->name('index');
    Route::get('/pdf', [LaporanController::class, 'pdf'])->name('pdf');
    Route::get('/excel', [LaporanController::class, 'excel'])->name('excel');
    Route::get('/excel/pengaduan', [LaporanController::class, 'excelPengaduan'])->name('excel.pengaduan');
    Route::get('/excel/antrean', [LaporanController::class, 'excelAntrean'])->name('excel.antrean');
});
Route::get('/aktivitas', [AktivitasUserController::class, 'index'])->name('aktivitas.index');
Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
