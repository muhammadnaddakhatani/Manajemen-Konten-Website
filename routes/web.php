<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Statistik;

Route::get('/', function () {
    return view('home');
});

Route::get('/', [Statistik::class, 'index']);

Route::get('home', function () {
    return view('home');
})->name('home'); 

Route::get('instalasi', function () {
    return view('instalasi-kontruksi');
})->name('instalasi'); 

Route::get('perawatan-perbaikan', function () {
    return view('perawatan-perbaikan');
})->name('perawatan-perbaikan'); 

Route::get('pengujian', function () {
    return view('pengujian');
})->name('pengujian'); 
