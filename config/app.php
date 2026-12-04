<?php
require_once __DIR__ . '/env.php';

$basePath = dirname(__DIR__);
ks_load_env($basePath);
$local = ks_local_config($basePath);
$localApp = $local['app'] ?? [];
$localMail = $local['mail'] ?? [];

return [
    'name' => $localApp['name'] ?? ks_env('APP_NAME', 'KerjaSela'),
    'tagline' => $localApp['tagline'] ?? ks_env('APP_TAGLINE', 'Temukan Kerja, Sesuai Jadwalmu'),
    'env' => $localApp['env'] ?? ks_env('APP_ENV', 'local'),
    'debug' => (bool) ($localApp['debug'] ?? ks_env('APP_DEBUG', false)),
    'url' => rtrim((string) ($localApp['url'] ?? ks_env('APP_URL', '')), '/'),
    'timezone' => $localApp['timezone'] ?? 'Asia/Jakarta',
    'mail' => [
        'enabled' => (bool) ($localMail['enabled'] ?? ks_env('MAIL_ENABLED', false)),
        'from_address' => $localMail['from_address'] ?? ks_env('MAIL_FROM_ADDRESS', 'noreply@kerjasela.local'),
        'from_name' => $localMail['from_name'] ?? ks_env('MAIL_FROM_NAME', 'KerjaSela'),
    ],
];
