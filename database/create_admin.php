<?php
/**
 * Skrip CLI untuk membuat akun Administrator KerjaSela secara aman.
 * Jalankan dari terminal:
 *   php database/create_admin.php
 * atau dengan argumen:
 *   php database/create_admin.php "Nama Admin" "admin@domain.id" "KataSandiKuat#123"
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Skrip ini hanya dapat dijalankan melalui CLI.');
}

require_once dirname(__DIR__) . '/app/core/autoload.php';
require_once dirname(__DIR__) . '/app/core/helpers.php';

use App\Core\Database;

echo "=== Pembuatan Akun Administrator KerjaSela ===\n";

$name = $argv[1] ?? '';
$email = $argv[2] ?? '';
$password = $argv[3] ?? '';

if ($name === '') {
    echo "Nama Lengkap Admin: ";
    $name = trim((string) fgets(STDIN));
}
if ($email === '') {
    echo "Email Admin: ";
    $email = trim((string) fgets(STDIN));
}
if ($password === '') {
    echo "Kata Sandi (minimal 12 karakter, kombinasi huruf besar/kecil/angka/simbol): ";
    $password = trim((string) fgets(STDIN));
}

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Error: Nama atau email tidak valid.\n");
    exit(1);
}

if (strlen($password) < 12) {
    fwrite(STDERR, "Error: Kata sandi admin wajib minimal 12 karakter demi keamanan produksi.\n");
    exit(1);
}

try {
    $pdo = Database::connection();

    $check = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
    $check->execute(['email' => $email]);
    if ($check->fetch()) {
        fwrite(STDERR, "Error: Email tersebut sudah terdaftar di database.\n");
        exit(1);
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare(
        'INSERT INTO users (name, email, password_hash, role, status, email_verified_at)
         VALUES (:name, :email, :hash, :role, :status, NOW())'
    );
    $stmt->execute([
        'name' => $name,
        'email' => $email,
        'hash' => $hash,
        'role' => 'admin',
        'status' => 'active',
    ]);

    $adminId = (int) $pdo->lastInsertId();
    $audit = $pdo->prepare(
        'INSERT INTO audit_logs (actor_user_id, action, target_type, target_id, details, ip_address, user_agent)
         VALUES (:actor, :action, :target_type, :target_id, :details, :ip, :ua)'
    );
    $audit->execute([
        'actor' => $adminId,
        'action' => 'admin.created_cli',
        'target_type' => 'user',
        'target_id' => $adminId,
        'details' => json_encode(['email' => $email], JSON_UNESCAPED_UNICODE),
        'ip' => '127.0.0.1',
        'ua' => 'CLI create_admin.php',
    ]);

    echo "Berhasil! Akun admin '{$email}' telah dibuat dengan ID #{$adminId}.\n";
} catch (\Throwable $e) {
    fwrite(STDERR, "Gagal membuat admin: " . $e->getMessage() . "\n");
    exit(1);
}
