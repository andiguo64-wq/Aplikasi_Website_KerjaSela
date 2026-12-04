<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\Job;
use App\Models\Notification;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard(): void
    {
        $adminId = (int) auth_user()['id'];
        $userModel = new User();
        $companyModel = new CompanyProfile();
        $jobModel = new Job();
        $appModel = new Application();

        $userCounts = $userModel->countByRole();
        $appStatusCounts = $appModel->countByStatusGlobal();
        $jobTypeCounts = $jobModel->countByType();
        $recentLogs = (new AuditLog())->recent(10);
        $unread = (new Notification())->countUnread($adminId);

        $this->render('admin/dashboard', [
            'pageTitle' => 'Dashboard Administrator',
            'pageSubtitle' => 'Statistik platform, verifikasi perusahaan, dan audit aktivitas',
            'activeMenu' => 'dashboard',
            'unreadNotifications' => $unread,
            'stats' => [
                'students' => $userCounts['student'],
                'companies' => $userCounts['company'],
                'total_jobs' => $jobModel->countAll(),
                'active_jobs' => $jobModel->countActive(),
                'total_applications' => $appModel->countAll(),
                'pending_verifications' => $companyModel->countPendingVerification(),
            ],
            'appStatusCounts' => $appStatusCounts,
            'jobTypeCounts' => $jobTypeCounts,
            'recentLogs' => $recentLogs,
        ], 'dashboard');
    }

    public function verifications(): void
    {
        $adminId = (int) auth_user()['id'];
        $statusFilter = trim((string) ($_GET['status'] ?? ''));
        $companies = (new CompanyProfile())->listAll($statusFilter !== '' ? $statusFilter : null);
        $unread = (new Notification())->countUnread($adminId);

        $this->render('admin/verifications', [
            'pageTitle' => 'Verifikasi Perusahaan / UMKM',
            'pageSubtitle' => 'Tinjau pengajuan verifikasi dan kelola kredibilitas mitra',
            'activeMenu' => 'verifications',
            'unreadNotifications' => $unread,
            'companies' => $companies,
            'statusFilter' => $statusFilter,
        ], 'dashboard');
    }

    public function updateVerification(string $id): void
    {
        $adminId = (int) auth_user()['id'];
        $companyId = (int) $id;
        $status = trim((string) ($_POST['verification_status'] ?? ''));
        $note = trim((string) ($_POST['verification_note'] ?? ''));

        $v = (new Validator())->inArray('verification_status', $status, ['verified', 'rejected', 'pending'], 'Status verifikasi');
        if ($status === '' || $v->fails()) {
            $this->redirectWithErrors('/admin/verifications', ['Status verifikasi tidak valid.']);
        }

        $companyModel = new CompanyProfile();
        $company = $companyModel->findById($companyId);
        if (!$company) {
            flash('error', 'Perusahaan tidak ditemukan.');
            $this->redirect('/admin/verifications');
        }

        $companyModel->updateVerificationStatus($companyId, $status, $adminId, $note);

        (new Notification())->create(
            (int) $company['user_id'],
            'Pembaruan Verifikasi Perusahaan: ' . status_label_id($status),
            $note !== '' ? 'Catatan admin: ' . $note : 'Status verifikasi perusahaan Anda kini: ' . status_label_id($status) . '.',
            $status === 'verified' ? 'success' : 'warning',
            '/company/profile'
        );

        AuditLog::record($adminId, 'admin.company_verification_updated', 'company_profile', $companyId, [
            'company' => $company['company_name'],
            'status' => $status,
        ]);

        flash('success', 'Status verifikasi ' . $company['company_name'] . ' diperbarui menjadi ' . status_label_id($status) . '.');
        $this->redirect('/admin/verifications');
    }

    public function users(): void
    {
        $adminId = (int) auth_user()['id'];
        $roleFilter = trim((string) ($_GET['role'] ?? ''));
        $statusFilter = trim((string) ($_GET['status'] ?? ''));
        $search = trim((string) ($_GET['q'] ?? ''));

        $users = (new User())->listAll($roleFilter !== '' ? $roleFilter : null, $statusFilter !== '' ? $statusFilter : null, $search);
        $unread = (new Notification())->countUnread($adminId);

        $this->render('admin/users', [
            'pageTitle' => 'Kelola Pengguna',
            'pageSubtitle' => 'Manajemen akun mahasiswa, perusahaan, dan status akses',
            'activeMenu' => 'users',
            'unreadNotifications' => $unread,
            'users' => $users,
            'roleFilter' => $roleFilter,
            'statusFilter' => $statusFilter,
            'search' => $search,
        ], 'dashboard');
    }

    public function updateUserStatus(string $id): void
    {
        $adminId = (int) auth_user()['id'];
        $targetId = (int) $id;
        $nextStatus = trim((string) ($_POST['status'] ?? ''));

        if ($targetId === $adminId) {
            flash('error', 'Anda tidak dapat menonaktifkan akun admin Anda sendiri.');
            $this->redirect('/admin/users');
        }

        $v = (new Validator())->inArray('status', $nextStatus, ['active', 'inactive', 'suspended'], 'Status akun');
        if ($nextStatus === '' || $v->fails()) {
            $this->redirectWithErrors('/admin/users', ['Status akun tidak valid.']);
        }

        $userModel = new User();
        $target = $userModel->findById($targetId);
        if (!$target) {
            flash('error', 'Pengguna tidak ditemukan.');
            $this->redirect('/admin/users');
        }

        $userModel->updateStatus($targetId, $nextStatus);
        AuditLog::record($adminId, 'admin.user_status_updated', 'user', $targetId, [
            'email' => $target['email'],
            'status' => $nextStatus,
        ]);

        flash('success', 'Status akun ' . $target['name'] . ' diubah menjadi ' . status_label_id($nextStatus) . '.');
        $this->redirect('/admin/users');
    }

    public function jobs(): void
    {
        $adminId = (int) auth_user()['id'];
        $status = trim((string) ($_GET['status'] ?? ''));
        $search = trim((string) ($_GET['q'] ?? ''));

        $jobs = (new Job())->allForAdmin($status, $search);
        $unread = (new Notification())->countUnread($adminId);

        $this->render('admin/jobs', [
            'pageTitle' => 'Moderasi Lowongan',
            'pageSubtitle' => 'Pantau dan nonaktifkan lowongan yang melanggar aturan platform',
            'activeMenu' => 'jobs',
            'unreadNotifications' => $unread,
            'jobs' => $jobs,
            'statusFilter' => $status,
            'search' => $search,
        ], 'dashboard');
    }

    public function updateJobStatus(string $id): void
    {
        $adminId = (int) auth_user()['id'];
        $jobId = (int) $id;
        $status = trim((string) ($_POST['status'] ?? ''));

        $v = (new Validator())->inArray('status', $status, ['active', 'closed', 'suspended'], 'Status lowongan');
        if ($status === '' || $v->fails()) {
            $this->redirectWithErrors('/admin/jobs', ['Status lowongan tidak valid.']);
        }

        $jobModel = new Job();
        $job = $jobModel->findDetailById($jobId);
        if (!$job) {
            flash('error', 'Lowongan tidak ditemukan.');
            $this->redirect('/admin/jobs');
        }

        $jobModel->updateStatusAdmin($jobId, $status);

        if ($status === 'suspended') {
            (new Notification())->create(
                (int) $job['company_user_id'],
                'Lowongan Dinonaktifkan Admin',
                'Lowongan "' . $job['title'] . '" dinonaktifkan sementara oleh tim moderasi KerjaSela.',
                'warning',
                '/company/jobs'
            );
        }

        AuditLog::record($adminId, 'admin.job_status_updated', 'job', $jobId, [
            'title' => $job['title'],
            'status' => $status,
        ]);

        flash('success', 'Status lowongan "' . $job['title'] . '" diperbarui menjadi ' . status_label_id($status) . '.');
        $this->redirect('/admin/jobs');
    }

    public function applications(): void
    {
        $adminId = (int) auth_user()['id'];
        $status = trim((string) ($_GET['status'] ?? ''));
        $applications = (new Application())->allForAdmin($status);
        $unread = (new Notification())->countUnread($adminId);

        $this->render('admin/applications', [
            'pageTitle' => 'Semua Lamaran',
            'pageSubtitle' => 'Monitoring arus lamaran di seluruh platform',
            'activeMenu' => 'applications',
            'unreadNotifications' => $unread,
            'applications' => $applications,
            'statusFilter' => $status,
        ], 'dashboard');
    }

    public function categories(): void
    {
        $adminId = (int) auth_user()['id'];
        $categories = (new Category())->allWithCounts();
        $unread = (new Notification())->countUnread($adminId);

        $this->render('admin/categories', [
            'pageTitle' => 'Kelola Kategori Pekerjaan',
            'pageSubtitle' => 'Tambah, ubah, atau nonaktifkan kategori lowongan',
            'activeMenu' => 'categories',
            'unreadNotifications' => $unread,
            'categories' => $categories,
        ], 'dashboard');
    }

    public function storeCategory(): void
    {
        $adminId = (int) auth_user()['id'];
        $name = trim((string) ($_POST['name'] ?? ''));
        $icon = trim((string) ($_POST['icon'] ?? 'bi-briefcase'));
        $description = trim((string) ($_POST['description'] ?? ''));
        $isActive = !empty($_POST['is_active']);

        $v = (new Validator())->required('name', $name, 'Nama kategori');
        if ($v->fails()) {
            $this->redirectWithErrors('/admin/categories', $v->errors());
        }

        $catId = (new Category())->create([
            'name' => $name,
            'icon' => $icon,
            'description' => $description,
            'is_active' => $isActive,
        ]);

        AuditLog::record($adminId, 'admin.category_created', 'category', $catId, ['name' => $name]);
        flash('success', 'Kategori "' . $name . '" berhasil ditambahkan.');
        $this->redirect('/admin/categories');
    }

    public function updateCategory(string $id): void
    {
        $adminId = (int) auth_user()['id'];
        $catId = (int) $id;
        $name = trim((string) ($_POST['name'] ?? ''));
        $icon = trim((string) ($_POST['icon'] ?? 'bi-briefcase'));
        $description = trim((string) ($_POST['description'] ?? ''));
        $isActive = !empty($_POST['is_active']);

        $v = (new Validator())->required('name', $name, 'Nama kategori');
        if ($v->fails()) {
            $this->redirectWithErrors('/admin/categories', $v->errors());
        }

        (new Category())->update($catId, [
            'name' => $name,
            'icon' => $icon,
            'description' => $description,
            'is_active' => $isActive,
        ]);

        AuditLog::record($adminId, 'admin.category_updated', 'category', $catId, ['name' => $name]);
        flash('success', 'Kategori berhasil diperbarui.');
        $this->redirect('/admin/categories');
    }

    public function deleteCategory(string $id): void
    {
        $adminId = (int) auth_user()['id'];
        $catId = (int) $id;
        $catModel = new Category();
        if ($catModel->countJobsUsing($catId) > 0) {
            flash('error', 'Kategori masih digunakan oleh lowongan aktif/arsip. Nonaktifkan saja alih-alih menghapus.');
            $this->redirect('/admin/categories');
        }

        $catModel->delete($catId);
        AuditLog::record($adminId, 'admin.category_deleted', 'category', $catId);
        flash('success', 'Kategori berhasil dihapus.');
        $this->redirect('/admin/categories');
    }

    public function notifications(): void
    {
        $adminId = (int) auth_user()['id'];
        $notifModel = new Notification();
        $recent = $notifModel->recentAll(40);
        $unread = $notifModel->countUnread($adminId);

        $this->render('admin/notifications', [
            'pageTitle' => 'Kelola Notifikasi Platform',
            'pageSubtitle' => 'Kirim pengumuman ke mahasiswa, perusahaan, atau semua pengguna',
            'activeMenu' => 'notifications_admin',
            'unreadNotifications' => $unread,
            'recentNotifications' => $recent,
        ], 'dashboard');
    }

    public function sendNotification(): void
    {
        $adminId = (int) auth_user()['id'];
        $targetRole = trim((string) ($_POST['target_role'] ?? 'all'));
        $title = trim((string) ($_POST['title'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));

        $v = (new Validator())
            ->required('title', $title, 'Judul notifikasi')
            ->required('message', $message, 'Isi pesan')
            ->inArray('target_role', $targetRole, ['all', 'student', 'company'], 'Target penerima');

        if ($v->fails()) {
            $this->redirectWithErrors('/admin/notifications', $v->errors(), $_POST);
        }

        $userIds = (new User())->listActiveIds($targetRole === 'all' ? null : $targetRole);
        $notifModel = new Notification();
        foreach ($userIds as $uid) {
            $notifModel->create($uid, $title, $message, 'system', '/notifications');
        }

        AuditLog::record($adminId, 'admin.notification_broadcast', 'notification', null, [
            'target_role' => $targetRole,
            'recipient_count' => count($userIds),
            'title' => $title,
        ]);

        flash('success', 'Notifikasi berhasil dikirim ke ' . count($userIds) . ' pengguna.');
        $this->redirect('/admin/notifications');
    }

    public function auditLogs(): void
    {
        $adminId = (int) auth_user()['id'];
        $actionFilter = trim((string) ($_GET['action'] ?? ''));
        $logs = (new AuditLog())->recent(100, $actionFilter);
        $unread = (new Notification())->countUnread($adminId);

        $this->render('admin/audit_logs', [
            'pageTitle' => 'Audit Log Aktivitas Admin & Sistem',
            'pageSubtitle' => 'Rekam jejak tindakan penting keamanan dan administrasi',
            'activeMenu' => 'audit_logs',
            'unreadNotifications' => $unread,
            'logs' => $logs,
            'actionFilter' => $actionFilter,
        ], 'dashboard');
    }
}
