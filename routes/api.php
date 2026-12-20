<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\KampanyeController;
use App\Http\Controllers\Api\V1\DonasiController;

Route::prefix('v1')->group(function () {

    // API Kampanye: dapat diakses publik
    Route::get('/kampanye', [KampanyeController::class, 'index']);
    Route::get('/kampanye/{kampanye}', [KampanyeController::class, 'show']);

    // API khusus Admin
    Route::middleware(['auth:sanctum', 'admin'])->group(function () {
        Route::post('/kampanye', [KampanyeController::class, 'store']);
        Route::delete('/kampanye/{kampanye}', [KampanyeController::class, 'destroy']);
    });

    // API Donasi: wajib login
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/donasi', [DonasiController::class, 'index']);
        Route::post('/donasi', [DonasiController::class, 'store']);
    });

});
