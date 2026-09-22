<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\HomeController;


Route::get('/posts', [PostController::class, 'index']);

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/posts', [PostController::class, 'index']);

Route::get('/home', [HomeController::class, 'index'])->name('home');