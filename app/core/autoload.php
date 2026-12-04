<?php
/**
 * Autoloader PSR-4 sederhana untuk namespace App\
 */

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $parts = explode('\\', $relative);
    if ($parts === []) {
        return;
    }

    // Folder names under app/ are lowercase (core, controllers, models, middleware, services)
    $parts[0] = strtolower($parts[0]);
    $file = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . implode(DIRECTORY_SEPARATOR, $parts) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});
