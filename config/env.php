<?php
/**
 * Loader ringan untuk file .env dan config/local.php
 */

if (!function_exists('ks_load_env')) {
    function ks_load_env(string $basePath): void
    {
        static $loaded = false;
        if ($loaded) {
            return;
        }
        $loaded = true;

        $envFile = $basePath . DIRECTORY_SEPARATOR . '.env';
        if (!is_file($envFile) || !is_readable($envFile)) {
            return;
        }

        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }
            $pos = strpos($trimmed, '=');
            if ($pos === false) {
                continue;
            }
            $key = trim(substr($trimmed, 0, $pos));
            $val = trim(substr($trimmed, $pos + 1));

            if (
                (str_starts_with($val, '"') && str_ends_with($val, '"')) ||
                (str_starts_with($val, "'") && str_ends_with($val, "'"))
            ) {
                $val = substr($val, 1, -1);
            }

            if ($key !== '' && getenv($key) === false) {
                $_ENV[$key] = $val;
                putenv($key . '=' . $val);
            }
        }
    }
}

if (!function_exists('ks_env')) {
    function ks_env(string $key, mixed $default = null): mixed
    {
        $val = $_ENV[$key] ?? getenv($key);
        if ($val === false || $val === null || $val === '') {
            return $default;
        }
        return match (strtolower((string) $val)) {
            'true' => true,
            'false' => false,
            'null' => null,
            default => $val,
        };
    }
}

if (!function_exists('ks_local_config')) {
    function ks_local_config(string $basePath): array
    {
        static $local = null;
        if ($local !== null) {
            return $local;
        }
        $localPath = $basePath . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'local.php';
        if (is_file($localPath)) {
            $data = require $localPath;
            $local = is_array($data) ? $data : [];
        } else {
            $local = [];
        }
        return $local;
    }
}
