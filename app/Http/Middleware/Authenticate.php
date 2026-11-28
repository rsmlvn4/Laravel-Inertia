<?php

// Menentukan namespace middleware autentikasi ini.
namespace App\Http\Middleware;

// Menggunakan middleware autentikasi bawaan Laravel sebagai induk.
use Illuminate\Auth\Middleware\Authenticate as Middleware;
// Menggunakan objek request untuk memeriksa jenis permintaan.
use Illuminate\Http\Request;

// Menyesuaikan perilaku middleware autentikasi Laravel.
class Authenticate extends Middleware
{
    /**
     * Menentukan tujuan pengalihan untuk pengguna yang belum terautentikasi.
     */
    // Mengembalikan tujuan pengalihan sesuai jenis permintaan.
    protected function redirectTo(Request $request): ?string
    {
        // Permintaan JSON tidak dialihkan; permintaan lain menuju halaman login.
        return $request->expectsJson() ? null : route('login');
    }
}
