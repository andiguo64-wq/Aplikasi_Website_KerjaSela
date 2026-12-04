<?php
/**
 * Menjalankan pemeriksaan sintaks PHP (php -l) ke seluruh file PHP proyek
 */

declare(strict_types=1);

$root = dirname(__DIR__);
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
$files = [];
foreach ($iterator as $file) {
    if ($file->isFile() && strtolower($file->getExtension()) === 'php') {
        $files[] = $file->getPathname();
    }
}

sort($files);
$failed = 0;
foreach ($files as $path) {
    $cmd = 'php -l ' . escapeshellarg($path) . ' 2>&1';
    $output = [];
    $code = 0;
    exec($cmd, $output, $code);
    if ($code !== 0) {
        $failed++;
        echo "[FAIL] {$path}\n  " . implode("\n  ", $output) . "\n";
    }
}

echo "Total file PHP diperiksa: " . count($files) . "\n";
echo "Error sintaks ditemukan : {$failed}\n";
exit($failed === 0 ? 0 : 1);
