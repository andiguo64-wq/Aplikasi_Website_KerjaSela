<section class="py-5">
    <div class="container">
        <div class="mb-4">
            <div class="ks-eyebrow mb-2">Mode Lokal &bull; Inspeksi Antarmuka</div>
            <h1 class="ks-heading-lg mb-1">Galeri Pratinjau Seluruh Halaman KerjaSela</h1>
            <p class="text-muted-ks mb-0">Periksa seluruh halaman publik, autentikasi, dan tiga desain dashboard secara langsung di browser.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="ks-surface-padded h-100">
                    <h2 class="h6 fw-bold mb-3"><i class="bi bi-globe text-primary me-1"></i> Halaman Publik</h2>
                    <div class="d-grid gap-2">
                        <a href="<?= e(url('/preview/home')) ?>" class="btn btn-ks-outline text-start">Landing Page</a>
                        <a href="<?= e(url('/preview/jobs')) ?>" class="btn btn-ks-outline text-start">Cari Lowongan &amp; Filter</a>
                        <a href="<?= e(url('/preview/job-detail')) ?>" class="btn btn-ks-outline text-start">Detail Lowongan</a>
                        <a href="<?= e(url('/about')) ?>" class="btn btn-ks-outline text-start">Tentang Kami</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="ks-surface-padded h-100">
                    <h2 class="h6 fw-bold mb-3"><i class="bi bi-shield-lock text-primary me-1"></i> Autentikasi</h2>
                    <div class="d-grid gap-2">
                        <a href="<?= e(url('/login')) ?>" class="btn btn-ks-outline text-start">Halaman Login</a>
                        <a href="<?= e(url('/register/student')) ?>" class="btn btn-ks-outline text-start">Registrasi Mahasiswa</a>
                        <a href="<?= e(url('/register/company')) ?>" class="btn btn-ks-outline text-start">Registrasi Perusahaan</a>
                        <a href="<?= e(url('/forgot-password')) ?>" class="btn btn-ks-outline text-start">Lupa Kata Sandi</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="ks-surface-padded h-100">
                    <h2 class="h6 fw-bold mb-3"><i class="bi bi-layout-sidebar text-primary me-1"></i> Tiga Desain Dashboard</h2>
                    <div class="d-grid gap-2">
                        <a href="<?= e(url('/preview/student')) ?>" class="btn btn-ks-primary text-start">Dashboard Mahasiswa</a>
                        <a href="<?= e(url('/preview/company')) ?>" class="btn btn-ks-navy text-start">Dashboard Perusahaan</a>
                        <a href="<?= e(url('/preview/admin')) ?>" class="btn btn-ks-outline text-start">Dashboard Administrator</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
