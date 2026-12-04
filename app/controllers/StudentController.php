<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Uploader;
use App\Core\Validator;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Job;
use App\Models\Notification;
use App\Models\SavedJob;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\RecommendationService;

class StudentController extends Controller
{
    public function dashboard(): void
    {
        $user = auth_user();
        $studentId = (int) $user['id'];

        $profile = (new StudentProfile())->findByUserId($studentId);
        $appModel = new Application();
        $appStats = $appModel->statsForStudent($studentId);
        $recentApplications = array_slice($appModel->forStudent($studentId), 0, 5);
        $savedCount = (new SavedJob())->countForStudent($studentId);
        $unread = (new Notification())->countUnread($studentId);

        $activeJobs = (new Job())->activeForRecommendations(40);
        $recommendations = $profile ? (new RecommendationService())->recommendForStudent($profile, $activeJobs, 4) : [];

        $this->render('student/dashboard', [
            'pageTitle' => 'Dashboard Mahasiswa',
            'pageSubtitle' => 'Ringkasan lamaran, jadwal, dan rekomendasi pekerjaan',
            'activeMenu' => 'dashboard',
            'unreadNotifications' => $unread,
            'profile' => $profile,
            'stats' => [
                'total' => $appStats['total'],
                'pending' => $appStats['pending'],
                'reviewed' => $appStats['reviewed'],
                'accepted' => $appStats['accepted'],
                'rejected' => $appStats['rejected'],
                'saved' => $savedCount,
            ],
            'recentApplications' => $recentApplications,
            'recommendations' => $recommendations,
        ], 'dashboard');
    }

    public function profile(): void
    {
        $studentId = (int) auth_user()['id'];
        $profile = (new StudentProfile())->findByUserId($studentId);
        $categories = (new Category())->allActive();
        $unread = (new Notification())->countUnread($studentId);

        $this->render('student/profile', [
            'pageTitle' => 'Profil Mahasiswa & CV',
            'pageSubtitle' => 'Atur jadwal tersedia, keterampilan, minat, dan CV PDF',
            'activeMenu' => 'profile',
            'unreadNotifications' => $unread,
            'profile' => $profile,
            'categories' => $categories,
        ], 'dashboard');
    }

    public function updateProfile(): void
    {
        $studentId = (int) auth_user()['id'];
        $name = trim((string) ($_POST['name'] ?? ''));
        $university = trim((string) ($_POST['university'] ?? ''));
        $major = trim((string) ($_POST['major'] ?? ''));
        $semester = trim((string) ($_POST['semester'] ?? '1'));
        $location = trim((string) ($_POST['location'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $bio = trim((string) ($_POST['bio'] ?? ''));
        $scheduleNotes = trim((string) ($_POST['schedule_notes'] ?? ''));
        $skillsRaw = trim((string) ($_POST['skills_text'] ?? ''));
        $prefCategories = $_POST['preferred_categories'] ?? [];
        $prefJobTypes = $_POST['preferred_job_types'] ?? [];
        $availableSchedule = $_POST['available_schedule'] ?? [];

        $v = (new Validator())
            ->required('name', $name, 'Nama lengkap')
            ->required('university', $university, 'Universitas')
            ->required('major', $major, 'Program studi')
            ->integerRange('semester', $semester, 1, 14, 'Semester')
            ->required('location', $location, 'Lokasi / Kota');

        if ($v->fails()) {
            $this->redirectWithErrors('/student/profile', $v->errors(), $_POST);
        }

        $skills = array_values(array_unique(array_filter(array_map('trim', explode(',', $skillsRaw)))));
        $allowedTypes = ['part-time', 'internship', 'freelance'];
        $cleanTypes = array_values(array_intersect($allowedTypes, is_array($prefJobTypes) ? $prefJobTypes : []));

        (new User())->updateBasic($studentId, $name);
        $_SESSION['user']['name'] = $name;

        $profileModel = new StudentProfile();
        $profileModel->updateProfile($studentId, [
            'university' => $university,
            'major' => $major,
            'semester' => (int) $semester,
            'bio' => $bio,
            'skills' => $skills,
            'preferred_categories' => is_array($prefCategories) ? $prefCategories : [],
            'preferred_job_types' => $cleanTypes,
            'available_schedule' => is_array($availableSchedule) ? array_values(array_map('strval', $availableSchedule)) : [],
            'schedule_notes' => $scheduleNotes,
            'location' => $location,
            'phone' => $phone,
        ]);

        // Optional CV upload on profile save
        if (!empty($_FILES['cv_file']['name'])) {
            $upload = Uploader::uploadCv($_FILES['cv_file']);
            if (!$upload['ok']) {
                $this->redirectWithErrors('/student/profile', [$upload['error']]);
            }
            $profileModel->updateCv($studentId, $upload['path'], $upload['original_name']);
        }

        AuditLog::record($studentId, 'student.profile_updated', 'student_profile', $studentId);
        flash('success', 'Profil mahasiswa dan preferensi jadwal berhasil diperbarui.');
        $this->redirect('/student/profile');
    }

    public function downloadOwnCv(): void
    {
        $studentId = (int) auth_user()['id'];
        $profile = (new StudentProfile())->findByUserId($studentId);
        if (!$profile || empty($profile['cv_path'])) {
            flash('error', 'Kamu belum mengunggah file CV.');
            $this->redirect('/student/profile');
        }

        $this->streamCvFile((string) $profile['cv_path'], (string) ($profile['cv_original_name'] ?: 'CV.pdf'));
    }

    public function savedJobs(): void
    {
        $studentId = (int) auth_user()['id'];
        $savedJobs = (new SavedJob())->listForStudent($studentId);
        $unread = (new Notification())->countUnread($studentId);

        $this->render('student/saved_jobs', [
            'pageTitle' => 'Lowongan Disimpan',
            'pageSubtitle' => 'Daftar lowongan favorit untuk ditinjau atau dilamar nanti',
            'activeMenu' => 'saved',
            'unreadNotifications' => $unread,
            'savedJobs' => $savedJobs,
        ], 'dashboard');
    }

    public function toggleSavedJob(): void
    {
        $studentId = (int) auth_user()['id'];
        $jobId = (int) ($_POST['job_id'] ?? 0);
        $redirectTo = trim((string) ($_POST['redirect_to'] ?? '/student/saved-jobs'));
        if (!str_starts_with($redirectTo, '/')) {
            $redirectTo = '/student/saved-jobs';
        } else {
            // Strip base url prefix if REQUEST_URI was passed
            $base = ks_base_url();
            if ($base !== '' && str_starts_with($redirectTo, $base)) {
                $redirectTo = substr($redirectTo, strlen($base)) ?: '/';
            }
        }

        $job = (new Job())->findDetailById($jobId);
        if (!$job) {
            flash('error', 'Lowongan tidak ditemukan.');
            $this->redirect('/jobs');
        }

        $nowSaved = (new SavedJob())->toggle($studentId, $jobId);
        flash('success', $nowSaved ? 'Lowongan ditambahkan ke daftar favorit.' : 'Lowongan dihapus dari daftar favorit.');
        $this->redirect($redirectTo);
    }

    public function applications(): void
    {
        $studentId = (int) auth_user()['id'];
        $applications = (new Application())->forStudent($studentId);
        $unread = (new Notification())->countUnread($studentId);

        $this->render('student/applications', [
            'pageTitle' => 'Riwayat Lamaran',
            'pageSubtitle' => 'Pantau status proses seleksi setiap lamaranmu',
            'activeMenu' => 'applications',
            'unreadNotifications' => $unread,
            'applications' => $applications,
        ], 'dashboard');
    }

    public function apply(string $id): void
    {
        $studentId = (int) auth_user()['id'];
        $jobId = (int) $id;

        $job = (new Job())->findDetailById($jobId);
        if (!$job || $job['status'] !== 'active' || (!empty($job['deadline']) && $job['deadline'] < date('Y-m-d'))) {
            flash('error', 'Lowongan ini tidak tersedia atau sudah ditutup.');
            $this->redirect('/jobs');
        }

        $appModel = new Application();
        if ($appModel->findByJobAndStudent($jobId, $studentId)) {
            flash('error', 'Kamu sudah pernah melamar lowongan ini sebelumnya.');
            $this->redirect('/jobs/' . $jobId);
        }

        $coverLetter = trim((string) ($_POST['cover_letter'] ?? ''));
        $v = (new Validator())
            ->required('cover_letter', $coverLetter, 'Surat pengantar')
            ->minLength('cover_letter', $coverLetter, 20, 'Surat pengantar');

        if ($v->fails()) {
            $this->redirectWithErrors('/jobs/' . $jobId, $v->errors(), ['cover_letter' => $coverLetter]);
        }

        $profileModel = new StudentProfile();
        $profile = $profileModel->findByUserId($studentId);

        $cvPath = $profile['cv_path'] ?? '';
        $cvName = $profile['cv_original_name'] ?? '';

        if (!empty($_FILES['cv_file']['name'])) {
            $upload = Uploader::uploadCv($_FILES['cv_file']);
            if (!$upload['ok']) {
                $this->redirectWithErrors('/jobs/' . $jobId, [$upload['error']], ['cover_letter' => $coverLetter]);
            }
            $cvPath = $upload['path'];
            $cvName = $upload['original_name'];
            $profileModel->updateCv($studentId, $cvPath, $cvName);
        }

        if ($cvPath === '') {
            $this->redirectWithErrors('/jobs/' . $jobId, ['Unggah CV PDF terlebih dahulu sebelum mengirim lamaran.'], ['cover_letter' => $coverLetter]);
        }

        $applicationId = $appModel->create([
            'job_id' => $jobId,
            'student_id' => $studentId,
            'cover_letter' => $coverLetter,
            'cv_snapshot_path' => $cvPath,
            'cv_snapshot_name' => $cvName !== '' ? $cvName : 'CV.pdf',
        ]);

        // Notify company owner
        (new Notification())->create(
            (int) $job['company_user_id'],
            'Pelamar Baru: ' . $job['title'],
            auth_user()['name'] . ' telah mengirim lamaran untuk posisi ' . $job['title'] . '.',
            'application',
            '/company/applicants/' . $applicationId
        );

        AuditLog::record($studentId, 'application.submitted', 'application', $applicationId, ['job_id' => $jobId]);
        flash('success', 'Lamaran berhasil dikirim! Pantau statusnya di menu Riwayat Lamaran.');
        $this->redirect('/student/applications');
    }

    private function streamCvFile(string $storedFilename, string $downloadName): void
    {
        $safeBase = basename($storedFilename);
        $fullPath = ks_base_path('public/uploads/cvs/' . $safeBase);
        if (!is_file($fullPath)) {
            http_response_code(404);
            exit('File CV tidak ditemukan.');
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . str_replace('"', '', $downloadName) . '"');
        header('Content-Length: ' . filesize($fullPath));
        header('X-Content-Type-Options: nosniff');
        readfile($fullPath);
        exit;
    }
}
