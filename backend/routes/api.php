<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PermintaanController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:30,1')
    ->name('api.login');

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/me', [AuthController::class, 'me'])
        ->name('api.me');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('api.logout');

    Route::get('/permintaan', [PermintaanController::class, 'index'])
        ->name('api.permintaan.index');

    Route::get('/permintaan/{id}', [PermintaanController::class, 'show'])
        ->whereNumber('id')
        ->name('api.permintaan.show');

});

if (app()->environment('local')) {
    Route::get('/test-error-500', function () {
        throw new \RuntimeException('Simulasi kesalahan internal server.');
    })->middleware('auth:sanctum');
}
