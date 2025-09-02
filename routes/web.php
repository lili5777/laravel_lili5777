<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\RumahSakitController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('proseslogin');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::resource('rumah-sakit', RumahSakitController::class);
    Route::resource('pasien', PasienController::class);

    Route::delete('/rumah-sakit/delete/{id}', [RumahSakitController::class, 'destroyAjax'])->name('rumah-sakit.destroyAjax');
    Route::delete('/pasien/delete/{id}', [PasienController::class, 'destroyAjax'])->name('pasien.delete');
    Route::get('/pasien/filter/{rumahSakitId}', [PasienController::class, 'filterByRumahSakit']);
});
