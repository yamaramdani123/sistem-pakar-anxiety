<?php

use App\Http\Controllers\HomepageController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GejalaController;
use App\Http\Controllers\Admin\GangguanController;
use App\Http\Controllers\Admin\BasisPengetahuanController;
use App\Http\Controllers\Admin\DiagnosaController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\ArtikelController as AdminArtikelController;
use App\Http\Controllers\Admin\SelfHelpController as AdminSelfHelpController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomepageController::class, 'index'])->name('home');
Route::get('/informasi', [HomepageController::class, 'informasi'])->name('informasi');

Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{slug}', [ArtikelController::class, 'show'])->name('artikel.show');

Route::get('/konsultasi', [KonsultasiController::class, 'index'])->name('konsultasi.index');
Route::post('/konsultasi/proses', [KonsultasiController::class, 'proses'])->name('konsultasi.proses');
Route::get('/konsultasi/hasil', [KonsultasiController::class, 'hasil'])->name('konsultasi.hasil');

Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
Route::get('/riwayat/{diagnosa}', [RiwayatController::class, 'show'])->name('riwayat.show');
Route::get('/riwayat/{diagnosa}/pdf', [RiwayatController::class, 'exportPdf'])->name('riwayat.pdf');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('admin')->name('admin.')->middleware(['admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('/gejala', GejalaController::class)->parameters([
            'gejala' => 'gejalum'
        ]);

        Route::resource('/gangguan', GangguanController::class);

        Route::resource('/basis-pengetahuan', BasisPengetahuanController::class);

        Route::resource('/artikel', AdminArtikelController::class);

        Route::resource('/self-help', AdminSelfHelpController::class)->names('self_help');

        Route::get('/diagnosa', [DiagnosaController::class, 'index'])->name('diagnosa.index');
        Route::get('/diagnosa/{diagnosa}', [DiagnosaController::class, 'show'])->name('diagnosa.show');
        Route::delete('/diagnosa/{diagnosa}', [DiagnosaController::class, 'destroy'])->name('diagnosa.destroy');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf/{diagnosa}', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
        Route::get('/laporan/pdf-all', [LaporanController::class, 'exportAllPdf'])->name('laporan.pdf-all');

        Route::get('/diagnosa/export-csv', [DiagnosaController::class, 'exportCsv'])->name('diagnosa.export-csv');
        Route::get('/diagnosa/export-csv-filtered', [DiagnosaController::class, 'exportCsvFiltered'])->name('diagnosa.export-csv-filtered');

        Route::get('/export-excel', [ExportController::class, 'excel'])->name('export.excel');
        Route::get('/export-excel-filtered', [ExportController::class, 'excel'])->name('export.excel-filtered');
    });
});

require __DIR__ . '/auth.php';
