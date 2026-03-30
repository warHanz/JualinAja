<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('landingPage');
Route::get('/iklan', [App\Http\Controllers\IklanController::class, 'index'])->name('iklan');
