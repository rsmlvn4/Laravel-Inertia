<?php
// Menempatkan controller ini dalam namespace App\Http\Controllers.
namespace App\Http\Controllers;
// Mengimpor request khusus untuk memvalidasi data pembaruan profil.
use App\Http\Requests\ProfileUpdateRequest;
// Mengimpor kontrak untuk mengecek apakah pengguna harus memverifikasi email.
use Illuminate\Contracts\Auth\MustVerifyEmail;
// Mengimpor tipe respons redirect agar method update dan destroy mengembalikan redirect.
use Illuminate\Http\RedirectResponse;
// Mengimpor Request untuk menerima data permintaan pengguna.
use Illuminate\Http\Request;
// Mengimpor facade Auth untuk mengeluarkan pengguna saat akun dihapus.
use Illuminate\Support\Facades\Auth;
// Mengimpor facade Redirect untuk mengarahkan pengguna ke halaman tertentu.
use Illuminate\Support\Facades\Redirect;
// Mengimpor Inertia untuk merender komponen halaman frontend.
use Inertia\Inertia;
// Mengimpor tipe respons Inertia untuk method edit.
use Inertia\Response;
// Mendefinisikan controller yang mengelola pengeditan dan penghapusan profil.
class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    // Menangani permintaan untuk menampilkan form pengeditan profil.
    public function edit(Request $request): Response
    {
        // Merender halaman Profile/Edit beserta status verifikasi dan pesan sesi.
        return Inertia::render('Profile/Edit', [
            // Menentukan apakah pengguna yang masuk perlu memverifikasi email.
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            // Mengambil pesan status dari session yang mungkin tersedia.
            'status' => session('status'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    // Menangani pembaruan data profil dengan validasi dari ProfileUpdateRequest.
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // Mengisi data pengguna dengan data profil yang telah lolos validasi.
        $request->user()->fill($request->validated());
        // Mengecek apakah alamat email pengguna mengalami perubahan.
        if ($request->user()->isDirty('email')) {
            // Menghapus status verifikasi email karena email sudah diganti.
            $request->user()->email_verified_at = null;
        }
        // Menyimpan perubahan data profil ke database.
        $request->user()->save();
        // Mengarahkan pengguna kembali ke halaman pengeditan profil.
        return Redirect::route('profile.edit');
    }

    /**
     * Delete the user's account.
     */
    // Menangani penghapusan akun pengguna beserta sesi login.
    public function destroy(Request $request): RedirectResponse
    {
        // Memastikan pengguna memasukkan password dan password tersebut benar.
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);
        // Mengambil model pengguna yang sedang login.
        $user = $request->user();
        // Mengeluarkan pengguna dari sistem autentikasi.
        Auth::logout();
        // Menghapus data akun pengguna dari database.
        $user->delete();
        // Membatalkan seluruh data sesi setelah akun dihapus.
        $request->session()->invalidate();
        // Membuat token CSRF baru untuk keamanan sesi berikutnya.
        $request->session()->regenerateToken();
        // Mengarahkan pengguna kembali ke halaman utama.
        return Redirect::to('/');
    }
}
