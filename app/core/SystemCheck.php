<?php
namespace App\Core;

class SystemCheck
{
    public static function requiredExtensions(): array
    {
        return [
            'pdo' => 'PDO Core',
            'pdo_mysql' => 'PDO MySQL Driver',
            'mbstring' => 'Multibyte String',
            'fileinfo' => 'Fileinfo (Validasi MIME Upload)',
            'openssl' => 'OpenSSL (Keamanan Token)',
            'json' => 'JSON',
        ];
    }

    public static function inspect(): array
    {
        $phpOk = version_compare(PHP_VERSION, '8.1.0', '>=');
        $extensions = [];
        $allExtOk = true;
        foreach (self::requiredExtensions() as $ext => $label) {
            $loaded = extension_loaded($ext);
            if (!$loaded) {
                $allExtOk = false;
            }
            $extensions[$ext] = [
                'label' => $label,
                'loaded' => $loaded,
            ];
        }

        $writableDirs = [
            'storage/logs' => self::isDirWritable(ks_base_path('storage/logs')),
            'public/uploads/cvs' => self::isDirWritable(ks_base_path('public/uploads/cvs')),
            'public/uploads/logos' => self::isDirWritable(ks_base_path('public/uploads/logos')),
        ];

        return [
            'php_version' => PHP_VERSION,
            'php_ok' => $phpOk,
            'extensions' => $extensions,
            'extensions_ok' => $allExtOk,
            'writable_dirs' => $writableDirs,
            'all_ok' => $phpOk && $allExtOk && !in_array(false, $writableDirs, true),
        ];
    }

    private static function isDirWritable(string $dir): bool
    {
        if (!is_dir($dir)) {
            return false;
        }
        if (is_writable($dir)) {
            return true;
        }
        $probe = $dir . DIRECTORY_SEPARATOR . '.ks_write_probe_' . bin2hex(random_bytes(4));
        $written = @file_put_contents($probe, '1');
        if ($written !== false) {
            @unlink($probe);
            return true;
        }
        return false;
    }
}
