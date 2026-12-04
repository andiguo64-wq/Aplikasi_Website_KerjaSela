<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Uploader;
use App\Core\Validator;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\Job;
use App\Models\Notification;
use App\Models\User;

class CompanyController extends Controller
{
    public function dashboard(): void
    {
        $user = auth_user();
        $company = (new CompanyProfile())->findByUserId((int) $user['id']);
        $companyId = (int) ($company['id'] ?? 0);

        $jobs = (new Job())->forCompany($companyId);
        $activeJobs = count(array_filter($jobs, static fn ($j) => $j['status'] === 'active'));
        $appModel = new Application();
        $appStats = $appModel->statsForCompany($companyId);
        $recentApplicants = array_slice($appModel->forCompany($companyId), 0, 6);
        $unread = (new Notification())->countUnread((int) $user['id']);

        $this->render('company/dashboard', [
            'pageTitle' => 'Dashboard Perusahaan',
            'pageSubtitle' => $company['company_name'] ?? 'Portal Rekrutmen',
            'activeMenu' => 'dashboard',
            'unreadNotifications' => $unread,
            'company' => $company,
            'stats' => [
                'total_jobs' => count($jobs),
                'active_jobs' => $activeJobs,
                'total_applicants' => $appStats['total'],
                'new_applicants' => $appStats['pending'],
                'reviewed' => $appStats['reviewed'],
                'accepted' => $appStats['accepted'],
                'rejected' => $appStats['rejected'],
            ],
            'jobs' => array_slice($jobs, 0, 5),
            'recentApplicants' => $recentApplicants,
        ], 'dashboard');
    }

    public function profile(): void
    {
        $userId = (int) auth_user()['id'];
        $company = (new CompanyProfile())->findByUserId($userId);
        $unread = (new Notification())->countUnread($userId);

        $this->render('company/profile', [
            'pageTitle' => 'Profil Perusahaan & Verifikasi',
            'pageSubtitle' => 'Kelola identitas usaha dan pengajuan verifikasi',
            'activeMenu' => 'profile',
            'unreadNotifications' => $unread,
            'company' => $company,
        ], 'dashboard');
    }

    public function updateProfile(): void
    {
        $userId = (int) auth_user()['id'];
        $picName = trim((string) ($_POST['pic_name'] ?? ''));
        $companyName = trim((string) ($_POST['company_name'] ?? ''));
        $city = trim((string) ($_POST['city'] ?? ''));
        $address = trim((string) ($_POST['address'] ?? ''));
        $industry = trim((string) ($_POST['industry'] ?? ''));
        $companySize = trim((string) ($_POST['company_size'] ?? ''));
        $website = trim((string) ($_POST['website'] ?? ''));
        $contactEmail = trim((string) ($_POST['contact_email'] ?? ''));
        $contactPhone = trim((string) ($_POST['contact_phone'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));

        $v = (new Validator())
            ->required('pic_name', $picName, 'Nama PIC / HR')
            ->required('company_name', $companyName, 'Nama perusahaan')
            ->required('city', $city, 'Kota')
            ->required('contact_phone', $contactPhone, 'Nomor telepon')
            ->email('contact_email', $contactEmail, 'Email kontak')
            ->url('website', $website, 'Website');

        if ($v->fails()) {
            $this->redirectWithErrors('/company/profile', $v->errors(), $_POST);
        }

        (new User())->updateBasic($userId, $picName);
        $_SESSION['user']['name'] = $picName;

        $companyModel = new CompanyProfile();
        $companyModel->updateProfile($userId, [
            'company_name' => $companyName,
            'industry' => $industry,
            'company_size' => $companySize,
            'address' => $address,
            'city' => $city,
            'description' => $description,
            'website' => $website,
            'contact_email' => $contactEmail,
            'contact_phone' => $contactPhone,
        ]);

        if (!empty($_FILES['logo_file']['name'])) {
            $upload = Uploader::uploadLogo($_FILES['logo_file']);
            if (!$upload['ok']) {
                $this->redirectWithErrors('/company/profile', [$upload['error']]);
            }
            $companyModel->updateLogo($userId, $upload['path']);
        }

        AuditLog::record($userId, 'company.profile_updated', 'company_profile', $userId);
        flash('success', 'Profil perusahaan berhasil diperbarui.');
        $this->redirect('/company/profile');
    }

    public function requestVerification(): void
    {
        $userId = (int) auth_user()['id'];
        $docNote = trim((string) ($_POST['verification_document_note'] ?? ''));
        $v = (new Validator())
            ->required('verification_document_note', $docNote, 'Informasi legalitas / bukti usaha')
            ->minLength('verification_document_note', $docNote, 10, 'Informasi legalitas / bukti usaha');

        if ($v->fails()) {
            $this->redirectWithErrors('/company/profile', $v->errors());
        }

        $companyModel = new CompanyProfile();
        $company = $companyModel->findByUserId($userId);
        if (!$company) {
            flash('error', 'Profil perusahaan tidak ditemukan.');
            $this->redirect('/company/dashboard');
        }
        if ($company['verification_status'] === 'verified') {
            flash('info', 'Perusahaan Anda sudah terverifikasi.');
            $this->redirect('/company/profile');
        }

        $companyModel->submitVerification($userId, $docNote);
        AuditLog::record($userId, 'company.verification_requested', 'company_profile', (int) $company['id']);
        flash('success', 'Pengajuan verifikasi perusahaan telah dikirim dan menunggu peninjauan Admin.');
        $this->redirect('/company/profile');
    }

    public function jobs(): void
    {
        $userId = (int) auth_user()['id'];
        $company = (new CompanyProfile())->findByUserId($userId);
        $jobs = $company ? (new Job())->forCompany((int) $company['id']) : [];
        $unread = (new Notification())->countUnread($userId);

        $this->render('company/jobs_index', [
            'pageTitle' => 'Kelola Lowongan',
            'pageSubtitle' => 'Daftar lowongan milik ' . ($company['company_name'] ?? ''),
            'activeMenu' => 'jobs',
            'unreadNotifications' => $unread,
            'company' => $company,
            'jobs' => $jobs,
        ], 'dashboard');
    }

    public function createJob(): void
    {
        $userId = (int) auth_user()['id'];
        $categories = (new Category())->allActive();
        $unread = (new Notification())->countUnread($userId);

        $this->render('company/job_form', [
            'pageTitle' => 'Pasang Lowongan Baru',
            'pageSubtitle' => 'Lengkapi informasi posisi dan jadwal kerja secara transparan',
            'activeMenu' => 'job_create',
            'unreadNotifications' => $unread,
            'categories' => $categories,
            'job' => null,
            'jobSkillsText' => '',
        ], 'dashboard');
    }

    public function storeJob(): void
    {
        $userId = (int) auth_user()['id'];
        $company = (new CompanyProfile())->findByUserId($userId);
        if (!$company) {
            flash('error', 'Profil perusahaan tidak ditemukan.');
            $this->redirect('/company/dashboard');
        }

        $validated = $this->validateJobInput('/company/jobs/create');
        $skills = array_values(array_unique(array_filter(array_map('trim', explode(',', (string) ($_POST['skills_text'] ?? ''))))));

        $jobId = (new Job())->create((int) $company['id'], $validated, $skills);
        AuditLog::record($userId, 'job.created', 'job', $jobId, ['title' => $validated['title']]);

        flash('success', 'Lowongan baru berhasil diterbitkan.');
        $this->redirect('/company/jobs');
    }

    public function editJob(string $id): void
    {
        $userId = (int) auth_user()['id'];
        $company = (new CompanyProfile())->findByUserId($userId);
        $jobModel = new Job();
        $job = $jobModel->findDetailById((int) $id);

        if (!$job || !$company || (int) $job['company_id'] !== (int) $company['id']) {
            http_response_code(403);
            flash('error', 'Anda tidak memiliki izin mengakses lowongan tersebut.');
            $this->redirect('/company/jobs');
        }

        $skills = $jobModel->getSkills((int) $id);
        $categories = (new Category())->allActive();
        $unread = (new Notification())->countUnread($userId);

        $this->render('company/job_form', [
            'pageTitle' => 'Edit Lowongan',
            'pageSubtitle' => $job['title'],
            'activeMenu' => 'jobs',
            'unreadNotifications' => $unread,
            'categories' => $categories,
            'job' => $job,
            'jobSkillsText' => implode(', ', $skills),
        ], 'dashboard');
    }

    public function updateJob(string $id): void
    {
        $userId = (int) auth_user()['id'];
        $company = (new CompanyProfile())->findByUserId($userId);
        $jobModel = new Job();
        $job = $jobModel->findDetailById((int) $id);

        if (!$job || !$company || (int) $job['company_id'] !== (int) $company['id']) {
            http_response_code(403);
            flash('error', 'Anda tidak memiliki izin mengubah lowongan tersebut.');
            $this->redirect('/company/jobs');
        }

        $validated = $this->validateJobInput('/company/jobs/' . (int) $id . '/edit');
        if ($job['status'] === 'suspended') {
            $validated['status'] = 'suspended';
        }
        $skills = array_values(array_unique(array_filter(array_map('trim', explode(',', (string) ($_POST['skills_text'] ?? ''))))));

        $jobModel->updateForCompany((int) $id, (int) $company['id'], $validated, $skills);
        AuditLog::record($userId, 'job.updated', 'job', (int) $id, ['title' => $validated['title']]);

        flash('success', 'Lowongan berhasil diperbarui.');
        $this->redirect('/company/jobs');
    }

    public function toggleJobStatus(string $id): void
    {
        $userId = (int) auth_user()['id'];
        $company = (new CompanyProfile())->findByUserId($userId);
        $jobModel = new Job();
        $job = $jobModel->findDetailById((int) $id);

        if (!$job || !$company || (int) $job['company_id'] !== (int) $company['id']) {
            http_response_code(403);
            flash('error', 'Akses ditolak.');
            $this->redirect('/company/jobs');
        }

        if ($job['status'] === 'suspended') {
            flash('error', 'Lowongan ini dinonaktifkan oleh Admin dan tidak dapat diaktifkan sendiri.');
            $this->redirect('/company/jobs');
        }

        $nextStatus = $job['status'] === 'active' ? 'closed' : 'active';
        $jobModel->updateStatusForCompany((int) $id, (int) $company['id'], $nextStatus);
        AuditLog::record($userId, 'job.status_toggled', 'job', (int) $id, ['status' => $nextStatus]);

        flash('success', $nextStatus === 'active' ? 'Lowongan diaktifkan kembali.' : 'Lowongan berhasil ditutup.');
        $this->redirect('/company/jobs');
    }

    public function deleteJob(string $id): void
    {
        $userId = (int) auth_user()['id'];
        $company = (new CompanyProfile())->findByUserId($userId);
        $jobModel = new Job();
        $job = $jobModel->findDetailById((int) $id);

        if (!$job || !$company || (int) $job['company_id'] !== (int) $company['id']) {
            http_response_code(403);
            flash('error', 'Akses ditolak.');
            $this->redirect('/company/jobs');
        }

        $jobModel->deleteForCompany((int) $id, (int) $company['id']);
        AuditLog::record($userId, 'job.deleted', 'job', (int) $id, ['title' => $job['title']]);

        flash('success', 'Lowongan berhasil dihapus.');
        $this->redirect('/company/jobs');
    }

    public function applicants(): void
    {
        $userId = (int) auth_user()['id'];
        $company = (new CompanyProfile())->findByUserId($userId);
        $companyId = (int) ($company['id'] ?? 0);

        $jobFilter = isset($_GET['job_id']) ? (int) $_GET['job_id'] : null;
        $statusFilter = trim((string) ($_GET['status'] ?? ''));

        $applicants = (new Application())->forCompany($companyId, $jobFilter, $statusFilter !== '' ? $statusFilter : null);
        $jobs = (new Job())->forCompany($companyId);
        $unread = (new Notification())->countUnread($userId);

        $this->render('company/applicants_index', [
            'pageTitle' => 'Daftar Pelamar',
            'pageSubtitle' => 'Tinjau kandidat dan perbarui status lamaran',
            'activeMenu' => 'applicants',
            'unreadNotifications' => $unread,
            'applicants' => $applicants,
            'jobs' => $jobs,
            'jobFilter' => $jobFilter,
            'statusFilter' => $statusFilter,
        ], 'dashboard');
    }

    public function showApplicant(string $id): void
    {
        $userId = (int) auth_user()['id'];
        $company = (new CompanyProfile())->findByUserId($userId);
        $application = (new Application())->findByIdWithContext((int) $id);

        if (!$application || !$company || (int) $application['company_id'] !== (int) $company['id']) {
            http_response_code(403);
            flash('error', 'Anda tidak memiliki akses ke lamaran tersebut.');
            $this->redirect('/company/applicants');
        }

        $unread = (new Notification())->countUnread($userId);
        $this->render('company/applicant_show', [
            'pageTitle' => 'Detail Pelamar: ' . $application['student_name'],
            'pageSubtitle' => 'Posisi: ' . $application['job_title'],
            'activeMenu' => 'applicants',
            'unreadNotifications' => $unread,
            'application' => $application,
        ], 'dashboard');
    }

    public function updateApplicationStatus(string $id): void
    {
        $userId = (int) auth_user()['id'];
        $company = (new CompanyProfile())->findByUserId($userId);
        $appModel = new Application();
        $application = $appModel->findByIdWithContext((int) $id);

        if (!$application || !$company || (int) $application['company_id'] !== (int) $company['id']) {
            http_response_code(403);
            flash('error', 'Akses ditolak.');
            $this->redirect('/company/applicants');
        }

        $status = trim((string) ($_POST['status'] ?? ''));
        $note = trim((string) ($_POST['company_note'] ?? ''));

        $v = (new Validator())->inArray('status', $status, ['pending', 'reviewed', 'accepted', 'rejected'], 'Status lamaran');
        if ($status === '' || $v->fails()) {
            $this->redirectWithErrors('/company/applicants/' . (int) $id, ['Status lamaran tidak valid.']);
        }

        $appModel->updateStatusByCompany((int) $id, (int) $company['id'], $status, $note);

        (new Notification())->create(
            (int) $application['student_id'],
            'Status Lamaran Diperbarui: ' . status_label_id($status),
            'Lamaranmu untuk posisi "' . $application['job_title'] . '" di ' . $application['company_name'] . ' kini berstatus ' . status_label_id($status) . '.',
            $status === 'accepted' ? 'success' : ($status === 'rejected' ? 'warning' : 'application'),
            '/student/applications'
        );

        AuditLog::record($userId, 'application.status_updated', 'application', (int) $id, ['status' => $status]);
        flash('success', 'Status lamaran berhasil diperbarui menjadi ' . status_label_id($status) . '.');
        $this->redirect('/company/applicants/' . (int) $id);
    }

    public function downloadApplicantCv(string $id): void
    {
        $userId = (int) auth_user()['id'];
        $company = (new CompanyProfile())->findByUserId($userId);
        $application = (new Application())->findByIdWithContext((int) $id);

        if (!$application || !$company || (int) $application['company_id'] !== (int) $company['id']) {
            http_response_code(403);
            exit('Akses CV ditolak.');
        }

        $safeBase = basename((string) $application['cv_snapshot_path']);
        $fullPath = ks_base_path('public/uploads/cvs/' . $safeBase);
        if (!is_file($fullPath)) {
            http_response_code(404);
            exit('File CV tidak ditemukan.');
        }

        AuditLog::record($userId, 'application.cv_accessed', 'application', (int) $id);
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . str_replace('"', '', (string) $application['cv_snapshot_name']) . '"');
        header('Content-Length: ' . filesize($fullPath));
        header('X-Content-Type-Options: nosniff');
        readfile($fullPath);
        exit;
    }

    private function validateJobInput(string $redirectOnFail): array
    {
        $data = [
            'title' => trim((string) ($_POST['title'] ?? '')),
            'category_id' => trim((string) ($_POST['category_id'] ?? '')),
            'job_type' => trim((string) ($_POST['job_type'] ?? '')),
            'work_mode' => trim((string) ($_POST['work_mode'] ?? '')),
            'location' => trim((string) ($_POST['location'] ?? '')),
            'schedule_days' => is_array($_POST['schedule_days'] ?? null) ? $_POST['schedule_days'] : [],
            'schedule_shifts' => is_array($_POST['schedule_shifts'] ?? null) ? $_POST['schedule_shifts'] : [],
            'schedule_summary' => trim((string) ($_POST['schedule_summary'] ?? '')),
            'hours_per_week' => trim((string) ($_POST['hours_per_week'] ?? '')),
            'salary_min' => trim((string) ($_POST['salary_min'] ?? '')),
            'salary_max' => trim((string) ($_POST['salary_max'] ?? '')),
            'salary_period' => trim((string) ($_POST['salary_period'] ?? 'month')),
            'is_salary_negotiable' => !empty($_POST['is_salary_negotiable']),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'responsibilities' => trim((string) ($_POST['responsibilities'] ?? '')),
            'requirements' => trim((string) ($_POST['requirements'] ?? '')),
            'quota' => trim((string) ($_POST['quota'] ?? '1')),
            'deadline' => trim((string) ($_POST['deadline'] ?? '')),
            'status' => trim((string) ($_POST['status'] ?? 'active')),
        ];

        $v = (new Validator())
            ->required('title', $data['title'], 'Judul lowongan')
            ->required('category_id', $data['category_id'], 'Kategori')
            ->inArray('job_type', $data['job_type'], ['part-time', 'internship', 'freelance'], 'Jenis pekerjaan')
            ->inArray('work_mode', $data['work_mode'], ['onsite', 'remote', 'hybrid'], 'Sistem kerja')
            ->required('location', $data['location'], 'Lokasi')
            ->required('schedule_summary', $data['schedule_summary'], 'Ringkasan jadwal kerja')
            ->integerRange('hours_per_week', $data['hours_per_week'], 1, 60, 'Jam per minggu')
            ->integerRange('quota', $data['quota'], 1, 100, 'Kuota pelamar')
            ->inArray('salary_period', $data['salary_period'], ['hour', 'day', 'week', 'month', 'project'], 'Periode gaji')
            ->inArray('status', $data['status'], ['active', 'closed', 'draft'], 'Status lowongan')
            ->required('description', $data['description'], 'Deskripsi pekerjaan')
            ->required('responsibilities', $data['responsibilities'], 'Tanggung jawab')
            ->required('requirements', $data['requirements'], 'Persyaratan')
            ->dateNotPast('deadline', $data['deadline'], 'Batas waktu lamaran');

        if ($data['salary_min'] !== '' && $data['salary_max'] !== '' && (int) $data['salary_max'] < (int) $data['salary_min']) {
            $v->addError('salary_max', 'Gaji maksimal tidak boleh lebih kecil dari gaji minimal.');
        }

        if ($v->fails()) {
            $this->redirectWithErrors($redirectOnFail, $v->errors(), $_POST);
        }

        return $data;
    }
}
