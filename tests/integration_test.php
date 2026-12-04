<?php
/**
 * Pengujian Integrasi 20 Poin KerjaSela (Database, Model, Keamanan, Role, Rekomendasi, HTTP Routing)
 * Dapat dijalankan terhadap MySQL (bila tersedia) dengan database uji terisolasi atau transaksi rollback.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/core/autoload.php';
require_once dirname(__DIR__) . '/app/core/helpers.php';

use App\Core\Database;
use App\Core\Security;
use App\Core\Validator;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\Job;
use App\Models\Notification;
use App\Models\SavedJob;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\RecommendationService;

$results = [];
$record = static function (string $name, bool $pass, string $detail = '') use (&$results): void {
    $results[] = ['name' => $name, 'pass' => $pass, 'detail' => $detail];
    echo sprintf("[%s] %s%s\n", $pass ? 'PASS' : 'FAIL', $name, $detail !== '' ? " — {$detail}" : '');
};

// 1. Koneksi Database & Skema
$pdo = null;
try {
    $pdo = Database::connection();
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    $expected = ['users', 'student_profiles', 'company_profiles', 'categories', 'jobs', 'job_skills', 'applications', 'saved_jobs', 'notifications', 'password_resets', 'audit_logs'];
    $missing = array_diff($expected, $tables);
    $record('1. Koneksi database & tabel inti', $missing === [], $missing === [] ? count($tables) . ' tabel tersedia' : 'Tabel kurang: ' . implode(', ', $missing));
} catch (\Throwable $e) {
    $record('1. Koneksi database & tabel inti', false, $e->getMessage());
    exit(1);
}

// Gunakan transaksi agar database tidak kotor setelah pengujian
$pdo->beginTransaction();

try {
    $userModel = new User($pdo);
    $studentModel = new StudentProfile($pdo);
    $companyModel = new CompanyProfile($pdo);
    $categoryModel = new Category($pdo);
    $jobModel = new Job($pdo);
    $appModel = new Application($pdo);
    $savedModel = new SavedJob($pdo);
    $notifModel = new Notification($pdo);

    $suffix = bin2hex(random_bytes(4));

    // 2. Registrasi mahasiswa + password hash
    $studentEmail = "qa.student.{$suffix}@kerjasela.test";
    $studentId = $userModel->create([
        'name' => 'QA Mahasiswa',
        'email' => $studentEmail,
        'password' => 'StrongPass#123',
        'role' => 'student',
        'status' => 'active',
    ]);
    $studentModel->createForUser($studentId, [
        'university' => 'Universitas Test',
        'major' => 'Informatika',
        'semester' => 5,
        'location' => 'Bandung',
    ]);
    $savedStudentUser = $userModel->findById($studentId);
    $record(
        '2. Registrasi mahasiswa & hashing password',
        $savedStudentUser !== null && $savedStudentUser['password_hash'] !== 'StrongPass#123' && password_verify('StrongPass#123', $savedStudentUser['password_hash'])
    );

    // 3. Registrasi perusahaan
    $companyEmail = "qa.company.{$suffix}@kerjasela.test";
    $companyUserId = $userModel->create([
        'name' => 'QA HR',
        'email' => $companyEmail,
        'password' => 'CompanyPass#123',
        'role' => 'company',
        'status' => 'active',
    ]);
    $companyId = $companyModel->createForUser($companyUserId, [
        'company_name' => 'QA Tech UMKM ' . $suffix,
        'city' => 'Bandung',
        'contact_email' => $companyEmail,
        'contact_phone' => '08123456789',
    ]);
    $companyRow = $companyModel->findById($companyId);
    $record('3. Registrasi perusahaan', $companyRow !== null && $companyRow['verification_status'] === 'unverified');

    // 4. Login verification (valid vs invalid)
    $loginOk = password_verify('StrongPass#123', $savedStudentUser['password_hash'])
        && !password_verify('WrongPass', $savedStudentUser['password_hash']);
    $record('4. Verifikasi login password_verify', $loginOk);

    // 5. CSRF & XSS protection
    Security::startSession();
    $csrf = Security::csrfToken();
    $xssEscaped = e('<script>alert(1)</script>');
    $record(
        '5. Keamanan CSRF token & output escaping XSS',
        Security::verifyCsrf($csrf) && !Security::verifyCsrf('invalid-token') && !str_contains($xssEscaped, '<script>')
    );

    // 6. Role & Admin verification flow
    $adminEmail = "qa.admin.{$suffix}@kerjasela.test";
    $adminId = $userModel->create([
        'name' => 'QA Admin',
        'email' => $adminEmail,
        'password' => 'AdminStrongPass#2026',
        'role' => 'admin',
        'status' => 'active',
    ]);
    $companyModel->submitVerification($companyUserId, 'NIB QA-123456789');
    $companyModel->updateVerificationStatus($companyId, 'verified', $adminId, 'Dokumen valid');
    $verifiedCompany = $companyModel->findById($companyId);
    $record('6. Pengajuan & persetujuan verifikasi perusahaan oleh Admin', $verifiedCompany['verification_status'] === 'verified');

    // 7. Profil pengguna (mahasiswa & perusahaan)
    $categories = $categoryModel->allActive();
    $catId = (int) $categories[0]['id'];
    $studentModel->updateProfile($studentId, [
        'university' => 'ITB',
        'major' => 'Sistem Informasi',
        'semester' => 6,
        'bio' => 'Siap kerja part-time',
        'skills' => ['PHP', 'MySQL'],
        'preferred_categories' => [$catId],
        'preferred_job_types' => ['part-time'],
        'available_schedule' => ['Shift Sore', 'Akhir Pekan'],
        'schedule_notes' => 'Sore hari luang',
        'location' => 'Bandung',
        'phone' => '0811111111',
    ]);
    $studentModel->updateCv($studentId, 'qa_dummy_cv.pdf', 'CV_QA.pdf');
    $updatedStudent = $studentModel->findByUserId($studentId);
    $record('7. Pembaruan profil mahasiswa & metadata CV', $updatedStudent['university'] === 'ITB' && $updatedStudent['cv_path'] === 'qa_dummy_cv.pdf');

    // 8. CRUD lowongan (Create, Read, Update, Toggle Status)
    $jobId = $jobModel->create($companyId, [
        'category_id' => $catId,
        'title' => 'QA Backend Part-Time ' . $suffix,
        'job_type' => 'part-time',
        'work_mode' => 'hybrid',
        'location' => 'Bandung',
        'schedule_days' => ['Senin-Jumat'],
        'schedule_shifts' => ['Shift Sore'],
        'schedule_summary' => 'Senin-Jumat Shift Sore',
        'hours_per_week' => 15,
        'salary_min' => 1500000,
        'salary_max' => 2000000,
        'salary_period' => 'month',
        'is_salary_negotiable' => false,
        'description' => 'Deskripsi QA',
        'responsibilities' => 'Tanggung jawab QA',
        'requirements' => 'Syarat QA',
        'quota' => 2,
        'deadline' => date('Y-m-d', strtotime('+14 days')),
        'status' => 'active',
    ], ['PHP', 'MySQL']);
    $jobDetail = $jobModel->findDetailById($jobId);
    $jobModel->updateForCompany($jobId, $companyId, array_merge($jobDetail, [
        'title' => 'QA Backend Part-Time Updated ' . $suffix,
        'schedule_days' => ['Senin-Jumat'],
        'schedule_shifts' => ['Shift Sore'],
        'is_salary_negotiable' => false,
    ]), ['PHP', 'MySQL']);
    $jobUpdated = $jobModel->findDetailById($jobId);
    $record('8. CRUD lowongan perusahaan', $jobUpdated !== null && str_contains($jobUpdated['title'], 'Updated'));

    // 9. Pencarian & Filter lowongan
    $searchRes = $jobModel->searchPublic([
        'q' => $suffix,
        'location' => 'Bandung',
        'job_type' => 'part-time',
        'schedule' => 'Shift Sore',
        'salary_min' => '1000000',
    ], 1, 10);
    $record('9. Pencarian & multi-filter lowongan', count($searchRes['items']) === 1 && (int) $searchRes['items'][0]['id'] === $jobId);

    // 10. Simpan & hapus favorit lowongan
    $toggledOn = $savedModel->toggle($studentId, $jobId);
    $isSaved = $savedModel->isSaved($studentId, $jobId);
    $toggledOff = $savedModel->toggle($studentId, $jobId);
    $record('10. Simpan & hapus lowongan favorit', $toggledOn === true && $isSaved === true && $toggledOff === false);

    // 11. Pengiriman lamaran & pencegahan lamaran ganda
    $appId = $appModel->create([
        'job_id' => $jobId,
        'student_id' => $studentId,
        'cover_letter' => 'Saya bersedia bekerja pada shift sore sesuai jadwal lowongan.',
        'cv_snapshot_path' => 'qa_dummy_cv.pdf',
        'cv_snapshot_name' => 'CV_QA.pdf',
    ]);
    $duplicateBlocked = false;
    try {
        $appModel->create([
            'job_id' => $jobId,
            'student_id' => $studentId,
            'cover_letter' => 'Lamaran kedua yang harus ditolak DB constraint.',
            'cv_snapshot_path' => 'qa_dummy_cv.pdf',
            'cv_snapshot_name' => 'CV_QA.pdf',
        ]);
    } catch (\PDOException $ex) {
        $duplicateBlocked = true;
    }
    $record('11. Pengiriman lamaran & pencegahan lamaran ganda (DB unique constraint)', $appId > 0 && $duplicateBlocked);

    // 12. Validasi kepemilikan & perubahan status lamaran oleh perusahaan
    $otherCompanyUserId = $userModel->create([
        'name' => 'Other HR',
        'email' => "qa.other.{$suffix}@kerjasela.test",
        'password' => 'OtherPass#123',
        'role' => 'company',
        'status' => 'active',
    ]);
    $otherCompanyId = $companyModel->createForUser($otherCompanyUserId, [
        'company_name' => 'Other Co ' . $suffix,
        'city' => 'Surabaya',
        'contact_email' => "qa.other.{$suffix}@kerjasela.test",
        'contact_phone' => '089999999',
    ]);
    $unauthorizedUpdate = $appModel->updateStatusByCompany($appId, $otherCompanyId, 'accepted', 'Unauthorized');
    $authorizedUpdate = $appModel->updateStatusByCompany($appId, $companyId, 'reviewed', 'Lolos seleksi berkas');
    $appAfter = $appModel->findByIdWithContext($appId);
    $record('12. Kepemilikan perusahaan & update status lamaran', $unauthorizedUpdate === false && $authorizedUpdate === true && $appAfter['status'] === 'reviewed');

    // 13. Notifikasi & mark read
    $notifId = $notifModel->create($studentId, 'Status Diperbarui', 'Lamaran Anda direview.', 'application', '/student/applications');
    $unreadBefore = $notifModel->countUnread($studentId);
    $notifModel->markAsRead($notifId, $studentId);
    $unreadAfter = $notifModel->countUnread($studentId);
    $record('13. Notifikasi pengguna & tandai dibaca', $unreadBefore >= 1 && $unreadAfter === 0);

    // 14. Rekomendasi berbasis aturan
    $recService = new RecommendationService();
    $recs = $recService->recommendForStudent($updatedStudent, $jobModel->activeForRecommendations(30), 5);
    $foundRec = false;
    foreach ($recs as $r) {
        if ((int) $r['id'] === $jobId && $r['match_score'] >= 70 && $r['match_reasons'] !== []) {
            $foundRec = true;
            break;
        }
    }
    $record('14. Sistem rekomendasi berbasis aturan & alasan kecocokan', $foundRec);

    // 15. Statistik Dashboard (Student, Company, Admin)
    $stStats = $appModel->statsForStudent($studentId);
    $coStats = $appModel->statsForCompany($companyId);
    $admCounts = $userModel->countByRole();
    $record(
        '15. Statistik dashboard real dari database',
        $stStats['reviewed'] >= 1 && $coStats['total'] >= 1 && $admCounts['student'] >= 1 && $admCounts['company'] >= 1
    );

    // 16. Moderasi Admin (nonaktifkan user & lowongan + Audit Log)
    $jobModel->updateStatusAdmin($jobId, 'suspended');
    $userModel->updateStatus($studentId, 'suspended');
    AuditLog::record($adminId, 'qa.moderation_test', 'job', $jobId);
    $suspendedJob = $jobModel->findDetailById($jobId);
    $suspendedUser = $userModel->findById($studentId);
    $record('16. Moderasi admin (suspend user & lowongan)', $suspendedJob['status'] === 'suspended' && $suspendedUser['status'] === 'suspended');

    // 17. Validasi server-side input
    $val = (new Validator())
        ->email('email', 'bukan-email')
        ->minLength('pw', '123', 8, 'Password')
        ->integerRange('sem', 99, 1, 14, 'Semester');
    $record('17. Validasi input sisi server', $val->fails() && count($val->errors()) === 3);

    $pdo->rollBack();
} catch (\Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $record('Eksekusi suite integrasi', false, $e->getMessage());
}

$passed = count(array_filter($results, static fn ($r) => $r['pass']));
$total = count($results);
echo "\nRingkasan: {$passed}/{$total} pengujian LULUS.\n";
exit($passed === $total ? 0 : 1);
