<?php $hideFooter = true; $hideMainFlash = true; ?>
<div class="ks-auth-shell">
    <div class="ks-auth-aside">
        <div>
            <div class="badge bg-white bg-opacity-10 text-info px-3 py-2 mb-4">Registrasi Mahasiswa</div>
            <h1 class="fw-bold display-6 mb-3">Kerja Paruh Waktu Tanpa Ganggu Jadwal Kuliah.</h1>
            <p class="text-light opacity-75" style="max-width: 420px;">
                Buat profil mahasiswa, atur hari dan shift yang tersedia, unggah CV PDF, dan lamar lowongan fleksibel dari perusahaan tepercaya.
            </p>
        </div>
        <div class="small text-light opacity-75">
            Sudah punya akun? <a href="<?= e(url('/login')) ?>" class="text-white fw-bold text-decoration-underline">Masuk di sini</a>
        </div>
    </div>

    <div class="ks-auth-form-pane">
        <div class="ks-auth-box">
            <div class="mb-3">
                <h2 class="h4 fw-bold mb-1">Daftar Akun Mahasiswa</h2>
                <p class="small text-muted-ks mb-0">Ingin merekrut mahasiswa? <a href="<?= e(url('/register/company')) ?>">Daftar sebagai Perusahaan / UMKM</a></p>
            </div>

            <?php require ks_base_path('app/views/partials/flash.php'); ?>

            <form action="<?= e(url('/register/student')) ?>" method="POST">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="name">Nama Lengkap *</label>
                    <input type="text" id="name" name="name" class="form-control" value="<?= e(old('name')) ?>" required placeholder="Contoh: Raka Pratama">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">Email Aktif *</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?= e(old('email')) ?>" required placeholder="nama@kampus.ac.id">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-sm-7">
                        <label class="form-label" for="university">Universitas *</label>
                        <input type="text" id="university" name="university" class="form-control" value="<?= e(old('university')) ?>" required placeholder="Nama Perguruan Tinggi">
                    </div>
                    <div class="col-sm-5">
                        <label class="form-label" for="semester">Semester *</label>
                        <input type="number" id="semester" name="semester" min="1" max="14" class="form-control" value="<?= e(old('semester', '4')) ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="major">Program Studi *</label>
                    <input type="text" id="major" name="major" class="form-control" value="<?= e(old('major')) ?>" required placeholder="Contoh: Teknik Informatika">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label" for="password">Kata Sandi *</label>
                        <input type="password" id="password" name="password" class="form-control" minlength="8" required placeholder="Min. 8 karakter">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="password_confirmation">Ulangi Sandi *</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" minlength="8" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-ks-primary w-100 py-2">Buat Akun Mahasiswa</button>
            </form>
        </div>
    </div>
</div>
