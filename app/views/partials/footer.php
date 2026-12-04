<?php
$brand = ks_config('branding');
$appName = $brand['app_name'] ?? 'KerjaSela';
$tagline = $brand['tagline'] ?? 'Temukan Kerja, Sesuai Jadwalmu';
$contact = $brand['contact'] ?? [];
?>
<footer class="ks-footer mt-5">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 text-white fw-bold fs-5 mb-2">
                    <img src="<?= e(asset('images/logo-kerjasela.svg')) ?>" alt="<?= e($appName) ?>" width="30" height="30">
                    <span><?= e($appName) ?></span>
                </div>
                <p class="small mb-3"><?= e($tagline) ?>. Platform pencarian kerja part-time, magang, dan freelance yang transparan untuk jadwal kuliah mahasiswa.</p>
                <div class="small text-secondary">
                    <div><i class="bi bi-envelope me-2"></i><?= e($contact['email'] ?? 'halo@kerjasela.id') ?></div>
                    <div class="mt-1"><i class="bi bi-geo-alt me-2"></i><?= e($contact['address'] ?? 'Indonesia') ?></div>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="text-white fw-semibold small text-uppercase mb-3">Platform</div>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="<?= e(url('/')) ?>">Beranda</a></li>
                    <li><a href="<?= e(url('/jobs')) ?>">Cari Lowongan</a></li>
                    <li><a href="<?= e(url('/about')) ?>">Tentang Kami</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <div class="text-white fw-semibold small text-uppercase mb-3">Untuk Mahasiswa</div>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="<?= e(url('/register/student')) ?>">Daftar Mahasiswa</a></li>
                    <li><a href="<?= e(url('/jobs?job_type=part-time')) ?>">Kerja Part-Time</a></li>
                    <li><a href="<?= e(url('/jobs?job_type=internship')) ?>">Program Magang</a></li>
                    <li><a href="<?= e(url('/jobs?job_type=freelance')) ?>">Proyek Freelance</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <div class="text-white fw-semibold small text-uppercase mb-3">Untuk Perusahaan &amp; UMKM</div>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="<?= e(url('/register/company')) ?>">Daftar Perusahaan / UMKM</a></li>
                    <li><a href="<?= e(url('/login')) ?>">Portal Rekrutmen</a></li>
                    <li><a href="<?= e(url('/about#keunggulan')) ?>">Standar Verifikasi</a></li>
                </ul>
            </div>
        </div>
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center pt-3 small text-secondary gap-2">
            <div>&copy; <?= date('Y') ?> <?= e($appName) ?>. Seluruh hak cipta dilindungi.</div>
            <div>Dibangun khusus untuk talenta kampus &amp; UMKM Indonesia.</div>
        </div>
    </div>
</footer>
