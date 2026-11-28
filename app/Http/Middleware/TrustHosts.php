<?php

// Menentukan namespace middleware host tepercaya.
namespace App\Http\Middleware;

// Menggunakan middleware TrustHosts bawaan Laravel sebagai induk.
use Illuminate\Http\Middleware\TrustHosts as Middleware;

// Menyesuaikan aturan host tepercaya aplikasi.
class TrustHosts extends Middleware
{
    /**
     * Mengembalikan pola host yang dipercaya aplikasi.
     *
     * @return array<int, string|null>
     */
    // Menyediakan daftar pola host tepercaya.
    public function hosts(): array
    {
        // Mengembalikan pola untuk seluruh subdomain URL aplikasi.
        return [
            $this->allSubdomainsOfApplicationUrl(),
        ];
    }
}
