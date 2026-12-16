<?php

use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\TopsisController;
use Illuminate\Support\Facades\Route;

// Modul 1: Dashboard & Visualisasi
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Modul 2: Kriteria & Bobot + Preset
Route::get('/kriteria', [KriteriaController::class, 'index'])->name('kriteria.index');
Route::post('/kriteria', [KriteriaController::class, 'store'])->name('kriteria.store');
Route::put('/kriteria/{kriteria}', [KriteriaController::class, 'update'])->name('kriteria.update');
Route::delete('/kriteria/{kriteria}', [KriteriaController::class, 'destroy'])->name('kriteria.destroy');
Route::post('/kriteria/preset/{type}', [KriteriaController::class, 'preset'])->name('kriteria.preset');

// Modul 3: Alternatif Laptop
Route::get('/alternatif', [AlternatifController::class, 'index'])->name('alternatif.index');
Route::post('/alternatif', [AlternatifController::class, 'store'])->name('alternatif.store');
Route::put('/alternatif/{alternatif}', [AlternatifController::class, 'update'])->name('alternatif.update');
Route::delete('/alternatif/{alternatif}', [AlternatifController::class, 'destroy'])->name('alternatif.destroy');

// Modul 4: Penilaian Matriks X
Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
Route::post('/penilaian', [PenilaianController::class, 'store'])->name('penilaian.store');

// Modul 5: Detail Perhitungan TOPSIS 6 Tahap
Route::get('/perhitungan', [TopsisController::class, 'index'])->name('perhitungan.index');

// Modul 6: Laporan A4 & Ekspor CSV
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::get('/laporan/export-csv', [LaporanController::class, 'exportCsv'])->name('laporan.export-csv');
