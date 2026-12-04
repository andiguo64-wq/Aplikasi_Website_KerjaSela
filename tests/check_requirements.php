<?php
/**
 * Pemeriksaan kebutuhan lingkungan PHP KerjaSela (Laragon / XAMPP / Hosting)
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/core/autoload.php';
require_once dirname(__DIR__) . '/app/core/helpers.php';

use App\Core\SystemCheck;

$report = SystemCheck::inspect();

echo "=== Pemeriksaan Kebutuhan Sistem KerjaSela ===\n";
echo "PHP Version : {$report['php_version']} " . ($report['php_ok'] ? "[OK]" : "[FAIL: butuh >= 8.1]") . "\n\n";

echo "Ekstensi PHP:\n";
foreach ($report['extensions'] as $ext => $info) {
    echo sprintf("  - %-12s (%s): %s\n", $ext, $info['label'], $info['loaded'] ? 'OK' : 'MISSING');
}

echo "\nIzin Tulis Direktori:\n";
foreach ($report['writable_dirs'] as $dir => $ok) {
    echo sprintf("  - %-24s : %s\n", $dir, $ok ? 'WRITABLE' : 'NOT WRITABLE');
}

echo "\nStatus Keseluruhan: " . ($report['all_ok'] ? "SIAP DIGUNAKAN" : "ADA KEKURANGAN") . "\n";
exit($report['all_ok'] ? 0 : 1);
