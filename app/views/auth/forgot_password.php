<?php
$hideFooter = true;
$hideMainFlash = true;
$mailEnabled = (bool) ($mailEnabled ?? false);
?>
<div class="ks-auth-shell">
    <div class="ks-auth-aside">
        <div>
            <div class="badge bg-white bg-opacity-10 text-info px-3 py-2 mb-4">Pemulihan Akun</div>
            <h1 class="fw-bold display-6 mb-3">Reset Kata Sandi dengan Aman.</h1>
            <p class="text-light opacity-75" style="max-width: 420px;">
                Tautan reset kata sandi menggunakan token acak sekali pakai yang di-hash di database dan kedaluwarsa otomatis dalam 60 menit.
            </p>
        </div>
        <div class="small text-light opacity-75">
            <a href="<?= e(url('/login')) ?>" class="text-white text-decoration-underline">Kembali ke halaman Login</a>
        </div>
    </div>

    <div class="ks-auth-form-pane">
        <div class="ks-auth-box">
            <h2 class="h4 fw-bold mb-1">Lupa Kata Sandi</h2>
            <p class="small text-muted-ks mb-3">Masukkan alamat email akunmu untuk memulai proses pemulihan.</p>

            <?php require ks_base_path('app/views/partials/flash.php'); ?>

            <?php if (!$mailEnabled): ?>
                <div class="alert alert-warning small">
                    <i class="bi bi-envelope-exclamation me-1"></i>
                    Layanan pengiriman email belum dikonfigurasi pada server ini (<code>MAIL_ENABLED=false</code>).
                    Jika kamu lupa kata sandi di lingkungan produksi tanpa SMTP, hubungi Administrator sistem.
                </div>
            <?php else: ?>
                <form action="<?= e(url('/forgot-password')) ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="email">Email Terdaftar</label>
                        <input type="email" id="email" name="email" class="form-control" required placeholder="nama@email.com">
                    </div>
                    <button type="submit" class="btn btn-ks-primary w-100 py-2">Kirim Tautan Reset</button>
                </form>
            <?php endif; ?>

            <div class="mt-3 text-center small">
                <a href="<?= e(url('/login')) ?>">Kembali ke Login</a>
            </div>
        </div>
    </div>
</div>
