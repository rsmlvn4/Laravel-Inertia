<?php
// Menempatkan middleware dalam namespace App\Http\Middleware.
namespace App\Http\Middleware;
// Mengimpor Request untuk membaca data permintaan dan pengguna saat ini.
use Illuminate\Http\Request;
// Mengimpor middleware dasar Inertia sebagai parent class.
use Inertia\Middleware;
// Mendefinisikan middleware khusus untuk mengatur tampilan dan data Inertia.
class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    // Menentukan template Blade utama yang dimuat saat kunjungan pertama.
    protected $rootView = 'app';
    
    /**
     * Determine the current asset version.
     */
    // Menentukan versi aset untuk mendeteksi perubahan aset frontend.
    public function version(Request $request): ?string
    {
        // Menggunakan metode bawaan Inertia untuk menghasilkan atau membaca versi aset.
        return parent::version($request);
    }
    
    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    // Mendefinisikan data yang dibagikan ke seluruh halaman Inertia.
    public function share(Request $request): array
    {
        // Menggabungkan data bawaan Inertia dengan data khusus aplikasi.
        return [
            ...parent::share($request),
            // Membagikan data pengguna yang sedang login ke frontend.
            'auth' => [
                'user' => $request->user(),
            ],
            // Membagikan pesan flash dari sesi ke seluruh halaman.
            'flash' => [
                // Membaca pesan umum dari session secara lazy.
                'message' => fn () => $request->session()->get('message'),
                // Membaca pesan sukses dari session secara lazy.
                'success' => fn () => $request->session()->get('success'),
                // Membaca pesan error dari session secara lazy.
                'error' => fn () => $request->session()->get('error'),
            ],
            // Membagikan status sesi yang digunakan untuk menampilkan informasi tertentu.
            'status' => fn () => $request->session()->get('status'),
        ];
    }
}
