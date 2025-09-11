<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\FolderController;


// Redirect root ke login
Route::get('/', [AuthController::class, 'masuk'])->name('login');
Route::post('/login', [AuthController::class, 'submitMasuk'])->name('login.submit');

// Group route yang butuh autentikasi
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Route::resource('/folder', App\Http\Controllers\FolderController::class);
    Route::resource('/file', App\Http\Controllers\FileController::class);
    Route::resource('file', FileController::class)->except(['show']);
    Route::get('file/{file}/download', [FileController::class, 'download'])->name('file.download');
    Route::resource('/users', App\Http\Controllers\UsersController::class);
    Route::resource('/berbintang', App\Http\Controllers\BerbintangController::class);
    Route::patch('/file/{file}/star', [FileController::class, 'toggleStar'])->name('file.star');

    // Route custom harus di atas resource!
    Route::get('/folder/create', [App\Http\Controllers\FolderController::class, 'create'])->name('folder.create');
    Route::post('/folder', [App\Http\Controllers\FolderController::class, 'store'])->name('folder.store');
    Route::get('/folder/upload', [FolderController::class, 'upload'])->name('folder.upload');
    Route::post('/folder/upload', [FolderController::class, 'uploadStore'])->name('folder.upload.store');
    Route::get('/folder/{folder}/download', [FolderController::class, 'download'])->name('folder.download');
    Route::patch('/folder/{folder}/star', [FolderController::class, 'star'])->name('folder.star');
    Route::get('/folder/{folder}', [FolderController::class, 'show'])->name('folder.show');

    // Baru resource di bawah
    Route::resource('/folder', App\Http\Controllers\FolderController::class);
    // Route::get('/folder/create', [FolderController::class, 'create'])->name('folder.create');
    // Route::post('folder', [FolderController::class, 'store'])->name('folder.store');
    Route::get('/file/create', [FileController::class, 'create'])->name('file.create');
    Route::post('/file', [FileController::class, 'store'])->name('file.store');
});


// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');