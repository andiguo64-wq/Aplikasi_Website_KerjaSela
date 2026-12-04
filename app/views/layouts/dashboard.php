<?php
$brand = ks_config('branding');
$appName = $brand['app_name'] ?? 'KerjaSela';
$colors = $brand['colors'] ?? [];
$logoPath = !empty($brand['logo_path']) ? asset('images/' . $brand['logo_path']) : asset('images/logo-kerjasela.svg');
$user = $previewUser ?? auth_user();
$role = $user['role'] ?? 'student';
$activeMenu = $activeMenu ?? '';
$fullTitle = isset($pageTitle) && $pageTitle !== '' ? $pageTitle . ' — ' . $appName : 'Dashboard — ' . $appName;
$unreadNotifications = (int) ($unreadNotifications ?? 0);

$menus = match ($role) {
    'student' => [
        ['section' => 'Ruang Mahasiswa'],
        ['key' => 'dashboard', 'label' => 'Ringkasan', 'icon' => 'bi-grid-1x2', 'href' => url('/student/dashboard')],
        ['key' => 'jobs', 'label' => 'Cari Lowongan', 'icon' => 'bi-search', 'href' => url('/jobs')],
        ['key' => 'saved', 'label' => 'Lowongan Disimpan', 'icon' => 'bi-bookmark', 'href' => url('/student/saved-jobs')],
        ['key' => 'applications', 'label' => 'Riwayat Lamaran', 'icon' => 'bi-send-check', 'href' => url('/student/applications')],
        ['section' => 'Akun & Preferensi'],
        ['key' => 'profile', 'label' => 'Profil & Jadwal CV', 'icon' => 'bi-person-badge', 'href' => url('/student/profile')],
        ['key' => 'notifications', 'label' => 'Notifikasi', 'icon' => 'bi-bell', 'href' => url('/notifications'), 'badge' => $unreadNotifications],
    ],
    'company' => [
        ['section' => 'Portal Perusahaan'],
        ['key' => 'dashboard', 'label' => 'Ringkasan Rekrutmen', 'icon' => 'bi-grid-1x2', 'href' => url('/company/dashboard')],
        ['key' => 'jobs', 'label' => 'Kelola Lowongan', 'icon' => 'bi-briefcase', 'href' => url('/company/jobs')],
        ['key' => 'job_create', 'label' => 'Pasang Lowongan', 'icon' => 'bi-plus-circle', 'href' => url('/company/jobs/create')],
        ['key' => 'applicants', 'label' => 'Daftar Pelamar', 'icon' => 'bi-people', 'href' => url('/company/applicants')],
        ['section' => 'Profil & Kredibilitas'],
        ['key' => 'profile', 'label' => 'Profil & Verifikasi', 'icon' => 'bi-building-check', 'href' => url('/company/profile')],
        ['key' => 'notifications', 'label' => 'Notifikasi', 'icon' => 'bi-bell', 'href' => url('/notifications'), 'badge' => $unreadNotifications],
    ],
    'admin' => [
        ['section' => 'Administrasi'],
        ['key' => 'dashboard', 'label' => 'Dashboard Admin', 'icon' => 'bi-speedometer2', 'href' => url('/admin/dashboard')],
        ['key' => 'verifications', 'label' => 'Verifikasi Perusahaan', 'icon' => 'bi-patch-check', 'href' => url('/admin/verifications')],
        ['key' => 'users', 'label' => 'Pengguna & Akun', 'icon' => 'bi-people', 'href' => url('/admin/users')],
        ['key' => 'jobs', 'label' => 'Kelola Lowongan', 'icon' => 'bi-briefcase', 'href' => url('/admin/jobs')],
        ['key' => 'applications', 'label' => 'Semua Lamaran', 'icon' => 'bi-file-earmark-text', 'href' => url('/admin/applications')],
        ['key' => 'categories', 'label' => 'Kategori Kerja', 'icon' => 'bi-tags', 'href' => url('/admin/categories')],
        ['section' => 'Sistem & Keamanan'],
        ['key' => 'notifications_admin', 'label' => 'Kirim Notifikasi', 'icon' => 'bi-megaphone', 'href' => url('/admin/notifications')],
        ['key' => 'audit_logs', 'label' => 'Audit Log Aktivitas', 'icon' => 'bi-shield-check', 'href' => url('/admin/audit-logs')],
    ],
    default => [],
};
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($fullTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/app.css')) ?>" rel="stylesheet">
    <style>
        :root {
            --ks-navy: <?= e($colors['navy'] ?? '#14213D') ?>;
            --ks-primary: <?= e($colors['primary'] ?? '#2563EB') ?>;
            --ks-light-blue: <?= e($colors['light_blue'] ?? '#EFF6FF') ?>;
            --ks-bg: <?= e($colors['background'] ?? '#F8FAFC') ?>;
            --ks-surface: <?= e($colors['surface'] ?? '#FFFFFF') ?>;
            --ks-text: <?= e($colors['text_main'] ?? '#172033') ?>;
            --ks-text-muted: <?= e($colors['text_secondary'] ?? '#64748B') ?>;
        }
    </style>
</head>
<body>
    <div id="ksSidebarBackdrop" class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-none" style="z-index: 1040;"></div>

    <div class="ks-dash-wrapper">
        <aside id="ksDashboardSidebar" class="ks-sidebar">
            <a href="<?= e(url('/')) ?>" class="ks-sidebar-brand text-decoration-none">
                <img src="<?= e($logoPath) ?>" alt="<?= e($appName) ?>" width="30" height="30">
                <span><?= e($appName) ?></span>
            </a>

            <nav class="ks-sidebar-nav">
                <?php foreach ($menus as $item): ?>
                    <?php if (isset($item['section'])): ?>
                        <div class="ks-sidebar-section"><?= e($item['section']) ?></div>
                    <?php else: ?>
                        <a href="<?= e($item['href']) ?>" class="ks-sidebar-link <?= $activeMenu === $item['key'] ? 'active' : '' ?>">
                            <span class="d-inline-flex align-items-center gap-2">
                                <i class="bi <?= e($item['icon']) ?>"></i>
                                <span><?= e($item['label']) ?></span>
                            </span>
                            <?php if (!empty($item['badge'])): ?>
                                <span class="badge rounded-pill bg-danger"><?= (int) $item['badge'] ?></span>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>

            <div class="p-3 border-top border-secondary border-opacity-25">
                <div class="small text-white fw-semibold text-truncate"><?= e($user['name'] ?? '') ?></div>
                <div class="small text-secondary text-truncate mb-2"><?= e($user['email'] ?? '') ?></div>
                <form action="<?= e(url('/logout')) ?>" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-outline-light w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="ks-dash-main">
            <header class="ks-dash-topbar">
                <div class="d-flex align-items-center gap-2">
                    <button id="ksSidebarToggle" class="btn btn-sm btn-outline-secondary d-lg-none" type="button" aria-label="Menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <h1 class="h6 mb-0 fw-bold text-dark"><?= e($pageTitle ?? 'Dashboard') ?></h1>
                        <?php if (!empty($pageSubtitle)): ?>
                            <div class="small text-muted-ks"><?= e($pageSubtitle) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="<?= e(url('/jobs')) ?>" class="btn btn-sm btn-ks-outline d-none d-sm-inline-flex align-items-center gap-1">
                        <i class="bi bi-search"></i> Jelajah Lowongan
                    </a>
                    <a href="<?= e(url('/notifications')) ?>" class="btn btn-sm btn-light border position-relative" aria-label="Notifikasi">
                        <i class="bi bi-bell"></i>
                        <?php if ($unreadNotifications > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                                <?= $unreadNotifications ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </div>
            </header>

            <div class="ks-dash-content">
                <?php require ks_base_path('app/views/partials/flash.php'); ?>
                <?= $content ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
