<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\pageController;

Route::get('/', [pageController::class, 'login'])->name('login');
Route::post('/login', [pageController::class, 'loginProcess'])->name('login.process');
Route::get('/dashboard', [pageController::class, 'dashboard'])->name('dashboard');
Route::get('/profile', [pageController::class, 'profile'])->name('profile');
Route::get('/pengelolaan', [pageController::class, 'pengelolaan'])->name('pengelolaan');
Route::get('/logout', [pageController::class, 'logout'])->name('logout');
