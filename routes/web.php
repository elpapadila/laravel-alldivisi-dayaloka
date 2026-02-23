<?php

use App\Http\Controllers\Admin\PemesananController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonaturController;
use App\Http\Controllers\Finance\CelenganController;
use App\Http\Controllers\Finance\PembayaranSppController;
use App\Http\Controllers\MarketingController;
use App\Http\Controllers\Finance\SiswaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Finance\LaporanSppController;
use App\Http\Controllers\Sdm\GajiController;
use App\Http\Controllers\Sdm\KpiTargetController;
use App\Http\Controllers\SurveyBimbaController;
use App\Http\Controllers\UserController;


// Route Login
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Bungkus route yang butuh login dengan Middleware 'auth'
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    // Grouping untuk SDM / Manajemen Gaji
Route::prefix('sdm')->name('sdm.')->group(function () {
    Route::resource('gaji', GajiController::class);
    Route::get('gaji/{id}/delete', [GajiController::class, 'destroy'])->name('gaji.delete');
            // Manajemen Target KPI
    Route::prefix('target')->name('target.')->group(function () {
        Route::get('/', [KpiTargetController::class, 'index'])->name('index');
        Route::get('/create', [KpiTargetController::class, 'create'])->name('create');
        Route::post('/store', [KpiTargetController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [KpiTargetController::class, 'edit'])->name('edit');
        Route::put('/{id}/update', [KpiTargetController::class, 'update'])->name('update');
        Route::delete('/{id}', [KpiTargetController::class, 'destroy'])->name('destroy');
    });
});

    // --- AREA MARKETING ---
Route::prefix('marketing')->name('marketing.')->group(function () {

    Route::get('/donatur', [DonaturController::class, 'index'])->name('donatur.index');
    Route::get('/donatur/create', [DonaturController::class, 'create'])->name('donatur.create');
    Route::post('/donatur/store', [DonaturController::class, 'store'])->name('donatur.store');
    Route::get('/donatur/{id}/edit', [DonaturController::class, 'edit'])->name('donatur.edit');
    Route::put('/donatur/{id}', [DonaturController::class, 'update'])->name('donatur.update');
    Route::delete('/donatur/{id}', [DonaturController::class, 'destroy'])->name('donatur.destroy');

    // Dashboard Performa KPI
    Route::get('/marketing/export', [MarketingController::class, 'export'])->name('export');
    Route::get('/dashboard', [MarketingController::class, 'marketingDashboard'])->name('dashboard');

    // Manajemen Data Majelis (Existing)
    Route::get('/', [MarketingController::class, 'index'])->name('index');
    Route::get('/create', [MarketingController::class, 'create'])->name('create');
    Route::post('/store', [MarketingController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [MarketingController::class, 'edit'])->name('edit');
    Route::put('/{id}', [MarketingController::class, 'update'])->name('update');
    Route::delete('/{id}', [MarketingController::class, 'hapus'])->name('hapus');

    // Manajemen Target KPI
    Route::prefix('target')->name('target.')->group(function () {
        Route::get('/', [KpiTargetController::class, 'index'])->name('index');
        Route::get('/create', [KpiTargetController::class, 'create'])->name('create');
        Route::post('/store', [KpiTargetController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [KpiTargetController::class, 'edit'])->name('edit');
        Route::put('/{id}/update', [KpiTargetController::class, 'update'])->name('update');
        Route::delete('/{id}', [KpiTargetController::class, 'destroy'])->name('destroy');
    });
});

// --- AREA FINANCE ---
Route::prefix('finance')->name('finance.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'financeDashboard'])->name('dashboard');


    // 1. Sub-Payung: Celengan (Pemasukan Marketing)
    Route::name('celengan.')->group(function () {
        Route::get('/pemasukan', [CelenganController::class, 'index'])->name('index');
        Route::get('/pemasukan/create', [CelenganController::class, 'create'])->name('create');
        Route::post('/pemasukan/store', [CelenganController::class, 'store'])->name('store');
        Route::get('/pemasukan/{id}/edit', [CelenganController::class, 'edit'])->name('edit');
        Route::put('/pemasukan/{id}/update', [CelenganController::class, 'update'])->name('update');
        Route::delete('/pemasukan/{id}/delete', [CelenganController::class, 'hapus'])->name('hapus');

        // TARUH DISINI: Route AJAX untuk ambil jumlah awal otomatis
        Route::get('/get-jumlah-awal/{majelis_id}', [CelenganController::class, 'getJumlahAwal'])->name('getJumlahAwal');
    });

    // 2. Sub-Payung: SPP Bimba
    Route::prefix('spp')->name('spp.')->group(function () {
        // Manajemen Siswa
        Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
        Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
        Route::post('/siswa/store', [SiswaController::class, 'store'])->name('siswa.store');
        Route::get('/siswa/{id}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
        Route::put('/siswa/{id}/update', [SiswaController::class, 'update'])->name('siswa.update');
        Route::delete('/siswa/{id}/delete', [SiswaController::class, 'destroy'])->name('siswa.destroy');

        Route::get('/laporan', [LaporanSppController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/download', [LaporanSppController::class, 'downloadPdf'])->name('laporan.download');

        // Pembayaran SPP
        Route::prefix('bayar')->name('bayar.')->group(function () {
            Route::get('/', [PembayaranSppController::class, 'index'])->name('index');
            Route::get('/create', [PembayaranSppController::class, 'create'])->name('create');
            Route::post('/store', [PembayaranSppController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [PembayaranSppController::class, 'edit'])->name('edit');
            Route::put('/{id}/update', [PembayaranSppController::class, 'update'])->name('update');
            Route::delete('/{id}/delete', [PembayaranSppController::class, 'destroy'])->name('destroy');
            Route::get('/get-siswa/{unit}', [PembayaranSppController::class, 'getSiswaByUnit'])->name('getSiswaByUnit');
        });
    });
});

    // --- AREA MANAGEMENT USER (PENGATURAN) ---
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::put('/{id}/update', [UserController::class, 'update'])->name('update'); // Tambahkan ini
        Route::delete('/{id}/delete', [UserController::class, 'destroy'])->name('destroy');
    });

    // --- AREA ADMIN (PEMESANAN BARANG) ---
    Route::prefix('admin/pemesanan')->name('admin.pemesanan.')->group(function () {
        Route::get('/', [PemesananController::class, 'index'])->name('index');
        Route::get('/create', [PemesananController::class, 'create'])->name('create');
        Route::post('/store', [PemesananController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [PemesananController::class, 'edit'])->name('edit');
        Route::put('/{id}/update', [PemesananController::class, 'update'])->name('update');
        Route::delete('/{id}/delete', [PemesananController::class, 'destroy'])->name('destroy');
        Route::get('/laporan', [PemesananController::class, 'laporan'])->name('laporan');
    });
    // --- AREA DIVISI SURVEYOR ---
Route::prefix('surveyor')->name('surveyor.')->group(function () {

    // Route untuk Survey Bimba
    Route::get('/bimba', [SurveyBimbaController::class, 'indexBimba'])->name('bimba.index');
    Route::get('/bimba/create', [SurveyBimbaController::class, 'createBimba'])->name('bimba.create');
    Route::post('/bimba/store', [SurveyBimbaController::class, 'storeBimba'])->name('bimba.store');
    Route::get('/bimba/edit/{id}', [SurveyBimbaController::class, 'editBimba'])->name('bimba.edit');
    Route::put('/bimba/update/{id}', [SurveyBimbaController::class, 'updateBimba'])->name('bimba.update');
    Route::delete('/bimba/delete/{id}', [SurveyBimbaController::class, 'destroyBimba'])->name('bimba.destroy');

    // --- Route untuk Survey TK/Paud ---
    Route::get('/tk-paud', [SurveyBimbaController::class, 'indexTk'])->name('tk.index');
    Route::get('/tk-paud/create', [SurveyBimbaController::class, 'createTk'])->name('tk.create');
    Route::post('/tk-paud/store', [SurveyBimbaController::class, 'storeTk'])->name('tk.store');
    Route::get('/tk-paud/edit/{id}', [SurveyBimbaController::class, 'editTk'])->name('tk.edit');
    Route::put('/tk-paud/update/{id}', [SurveyBimbaController::class, 'updateTk'])->name('tk.update');
    Route::delete('/tk-paud/delete/{id}', [SurveyBimbaController::class, 'destroyTk'])->name('tk.destroy');
});
});



