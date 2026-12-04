<?php $hideFooter = true; $hideMainFlash = true; ?>
<div class="ks-auth-shell">
    <div class="ks-auth-aside">
        <div>
            <div class="badge bg-white bg-opacity-10 text-info px-3 py-2 mb-4">Registrasi Perusahaan &amp; UMKM</div>
            <h1 class="fw-bold display-6 mb-3">Rekrut Mahasiswa Terampil Sesuai Kebutuhan Shift Anda.</h1>
            <p class="text-light opacity-75" style="max-width: 420px;">
                Pasang lowongan part-time, magang, maupun proyek freelance, ajukan verifikasi perusahaan, dan kelola kandidat dalam satu portal terpadu.
            </p>
        </div>
        <div class="small text-light opacity-75">
            Sudah memiliki akun perusahaan? <a href="<?= e(url('/login')) ?>" class="text-white fw-bold text-decoration-underline">Masuk di sini</a>
        </div>
    </div>

    <div class="ks-auth-form-pane">
        <div class="ks-auth-box">
            <div class="mb-3">
                <h2 class="h4 fw-bold mb-1">Daftar Perusahaan / UMKM</h2>
                <p class="small text-muted-ks mb-0">Mencari kerja sebagai mahasiswa? <a href="<?= e(url('/register/student')) ?>">Daftar Mahasiswa</a></p>
            </div>

            <?php require ks_base_path('app/views/partials/flash.php'); ?>

            <form action="<?= e(url('/register/company')) ?>" method="POST">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="company_name">Nama Perusahaan / UMKM *</label>
                    <input type="text" id="company_name" name="company_name" class="form-control" value="<?= e(old('company_name')) ?>" required placeholder="Contoh: Kopi Sela Roastery">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label" for="name">Nama PIC / HR *</label>
                        <input type="text" id="name" name="name" class="form-control" value="<?= e(old('name')) ?>" required placeholder="Nama penanggung jawab">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="city">Kota *</label>
                        <input type="text" id="city" name="city" class="form-control" value="<?= e(old('city')) ?>" required placeholder="Jakarta / Bandung">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">Email Perusahaan *</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?= e(old('email')) ?>" required placeholder="hr@perusahaan.id">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="contact_phone">Nomor Telepon / WhatsApp *</label>
                    <input type="text" id="contact_phone" name="contact_phone" class="form-control" value="<?= e(old('contact_phone')) ?>" required placeholder="0812xxxxxxxx">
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
                <button type="submit" class="btn btn-ks-primary w-100 py-2">Daftar Sebagai Perusahaan</button>
            </form>
        </div>
    </div>
</div>
