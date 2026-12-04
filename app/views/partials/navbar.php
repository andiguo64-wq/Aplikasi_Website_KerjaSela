<?php
$brand = ks_config('branding');
$appName = $brand['app_name'] ?? 'KerjaSela';
$logoPath = !empty($brand['logo_path']) ? asset('images/' . $brand['logo_path']) : asset('images/logo-kerjasela.svg');
$user = auth_user();
$activeNav = $activeNav ?? '';
$dashboardHref = match ($user['role'] ?? '') {
    'student' => url('/student/dashboard'),
    'company' => url('/company/dashboard'),
    'admin' => url('/admin/dashboard'),
    default => url('/login'),
};
?>
<nav class="navbar navbar-expand-lg ks-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand ks-brand" href="<?= e(url('/')) ?>">
            <img src="<?= e($logoPath) ?>" alt="<?= e($appName) ?>">
            <span><?= e($appName) ?></span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#ksMainNavbar" aria-controls="ksMainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="ksMainNavbar">
            <ul class="navbar-nav me-auto ms-lg-4 mb-2 mb-lg-0 gap-1">
                <li class="nav-item">
                    <a class="nav-link ks-nav-link <?= $activeNav === 'home' ? 'active' : '' ?>" href="<?= e(url('/')) ?>">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link ks-nav-link <?= $activeNav === 'jobs' ? 'active' : '' ?>" href="<?= e(url('/jobs')) ?>">Cari Lowongan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link ks-nav-link <?= $activeNav === 'about' ? 'active' : '' ?>" href="<?= e(url('/about')) ?>">Tentang Kami</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <?php if ($user): ?>
                    <a href="<?= e($dashboardHref) ?>" class="btn btn-ks-outline">
                        <i class="bi bi-grid-1x2 me-1"></i> Dashboard
                    </a>
                    <form action="<?= e(url('/logout')) ?>" method="POST" class="d-inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-ks-navy">Keluar</button>
                    </form>
                <?php else: ?>
                    <a href="<?= e(url('/login')) ?>" class="btn btn-ks-outline">Login</a>
                    <a href="<?= e(url('/register/student')) ?>" class="btn btn-ks-primary">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
