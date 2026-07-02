<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\RedirectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/shorten', [HomeController::class, 'store'])->name('shorten');

Route::get('/{code}', RedirectController::class)
    ->where('code', '[a-zA-Z0-9]+')
    ->name('redirect');
