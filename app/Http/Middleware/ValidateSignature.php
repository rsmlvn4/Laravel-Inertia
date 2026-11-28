<?php

// Menentukan namespace middleware validasi tanda tangan.
namespace App\Http\Middleware;

// Menggunakan middleware validasi tanda tangan bawaan Laravel sebagai induk.
use Illuminate\Routing\Middleware\ValidateSignature as Middleware;

// Menyesuaikan pengecualian validasi URL bertanda tangan.
class ValidateSignature extends Middleware
{
    /**
     * Nama parameter query yang dikecualikan dari validasi.
     *
     * @var array<int, string>
     */
    // Menyimpan parameter query yang boleh diabaikan saat memvalidasi tanda tangan.
    protected $except = [
        // Contoh parameter klik Facebook yang dapat dikecualikan.
        // 'fbclid',
        // Contoh parameter pelacakan nama kampanye.
        // 'utm_campaign',
        // Contoh parameter pelacakan isi kampanye.
        // 'utm_content',
        // Contoh parameter pelacakan media kampanye.
        // 'utm_medium',
        // Contoh parameter pelacakan sumber kampanye.
        // 'utm_source',
        // Contoh parameter pelacakan istilah kampanye.
        // 'utm_term',
    ];
}
