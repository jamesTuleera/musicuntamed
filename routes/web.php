<?php

use App\Http\Controllers\Pages\LifestyleController;
use App\Http\Controllers\Pages\MusicController;
use App\Http\Controllers\Pages\ServiceController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('auth.login');
// });

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/music', [MusicController::class, 'index'])->name('music');
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/lifestyle', [LifestyleController::class, 'index'])->name('lifestyle');


Route::view('/', 'index');



