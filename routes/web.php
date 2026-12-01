<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActController;

Route::get('/contact', [ActController::class, 'contact'])
    ->name('contact');

Route::get('/about', [ActController::class, 'about'])
    ->name('about');

Route::get('/login', [ActController::class, 'login'])
    ->name('login');

Route::get('/', [ActController::class, 'home'])
    ->name('home');