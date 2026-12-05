<?php

use App\Http\Controllers\Api\JadwalKuliahController;
use App\Http\Controllers\Api\SiteInformationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/jadwal-kuliah', JadwalKuliahController::class);
Route::get('/information', [SiteInformationController::class, 'show']);
Route::put('/information', [SiteInformationController::class, 'update'])->middleware('auth:sanctum');

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
