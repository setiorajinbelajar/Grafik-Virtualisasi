<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GrafikMahasiswaController;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/praktikum-eda', 
[GrafikMahasiswaController::class,'index']);