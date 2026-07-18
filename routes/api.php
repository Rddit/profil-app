<?php
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\MahasiswaApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Auth Routes (Public)
Route::post('/login', [AuthApiController::class, 'login']);

// Mahasiswa Read (public, tanpa token)
Route::get('/mahasiswas', [MahasiswaApiController::class, 'index']);
Route::get('/mahasiswas/{id}', [MahasiswaApiController::class, 'show']);

// Route terproteksi (butuh bearer token Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthApiController::class, 'logout']);

    // Mahasiswa write operations
    Route::post('/mahasiswas', [MahasiswaApiController::class, 'store']);
    Route::put('/mahasiswas/{id}', [MahasiswaApiController::class, 'update']);
    Route::delete('/mahasiswas/{id}', [MahasiswaApiController::class, 'destroy']);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
