<?php

// Menentukan namespace middleware perlindungan CSRF.
namespace App\Http\Middleware;

// Menggunakan pemeriksaan CSRF bawaan Laravel sebagai middleware induk.
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

// Menyesuaikan aturan pengecualian pemeriksaan CSRF.
class VerifyCsrfToken extends Middleware
{
    /**
     * URI yang dikecualikan dari pemeriksaan CSRF.
     *
     * @var array<int, string>
     */
    // Menyimpan daftar URI yang tidak perlu diperiksa token CSRF-nya.
    protected $except = [
        // Belum ada URI yang dikecualikan.
    ];
}
