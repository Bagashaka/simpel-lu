<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Dashboard utama
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:admin,developer,operator')
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Pengujian hak akses admin
    Route::get('/admin', function () {
        return 'Akses Admin berhasil.';
    })->middleware('role:admin')
        ->name('admin.index');

    // Pengujian hak akses developer
    Route::get('/developer', function () {
        return 'Akses Developer berhasil.';
    })->middleware('role:developer')
        ->name('developer.index');

    // Pengujian hak akses operator
    Route::get('/operator', function () {
        return 'Akses Operator berhasil.';
    })->middleware('role:operator')
        ->name('operator.index');

});
