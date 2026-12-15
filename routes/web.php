<?php

use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\PenyakitController;
use App\Http\Controllers\Admin\GejalaController;
use App\Http\Controllers\Admin\PertanyaanController;
use App\Http\Controllers\Admin\CfPakarController;
use App\Http\Controllers\Admin\StatistikController;
use App\Http\Controllers\Auth\AdminAuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

// ==============================
// PUBLIC
// ==============================

Route::get('/', [PublicController::class, 'index'])
    ->name('index');

Route::post('/konsultasi', [PublicController::class, 'store'])
    ->name('konsultasi.store');

Route::get('/konsultasi/hasil/{id}', [PublicController::class, 'show'])
    ->name('konsultasi.show');


// ==============================
// ADMIN AUTHENTICATION
// ==============================

Route::get('/admin/login', [AdminAuthenticatedSessionController::class, 'create'])
    ->name('login');

Route::post('/admin/login', [AdminAuthenticatedSessionController::class, 'store'])
    ->name('admin.login.store');

Route::post('/admin/logout', [AdminAuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth:admin')
    ->name('admin.logout');


// ==============================
// ADMIN PANEL
// ==============================

Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function () {

        return view('private.index', [
            'totalPenyakit' => DB::table('penyakit')->count(),
            'totalGejala' => DB::table('gejala')->count(),
            'totalPertanyaan' => DB::table('pertanyaan')->count(),
            'totalAturan' => DB::table('cf_pakar')->count(),
        ]);

    })->name('dashboard');

    Route::resource('penyakit', PenyakitController::class)
        ->except(['show']);

    Route::resource('gejala', GejalaController::class)
        ->except(['show']);

    Route::resource('pertanyaan', PertanyaanController::class)
        ->except(['show']);

    Route::resource('cf-pakar', CfPakarController::class)
        ->except(['show']);

    Route::get('/statistik', [StatistikController::class, 'index'])
        ->name('statistik.index');
});
