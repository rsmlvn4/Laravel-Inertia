<?php

// Mengimpor controller untuk mengelola post.
use App\Http\Controllers\PostController;
// Mengimpor controller untuk mengelola profil pengguna.
use App\Http\Controllers\ProfileController;
// Mengimpor facade Laravel untuk mendefinisikan rute.
use Illuminate\Support\Facades\Route;
// Mengimpor Inertia untuk merender halaman frontend.
use Inertia\Inertia;

// Menampilkan halaman Welcome pada URL utama dan memberi nama rute home.
Route::get('/', fn () => Inertia::render('Welcome'))->name('home');

// Membatasi rute di dalam grup ini hanya untuk pengguna yang sudah login.
Route::middleware('auth')->group(function () {
    // Mendaftarkan operasi CRUD post menggunakan PostController.
    Route::resource('/posts', PostController::class);

    // Menampilkan dashboard melalui Inertia.
    Route::get('/dashboard', fn () => Inertia::render('Dashboard'))
        // Memastikan pengguna sudah memverifikasi email.
        ->middleware('verified')
        // Memberi nama dashboard pada rute ini.
        ->name('dashboard');

    // Membuka halaman edit profil pengguna.
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Memperbarui data profil pengguna.
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Menghapus akun pengguna.
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// Menutup grup rute yang memerlukan autentikasi.
});

// Memuat definisi rute autentikasi dari file terpisah.
require __DIR__.'/auth.php';
