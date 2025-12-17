<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- PUBLIC ROUTES (Bisa diakses tanpa login) ---
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


// --- PROTECTED ROUTES (Harus Login / Pakai Token) ---
Route::middleware('auth:sanctum')->group(function () {

    // 1. Routes SISWA
    Route::post('/siswa/create', [SiswaController::class, 'store']);
    Route::get('/siswa/read', [SiswaController::class, 'index']);
    Route::put('/siswa/update', [SiswaController::class, 'update']);
    Route::delete('/siswa/delete', [SiswaController::class, 'destroy']);

    // 2. Routes GURU
    Route::post('/guru/create', [GuruController::class, 'store']);
    Route::get('/guru/read', [GuruController::class, 'index']);
    Route::put('/guru/update', [GuruController::class, 'update']);
    Route::delete('/guru/delete', [GuruController::class, 'destroy']);

    // 3. Routes KELAS
    Route::post('/kelas/create', [KelasController::class, 'store']);
    Route::get('/kelas/read', [KelasController::class, 'index']);
    Route::put('/kelas/update', [KelasController::class, 'update']);
    Route::delete('/kelas/delete', [KelasController::class, 'destroy']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);
});