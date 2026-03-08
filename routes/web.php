<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProduksiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\LaporanController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Password Reset Routes
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request')->middleware('guest');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email')->middleware('guest');
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset')->middleware('guest');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update')->middleware('guest');

Route::middleware('auth')->group(function () {
    Route::get('/', [ProduksiController::class, 'index']);
    Route::post('/predict', [ProduksiController::class, 'store']);

    // Python ML API
    Route::get('/model/metrics', [ProduksiController::class, 'getModelMetrics'])->name('model.metrics');
    Route::post('/model/retrain', [ProduksiController::class, 'retrainModel'])->name('model.retrain');
    Route::post('/model/upload-csv', [ProduksiController::class, 'uploadCsv'])->name('model.upload');
    // Aktual & Status
    Route::put('/produksi/{id}/aktual', [ProduksiController::class, 'updateAktual'])->name('produksi.aktual');
    Route::put('/produksi/{id}/status', [ProduksiController::class, 'updateStatus'])->name('produksi.status');

    // Laporan
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');

    // DataTables API
    Route::get('/data/riwayat', [ProduksiController::class, 'dataRiwayat'])->name('data.riwayat');
    Route::get('/data/evaluasi', [ProduksiController::class, 'dataEvaluasi'])->name('data.evaluasi');
    Route::get('/admin/operator/data', [UserController::class, 'dataOperator'])->name('operator.data');

    // User Management API
    Route::post('/admin/operator', [UserController::class, 'store'])->name('operator.store');
    Route::put('/admin/operator/{id}', [UserController::class, 'update'])->name('operator.update');
    Route::delete('/admin/operator/{id}', [UserController::class, 'destroy'])->name('operator.destroy');
});