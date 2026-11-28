<?php

// Menentukan namespace kernel konsol aplikasi.
namespace App\Console;

// Mengimpor kelas untuk menjadwalkan perintah.
use Illuminate\Console\Scheduling\Schedule;
// Mengimpor kernel konsol bawaan Laravel sebagai kelas induk.
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

// Mengatur jadwal dan pendaftaran perintah konsol aplikasi.
class Kernel extends ConsoleKernel
{
    /**
     * Mendefinisikan jadwal perintah aplikasi.
     */
    // Menerima objek pengatur jadwal untuk mendaftarkan tugas berkala.
    protected function schedule(Schedule $schedule): void
    {
        // Contoh jadwal perintah inspire setiap jam; saat ini dinonaktifkan.
        // $schedule->command('inspire')->hourly();
    }

    /**
     * Mendaftarkan perintah aplikasi.
     */
    // Memuat perintah khusus dan rute konsol aplikasi.
    protected function commands(): void
    {
        // Memuat kelas perintah dari direktori Commands.
        $this->load(__DIR__.'/Commands');

        // Memuat definisi rute konsol dari routes/console.php.
        require base_path('routes/console.php');
    }
}
