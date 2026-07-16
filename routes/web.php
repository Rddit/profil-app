<?php

use Illuminate\Support\Facades\Route;
// tambahan use ProfilController
use App\Http\Controllers\ProfilController;
// tambah use TentangController
use App\Http\Controllers\TentangController;
// tambah use MahasiswaController
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('welcome');
});

//tambahan route ProfilController:
Route::get('/profil', [ProfilController::class, 'index'])
    ->name('profil');

Route::get('/mahasiswa/{id}', [ProfilController::class, 'show'])
    ->name('mahasiswa.show');

//tambahan route ProfilController:
Route::get('/tentang', [TentangController::class, 'index'])
    ->name('tentang');

//daftarin route resource
Route::resource('mahasiswas', MahasiswaController::class);