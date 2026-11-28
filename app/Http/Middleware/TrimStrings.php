<?php
// Menempatkan middleware dalam namespace App\Http\Middleware.
namespace App\Http\Middleware;
// Mengimpor middleware bawaan Laravel untuk memotong spasi pada nilai string.
use Illuminate\Foundation\Http\Middleware\TrimStrings as Middleware;
// Mendefinisikan middleware khusus yang mewarisi perilaku TrimStrings Laravel.
class TrimStrings extends Middleware
{
    /**
     * The names of the attributes that should not be trimmed.
     *
     * @var array<int, string>
     */
    // Menyimpan nama field yang tidak boleh dipotong spasinya.
    protected $except = [
        // Tidak memotong password lama agar karakter awal atau akhir tetap terjaga.
        'current_password',
        // Tidak memotong password agar nilai asli tetap sama.
        'password',
        // Tidak memotong konfirmasi password agar pencocokan password tetap akurat.
        'password_confirmation',
    ];
}
