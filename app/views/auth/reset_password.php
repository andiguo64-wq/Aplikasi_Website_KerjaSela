<?php $hideFooter = true; $hideMainFlash = true; ?>
<div class="ks-auth-shell">
    <div class="ks-auth-aside">
        <div>
            <div class="badge bg-white bg-opacity-10 text-info px-3 py-2 mb-4">Pemulihan Akun</div>
            <h1 class="fw-bold display-6 mb-3">Buat Kata Sandi Baru.</h1>
            <p class="text-light opacity-75">Gunakan kombinasi huruf, angka, dan simbol minimal 8 karakter.</p>
        </div>
        <div class="small text-light opacity-75">KerjaSela Security</div>
    </div>

    <div class="ks-auth-form-pane">
        <div class="ks-auth-box">
            <h2 class="h4 fw-bold mb-3">Atur Ulang Kata Sandi</h2>

            <?php require ks_base_path('app/views/partials/flash.php'); ?>

            <form action="<?= e(url('/reset-password')) ?>" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="token" value="<?= e($token ?? '') ?>">
                <div class="mb-3">
                    <label class="form-label" for="password">Kata Sandi Baru</label>
                    <input type="password" id="password" name="password" class="form-control" minlength="8" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" minlength="8" required>
                </div>
                <button type="submit" class="btn btn-ks-primary w-100 py-2">Simpan Kata Sandi Baru</button>
            </form>
        </div>
    </div>
</div>
