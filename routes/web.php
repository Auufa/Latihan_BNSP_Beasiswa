<?php

use App\Http\Controllers\BeasiswaController;
use App\Http\Controllers\PilihbeasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// BEASISWA
Route::resource('beasiswa', BeasiswaController::class);
Route::get('/beasiswa', [BeasiswaController::class, 'index'])->name('beasiswa.index');
Route::get('/beasiswa/create', [BeasiswaController::class, 'create'])->name('beasiswa.create');
Route::post('/beasiswa/store', [BeasiswaController::class, 'store'])->name('beasiswa.store');

// PILIH BEASISWA
Route::get('/pilihbeasiswa', [PilihbeasiswaController::class, 'index'])->name('pilihbeasiswa.index');
Route::get('/pilihbeasiswa/create', [PilihbeasiswaController::class, 'create'])->name('pilihbeasiswa.create');
Route::post('/pilihbeasiswa/store', [PilihbeasiswaController::class, 'store'])->name('pilihbeasiswa.store');
Route::delete('/pilihbeasiswa/{id}', [PilihbeasiswaController::class, 'destroy'])->name('pilihbeasiswa.destroy');
