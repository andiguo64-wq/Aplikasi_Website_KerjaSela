<?php
/**
 * Contoh File Konfigurasi Lokal KerjaSela
 * ------------------------------------------------------------
 * Salin file ini menjadi "config/local.php" untuk menimpa
 * pengaturan bawaan (database, branding, kontak, dan mail).
 * File "config/local.php" diabaikan oleh Git demi keamanan.
 */

return [
    'app' => [
        'name' => 'KerjaSela',
        'tagline' => 'Temukan Kerja, Sesuai Jadwalmu',
        'env' => 'local', // 'local' atau 'production'
        'debug' => true,  // Wajib false di production
        'url' => '',      // Kosongkan untuk deteksi URL otomatis
        'timezone' => 'Asia/Jakarta',
    ],
    'database' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'name' => 'kerjasela_db',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'branding' => [
        'app_name' => 'KerjaSela',
        'tagline' => 'Temukan Kerja, Sesuai Jadwalmu',
        'logo_path' => '', // Kosongkan untuk logo SVG bawaan, atau isi path relatif di public/assets/images/
        'colors' => [
            'navy' => '#14213D',
            'primary' => '#2563EB',
            'light_blue' => '#EFF6FF',
            'background' => '#F8FAFC',
            'surface' => '#FFFFFF',
            'text_main' => '#172033',
            'text_secondary' => '#64748B',
        ],
        'contact' => [
            'email' => 'halo@kerjasela.id',
            'phone' => '+62 21 5550 1234',
            'address' => 'Jakarta & Bandung, Indonesia',
        ],
        'site' => [
            'meta_description' => 'Platform pencarian kerja part-time, magang, dan freelance yang disesuaikan dengan jadwal kuliah mahasiswa.',
            'jobs_per_page' => 9,
            'max_cv_size_bytes' => 2097152,   // 2 MB
            'max_logo_size_bytes' => 2097152, // 2 MB
        ],
    ],
    'mail' => [
        'enabled' => false,
        'from_address' => 'noreply@kerjasela.local',
        'from_name' => 'KerjaSela',
    ],
];
