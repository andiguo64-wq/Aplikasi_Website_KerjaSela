<?php
require_once __DIR__ . '/env.php';

$basePath = dirname(__DIR__);
ks_load_env($basePath);
$local = ks_local_config($basePath);
$b = $local['branding'] ?? [];

return [
    'app_name' => $b['app_name'] ?? ks_env('APP_NAME', 'KerjaSela'),
    'tagline' => $b['tagline'] ?? ks_env('APP_TAGLINE', 'Temukan Kerja, Sesuai Jadwalmu'),
    'logo_path' => $b['logo_path'] ?? '',
    'colors' => [
        'navy' => $b['colors']['navy'] ?? '#14213D',
        'primary' => $b['colors']['primary'] ?? '#2563EB',
        'light_blue' => $b['colors']['light_blue'] ?? '#EFF6FF',
        'background' => $b['colors']['background'] ?? '#F8FAFC',
        'surface' => $b['colors']['surface'] ?? '#FFFFFF',
        'text_main' => $b['colors']['text_main'] ?? '#172033',
        'text_secondary' => $b['colors']['text_secondary'] ?? '#64748B',
    ],
    'contact' => [
        'email' => $b['contact']['email'] ?? 'halo@kerjasela.id',
        'phone' => $b['contact']['phone'] ?? '+62 21 5550 1234',
        'address' => $b['contact']['address'] ?? 'Jakarta & Bandung, Indonesia',
    ],
    'site' => [
        'meta_description' => $b['site']['meta_description'] ?? 'Platform pencarian pekerjaan part-time, magang, dan freelance yang disesuaikan dengan jadwal kuliah mahasiswa.',
        'jobs_per_page' => (int) ($b['site']['jobs_per_page'] ?? 9),
        'max_cv_size_bytes' => (int) ($b['site']['max_cv_size_bytes'] ?? ks_env('MAX_CV_SIZE', 2097152)),
        'max_logo_size_bytes' => (int) ($b['site']['max_logo_size_bytes'] ?? ks_env('MAX_LOGO_SIZE', 2097152)),
    ],
];
