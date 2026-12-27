<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TanamanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/tanaman/{tanaman}', [BerandaController::class, 'show'])->name('tanaman.show');

// Photos are stored in the database, so they are served by PHP rather than as
// static files. Public: the catalogue and detail pages need them.
Route::get('/gambar-tanaman/{tanaman}', [TanamanController::class, 'gambar'])->name('tanaman.gambar');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/tanaman/export-pdf', [TanamanController::class, 'exportPdf'])->name('tanaman.pdf');
    Route::resource('tanaman', TanamanController::class)->except('show');
});
