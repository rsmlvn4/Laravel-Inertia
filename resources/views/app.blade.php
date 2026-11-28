<!-- Menetapkan tipe dokumen HTML5. -->
<!DOCTYPE html>
<!-- Mengatur bahasa halaman sesuai locale aplikasi. -->
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <!-- Membuka bagian metadata dan resource halaman. -->
    <head>
        <!-- Mengatur encoding karakter halaman ke UTF-8. -->
        <meta charset="utf-8">
        <!-- Menyesuaikan lebar halaman dengan perangkat pengguna. -->
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Menampilkan nama aplikasi sebagai judul halaman. -->
        <title inertia>{{ config('app.name', 'Laravel') }}</title>

        <!-- Menyiapkan koneksi awal ke penyedia font. -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <!-- Memuat font Figtree dengan ketebalan yang digunakan aplikasi. -->
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Mendaftarkan rute Laravel agar tersedia di JavaScript. -->
        @routes
        <!-- Memuat aset aplikasi dan halaman Vue yang aktif. -->
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        <!-- Menyisipkan metadata yang dikelola Inertia. -->
        @inertiaHead
    <!-- Menutup bagian metadata dokumen. -->
    </head>
    <!-- Membuka isi halaman dengan gaya sans-serif dan antialias. -->
    <body class="font-sans antialiased">
        <!-- Menampilkan konten halaman yang dirender Inertia. -->
        @inertia
    <!-- Menutup isi halaman. -->
    </body>
<!-- Menutup elemen utama dokumen HTML. -->
</html>
