<?php
// Menempatkan middleware dalam namespace App\Http\Middleware.
namespace App\Http\Middleware;
// Mengimpor konstanta HOME yang menentukan halaman tujuan setelah autentikasi.
use App\Providers\RouteServiceProvider;
// Mengimpor Closure untuk meneruskan permintaan ke middleware berikutnya.
use Closure;
// Mengimpor Request untuk menerima dan memproses permintaan HTTP.
use Illuminate\Http\Request;
// Mengimpor facade Auth untuk mengecek status autentikasi setiap guard.
use Illuminate\Support\Facades\Auth;
// Mengimpor tipe respons Symfony sebagai tipe pengembalian method handle.
use Symfony\Component\HttpFoundation\Response;
// Mendefinisikan middleware yang mencegah pengguna login mengakses halaman guest.
class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // Memeriksa autentikasi lalu meneruskan atau mengarahkan permintaan.
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        // Menggunakan guard default jika tidak ada guard tertentu yang diberikan.
        $guards = empty($guards) ? [null] : $guards;
        // Memeriksa setiap guard autentikasi yang diminta.
        foreach ($guards as $guard) {
            // Mengecek apakah pengguna sudah login pada guard tersebut.
            if (Auth::guard($guard)->check()) {
                // Mengarahkan pengguna yang sudah login ke halaman HOME aplikasi.
                return redirect(RouteServiceProvider::HOME);
            }
        }
        // Meneruskan permintaan ke proses berikutnya jika pengguna belum login.
        return $next($request);
    }
}
