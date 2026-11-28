<?php
// Menempatkan middleware dalam namespace App\Http\Middleware.
namespace App\Http\Middleware;
// Mengimpor middleware bawaan Laravel untuk mengenkripsi cookie.
use Illuminate\Cookie\Middleware\EncryptCookies as Middleware;
// Mendefinisikan middleware khusus yang mewarisi perilaku enkripsi cookie Laravel.
class EncryptCookies extends Middleware
{
    /**
     * The names of the cookies that should not be encrypted.
     *
     * @var array<int, string>
     */
    // Menyimpan daftar nama cookie yang dikecualikan dari proses enkripsi.
    protected $except = [
        // Saat ini tidak ada cookie yang dikecualikan dari enkripsi.
        //
    ];
}
