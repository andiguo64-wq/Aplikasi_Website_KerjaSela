<?php $hideFooter = true; $hideMainFlash = true; ?>
<div class="ks-auth-shell">
    <div class="ks-auth-aside">
        <div>
            <div class="badge bg-white bg-opacity-10 text-info px-3 py-2 mb-4">Portal Kerja Mahasiswa</div>
            <h1 class="fw-bold display-6 mb-3">Temukan Kerja, Sesuai Jadwalmu.</h1>
            <p class="text-light opacity-75" style="max-width: 420px;">
                Masuk ke akun KerjaSela untuk mengelola jadwal kerja fleksibel, memantau lamaran, atau merekrut talenta kampus terbaik.
            </p>
        </div>
        <div class="p-3 rounded-3 bg-white bg-opacity-10 small">
            <div class="fw-semibold mb-1"><i class="bi bi-shield-check text-info me-1"></i> Akses Aman Berbasis Peran</div>
            <div class="text-light opacity-75">Akun Mahasiswa, Perusahaan/UMKM, dan Admin terisolasi dengan proteksi CSRF dan enkripsi kata sandi standar industri.</div>
        </div>
    </div>

    <div class="ks-auth-form-pane">
        <div class="ks-auth-box">
            <div class="mb-4">
                <h2 class="h4 fw-bold mb-1">Masuk ke KerjaSela</h2>
                <p class="small text-muted-ks mb-0">Belum punya akun? Pilih <a href="<?= e(url('/register/student')) ?>">Daftar Mahasiswa</a> atau <a href="<?= e(url('/register/company')) ?>">Daftar Perusahaan</a>.</p>
            </div>

            <?php require ks_base_path('app/views/partials/flash.php'); ?>

            <form action="<?= e(url('/login')) ?>" method="POST">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?= e(old('email')) ?>" required autocomplete="email" placeholder="nama@email.com">
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label class="form-label" for="password">Kata Sandi</label>
                        <a href="<?= e(url('/forgot-password')) ?>" class="small">Lupa kata sandi?</a>
                    </div>
                    <input type="password" id="password" name="password" class="form-control" required autocomplete="current-password" placeholder="Masukkan kata sandi">
                </div>

                <button type="submit" class="btn btn-ks-primary w-100 py-2">Masuk</button>
            </form>
        </div>
    </div>
</div>
