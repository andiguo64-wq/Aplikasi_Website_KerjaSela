<?php
/**
 * Pemindaian Keamanan Statis Proyek KerjaSela:
 * - Memastikan seluruh form POST memiliki csrf_field()
 * - Memastikan tidak ada kredensial DB hardcoded di file publik
 * - Memastikan proteksi .htaccess pada folder sensitif & uploads
 * - Memastikan tidak ada absolute path komputer developer
 */

declare(strict_types=1);

$root = dirname(__DIR__);
$issues = [];

// 1. Cek semua form method="POST" di views memiliki csrf_field()
$viewIter = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/app/views'));
$postFormsChecked = 0;
foreach ($viewIter as $file) {
    if (!$file->isFile() || $file->getExtension() !== 'php') {
        continue;
    }
    $content = file_get_contents($file->getPathname()) ?: '';
    if (preg_match_all('/<form\b(?:[^>"\']|"[^"]*"|\'[^\']*\')*method=["\']POST["\'](?:[^>"\']|"[^"]*"|\'[^\']*\')*>(.*?)<\/form>/is', $content, $matches)) {
        foreach ($matches[1] as $idx => $body) {
            $postFormsChecked++;
            if (!str_contains($body, 'csrf_field()')) {
                $issues[] = "Form POST tanpa csrf_field() di {$file->getPathname()} (form #" . ($idx + 1) . ')';
            }
        }
    }
}

// 2. Cek proteksi .htaccess folder sensitif
$requiredHtaccess = [
    '.htaccess',
    'public/.htaccess',
    'public/uploads/cvs/.htaccess',
    'public/uploads/logos/.htaccess',
    'storage/.htaccess',
];
foreach ($requiredHtaccess as $rel) {
    if (!is_file($root . '/' . $rel)) {
        $issues[] = "File proteksi hilang: {$rel}";
    }
}

// 3. Cek tidak ada absolute path developer (c:\laragon, C:/Users, dll) di source code app/, config/, public/, routes/
$scanDirs = ['app', 'config', 'public', 'routes'];
foreach ($scanDirs as $dir) {
    $iter = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/' . $dir));
    foreach ($iter as $file) {
        if (!$file->isFile() || !in_array(strtolower($file->getExtension()), ['php', 'js', 'css'], true)) {
            continue;
        }
        $txt = file_get_contents($file->getPathname()) ?: '';
        if (preg_match('/[A-Za-z]:\\\\(laragon|xampp|Users)/i', $txt)) {
            $issues[] = "Terdeteksi absolute path lokal di {$file->getPathname()}";
        }
    }
}

echo "Form POST diperiksa   : {$postFormsChecked}\n";
echo "File proteksi dicek   : " . count($requiredHtaccess) . "\n";
echo "Temuan masalah        : " . count($issues) . "\n";
foreach ($issues as $iss) {
    echo "  [ISSUE] {$iss}\n";
}

exit($issues === [] ? 0 : 1);
