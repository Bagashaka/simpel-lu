<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PermintaanController;
use App\Http\Controllers\PermintaanWorkflowController;
use App\Http\Controllers\PerangkatDaerahController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Route untuk pengguna yang belum login.
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

// Route untuk pengguna yang sudah login.
Route::middleware('auth')->group(function () {

    // Dashboard.
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:admin,developer,operator')
        ->name('dashboard');

    // Workflow perubahan status.
    Route::patch(
        '/permintaan/{permintaan}/status',
        [PermintaanWorkflowController::class, 'updateStatus']
    )
        ->middleware('role:admin,developer')
        ->name('permintaan.update-status');

    // Catatan progres developer.
    Route::post(
        '/permintaan/{permintaan}/catatan',
        [PermintaanWorkflowController::class, 'storeCatatan']
    )
        ->middleware('role:developer')
        ->name('permintaan.store-catatan');

    // CRUD permintaan.
    Route::resource('permintaan', PermintaanController::class)
        ->parameters(['permintaan' => 'permintaan'])
        ->middleware('role:admin,developer,operator');


    // Master data khusus admin Diskominfo.
    Route::middleware('role:admin')->group(function () {

        Route::resource(
            'perangkat-daerah',
            PerangkatDaerahController::class
        )
            ->parameters([
                'perangkat-daerah' => 'perangkatDaerah',
            ])
            ->except(['show']);

        Route::resource(
            'users',
            UserController::class
        )->except(['show']);

    });

    // Logout.
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Route pengujian hak akses admin.
    Route::get('/admin', function () {
        return 'Akses Admin berhasil.';
    })
        ->middleware('role:admin')
        ->name('admin.index');

    // Route pengujian hak akses developer.
    Route::get('/developer', function () {
        return 'Akses Developer berhasil.';
    })
        ->middleware('role:developer')
        ->name('developer.index');

    // Route pengujian hak akses operator.
    Route::get('/operator', function () {
        return 'Akses Operator berhasil.';
    })
        ->middleware('role:operator')
        ->name('operator.index');
});
