<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/posts', [PostController::class, 'index'])->name('post');

Route::resource('mahasiswa', MahasiswaController::class);
Route::resource(
    'dosen',
    \App\Http\Controllers\DosenController::class
);