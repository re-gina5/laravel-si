<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\ExternalPostController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MahasiswaFileController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Posts
Route::get('/posts', [PostController::class, 'index'])
    ->name('post');

// Dosen
Route::resource('dosen', DosenController::class);

// Registrasi dan login
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

// Halaman yang memerlukan login
Route::middleware('auth')->group(function () {
    // Upload atau ganti foto
    Route::post('/mahasiswa/{mahasiswa}/foto', [
        MahasiswaFileController::class,
        'storeFoto',
    ])->name('mahasiswa.foto.store');

    // Hapus foto
    Route::delete('/mahasiswa/{mahasiswa}/foto', [
        MahasiswaFileController::class,
        'destroyFoto',
    ])->name('mahasiswa.foto.destroy');

    // Upload dokumen PDF
    Route::post('/mahasiswa/{mahasiswa}/dokumen', [
        MahasiswaFileController::class,
        'storeDokumen',
    ])->name('mahasiswa.dokumen.store');

    // Download dokumen privat
    Route::get('/mahasiswa/{mahasiswa}/dokumen/{dokumen}/download', [
        MahasiswaFileController::class,
        'downloadDokumen',
    ])->name('mahasiswa.dokumen.download');

    // Hapus dokumen
    Route::delete('/mahasiswa/{mahasiswa}/dokumen/{dokumen}', [
        MahasiswaFileController::class,
        'destroyDokumen',
    ])->name('mahasiswa.dokumen.destroy');

    // CRUD mahasiswa
    Route::resource('mahasiswa', MahasiswaController::class);



    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Dashboard admin
    Route::get('/admin', [AdminController::class, 'index'])
        ->middleware('role:admin')
        ->name('admin.dashboard');
});

route::middleware('auth')->group(function (): void {// Daftar dan detail artikel eksternal
    Route::get('/referensi-posts', [ExternalPostController::class, 'index'])
        ->name('referensi-posts.index');
    Route::get('/referensi-posts/{id}', [ExternalPostController::class, 'show'])
        ->whereNumber('id') ->name('referensi-posts.show');
});