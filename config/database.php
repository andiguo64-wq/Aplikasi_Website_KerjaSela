<?php
require_once __DIR__ . '/env.php';

$basePath = dirname(__DIR__);
ks_load_env($basePath);
$local = ks_local_config($basePath);
$localDb = $local['database'] ?? [];

return [
    'host' => (string) ($localDb['host'] ?? ks_env('DB_HOST', '127.0.0.1')),
    'port' => (string) ($localDb['port'] ?? ks_env('DB_PORT', '3306')),
    'name' => (string) ($localDb['name'] ?? ks_env('DB_NAME', 'kerjasela_db')),
    'user' => (string) ($localDb['user'] ?? ks_env('DB_USER', 'root')),
    'pass' => (string) ($localDb['pass'] ?? ks_env('DB_PASS', '')),
    'charset' => (string) ($localDb['charset'] ?? ks_env('DB_CHARSET', 'utf8mb4')),
];
