<?php

// Menentukan namespace middleware proxy tepercaya.
namespace App\Http\Middleware;

// Menggunakan middleware TrustProxies bawaan Laravel sebagai induk.
use Illuminate\Http\Middleware\TrustProxies as Middleware;
// Menyediakan konstanta header proxy yang digunakan di bawah.
use Illuminate\Http\Request;

// Menyesuaikan pengaturan proxy tepercaya aplikasi.
class TrustProxies extends Middleware
{
    /**
     * Proxy yang dipercaya aplikasi.
     *
     * @var array<int, string>|string|null
     */
    // Menentukan proxy yang boleh meneruskan informasi permintaan.
    protected $proxies;

    /**
     * Header yang digunakan untuk membaca informasi proxy.
     *
     * @var int
     */
    // Menggabungkan header yang memuat alamat dan protokol asli.
    protected $headers =
        // Membaca alamat IP asli peminta.
        Request::HEADER_X_FORWARDED_FOR |
        // Membaca host asli yang diminta.
        Request::HEADER_X_FORWARDED_HOST |
        // Membaca port asli yang diminta.
        Request::HEADER_X_FORWARDED_PORT |
        // Membaca protokol asli, seperti HTTP atau HTTPS.
        Request::HEADER_X_FORWARDED_PROTO |
        // Mendukung header proxy dari AWS Elastic Load Balancer.
        Request::HEADER_X_FORWARDED_AWS_ELB;
}
