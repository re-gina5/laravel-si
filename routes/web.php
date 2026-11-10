<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Posts
Route::get('/posts', [PostController::class, 'index'])
    ->name('post');

// Dosen
Route::resource('dosen', DosenController::class);

// Registrasi dan login: hanya untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

// Halaman yang hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {

    // Mahasiswa: izin tambah, edit, dan hapus diperiksa oleh Policy
    Route::resource('mahasiswa', MahasiswaController::class);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Admin
    Route::get('/admin', [AdminController::class, 'index'])
        ->middleware('role:admin')
        ->name('admin.dashboard');
});