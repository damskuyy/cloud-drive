<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FileController;


// Redirect root ke login
Route::get('/', [AuthController::class, 'masuk'])->name('login');
Route::post('/login', [AuthController::class, 'submitMasuk'])->name('login.submit');

// Group route yang butuh autentikasi
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('/folder', App\Http\Controllers\FolderController::class);
    Route::resource('/file', App\Http\Controllers\FileController::class);
    Route::resource('file', FileController::class)->except(['show']);
    Route::get('file/{file}/download', [FileController::class, 'download'])->name('file.download');
    Route::resource('/users', App\Http\Controllers\UsersController::class);
    Route::resource('/berbintang', App\Http\Controllers\BerbintangController::class);
});


// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');