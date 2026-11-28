<?php
// Mengimpor class Inspiring untuk menyediakan kutipan motivasi bawaan Laravel.
use Illuminate\Foundation\Inspiring;
// Mengimpor facade Artisan untuk mendaftarkan perintah Artisan khusus.
use Illuminate\Support\Facades\Artisan;
// Mendaftarkan perintah terminal dengan nama "inspire".
Artisan::command('inspire', function () {
    // Menampilkan kutipan inspiratif pada terminal sebagai komentar output.
    $this->comment(Inspiring::quote());
// Menambahkan deskripsi singkat perintah pada daftar perintah Artisan.
})->purpose('Display an inspiring quote');
