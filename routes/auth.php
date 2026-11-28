<?php
// Mengimpor controller untuk menampilkan login dan menghancurkan sesi autentikasi.
use App\Http\Controllers\Auth\AuthenticatedSessionController;
// Mengimpor controller untuk mengonfirmasi password pengguna.
use App\Http\Controllers\Auth\ConfirmablePasswordController;
// Mengimpor controller untuk mengirim ulang notifikasi verifikasi email.
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
// Mengimpor controller untuk menampilkan halaman pemberitahuan verifikasi email.
use App\Http\Controllers\Auth\EmailVerificationPromptController;
// Mengimpor controller untuk membuat dan menyimpan password baru.
use App\Http\Controllers\Auth\NewPasswordController;
// Mengimpor controller untuk memperbarui password pengguna.
use App\Http\Controllers\Auth\PasswordController;
// Mengimpor controller untuk meminta dan mengirim tautan reset password.
use App\Http\Controllers\Auth\PasswordResetLinkController;
// Mengimpor controller untuk menampilkan dan menyimpan registrasi pengguna.
use App\Http\Controllers\Auth\RegisteredUserController;
// Mengimpor controller untuk memverifikasi alamat email pengguna.
use App\Http\Controllers\Auth\VerifyEmailController;
// Mengimpor facade Route untuk mendaftarkan semua route aplikasi.
use Illuminate\Support\Facades\Route;
// Mengelompokkan route yang hanya boleh diakses pengguna belum login.
Route::middleware('guest')->group(function () {
    // Menampilkan halaman registrasi pengguna.
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');
    // Menerima dan menyimpan data registrasi pengguna baru.
    Route::post('register', [RegisteredUserController::class, 'store']);
    // Menampilkan halaman login pengguna.
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');
    // Memvalidasi kredensial dan membuat sesi login.
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    // Menampilkan halaman permintaan tautan reset password.
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');
    // Mengirim tautan reset password ke alamat email pengguna.
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');
    // Menampilkan form password baru menggunakan token reset.
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');
    // Memvalidasi token dan menyimpan password baru.
    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});
// Mengelompokkan route yang hanya boleh diakses pengguna yang sudah login.
Route::middleware('auth')->group(function () {
    // Menampilkan pemberitahuan bahwa pengguna perlu memverifikasi email.
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');
    // Memproses tautan verifikasi email yang ditandatangani dan dibatasi frekuensinya.
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    // Mengirim ulang notifikasi verifikasi dengan batas maksimal enam permintaan per menit.
    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
    // Menampilkan form konfirmasi password untuk area sensitif.
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');
    // Memvalidasi password sebelum melanjutkan tindakan sensitif.
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);
    // Memperbarui password pengguna melalui permintaan PUT.
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
    // Mengakhiri sesi login pengguna.
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
