<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProdiController;

Route::get('/', function () {
    return redirect()->route('mahasiswas.index');
});

Route::resource('prodis', ProdiController::class);
Route::resource('mahasiswas', MahasiswaController::class);
