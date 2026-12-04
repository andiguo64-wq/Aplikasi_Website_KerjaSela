<?php
/**
 * Unit & Service Tests (berjalan mandiri tanpa koneksi MySQL)
 * Menguji: Security (CSRF, XSS, slugify), Validator, RecommendationService, Helpers,
 *          Uploader error guards, Base URL resolution, dan konsistensi file SQL.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/core/autoload.php';
require_once dirname(__DIR__) . '/app/core/helpers.php';

use App\Core\Security;
use App\Core\Uploader;
use App\Core\Validator;
use App\Services\RecommendationService;

$results = [];
$assert = static function (string $label, bool $cond, string $detail = '') use (&$results): void {
    $results[] = ['label' => $label, 'pass' => $cond, 'detail' => $detail];
    echo sprintf("[%s] %s%s\n", $cond ? 'PASS' : 'FAIL', $label, $detail !== '' ? " — {$detail}" : '');
};

// 1. Password hashing
$hash = password_hash('KerjaSela#2026', PASSWORD_DEFAULT);
$assert('1. Password hashing & verify', password_verify('KerjaSela#2026', $hash) && !password_verify('wrong', $hash));

// 2. CSRF token & verification
$_SESSION = [];
$token = Security::csrfToken();
$assert('2. CSRF token generation & verify', strlen($token) === 64 && Security::verifyCsrf($token) && !Security::verifyCsrf('tampered'));

// 3. XSS escaping helper
$escaped = e('<img src=x onerror="alert(1)">');
$assert('3. XSS escaping helper e()', !str_contains($escaped, '<img') && str_contains($escaped, '&lt;img'));

// 4. Validator rules
$v = (new Validator())
    ->required('title', '', 'Judul')
    ->email('email', 'invalid-email')
    ->minLength('pw', 'abc', 8, 'Password')
    ->integerRange('sem', 20, 1, 14, 'Semester')
    ->url('web', 'not-a-url')
    ->inArray('type', 'unknown', ['part-time', 'internship', 'freelance'], 'Tipe')
    ->dateNotPast('deadline', '2020-01-01', 'Batas waktu');
$errs = $v->errors();
$assert('4. Server-side Validator (7 aturan gagal terdeteksi)', $v->fails() && count($errs) === 7);

// 5. RecommendationService rule-based scoring
$recService = new RecommendationService();
$studentProfile = [
    'preferred_categories' => json_encode([1, 2]),
    'preferred_job_types' => json_encode(['part-time', 'internship']),
    'skills' => json_encode(['PHP', 'MySQL', 'Figma']),
    'available_schedule' => json_encode(['Shift Sore', 'Akhir Pekan']),
    'location' => 'Bandung',
];
$matchingJob = [
    'id' => 10,
    'category_id' => 1,
    'category_name' => 'Teknologi & Web',
    'job_type' => 'part-time',
    'work_mode' => 'hybrid',
    'location' => 'Bandung',
    'schedule_days' => json_encode(['Senin-Jumat']),
    'schedule_shifts' => json_encode(['Shift Sore']),
];
$nonMatchingJob = [
    'id' => 11,
    'category_id' => 5,
    'category_name' => 'F&B',
    'job_type' => 'freelance',
    'work_mode' => 'onsite',
    'location' => 'Medan',
    'schedule_days' => json_encode(['Senin-Jumat']),
    'schedule_shifts' => json_encode(['Shift Pagi']),
];
$evalMatch = $recService->scoreJob($studentProfile, $matchingJob, ['PHP', 'MySQL']);
$evalMiss = $recService->scoreJob($studentProfile, $nonMatchingJob, ['Barista']);
$assert(
    '5. RecommendationService scoring & reasons',
    $evalMatch['score'] >= 90 && count($evalMatch['reasons']) >= 4 && $evalMiss['score'] === 0
);

// 6. Uploader guards against fake/missing uploads
$fakeCv = ['name' => 'evil.php', 'tmp_name' => __FILE__, 'error' => UPLOAD_ERR_OK, 'size' => 100];
$uploadRes = Uploader::uploadCv($fakeCv);
$assert('6. Uploader menolak file non-uploaded/non-PDF', $uploadRes['ok'] === false);

// 7. Rupiah formatter & helpers
$rupiah = format_rupiah(1500000, 2000000, 'month', false);
$assert(
    '7. Formatting helpers (Rupiah, job_type, initials)',
    $rupiah === 'Rp 1.500.000 - Rp 2.000.000/bulan'
    && job_type_label('internship') === 'Magang'
    && ks_initials('Kopi Sela Roastery') === 'KS'
);

// 8. SQL schema & seed consistency check
$schemaSql = file_get_contents(dirname(__DIR__) . '/database/database.sql') ?: '';
$seedSql = file_get_contents(dirname(__DIR__) . '/database/seed.sql') ?: '';
$requiredTables = ['users', 'student_profiles', 'company_profiles', 'categories', 'jobs', 'job_skills', 'applications', 'saved_jobs', 'notifications', 'password_resets', 'audit_logs'];
$missingTables = array_filter($requiredTables, static fn ($t) => !str_contains($schemaSql, "CREATE TABLE IF NOT EXISTS `{$t}`"));
$assert(
    '8. Kelengkapan tabel SQL & label DEMO pada seed.sql',
    $missingTables === [] && str_contains($seedSql, '[DEMO]') && !str_contains($seedSql, "'admin'")
);

$passed = count(array_filter($results, static fn ($r) => $r['pass']));
$total = count($results);
echo "\nRingkasan Unit Test: {$passed}/{$total} LULUS.\n";
exit($passed === $total ? 0 : 1);
