<?php
$code = $errorCode ?? 500;
$message = $errorMessage ?? 'Terjadi kesalahan pada aplikasi.';
$brand = ks_config('branding');
$appName = $brand['app_name'] ?? 'KerjaSela';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e((string) $code) ?> — <?= e($appName) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/app.css')) ?>" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-4">
    <div class="ks-surface-padded text-center" style="max-width: 480px;">
        <div class="ks-eyebrow mb-3">Kode Status <?= e((string) $code) ?></div>
        <h1 class="ks-heading-lg mb-2"><?= e($code === 404 ? 'Halaman Tidak Ditemukan' : 'Permintaan Tidak Dapat Diproses') ?></h1>
        <p class="text-muted-ks mb-4"><?= e($message) ?></p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="<?= e(url('/')) ?>" class="btn btn-ks-primary">Kembali ke Beranda</a>
            <a href="<?= e(url('/jobs')) ?>" class="btn btn-ks-outline">Cari Lowongan</a>
            <?php if (ks_config('app', 'env', 'local') !== 'production' && (int) $code === 500): ?>
                <a href="<?= e(url('/preview')) ?>" class="btn btn-ks-navy">Pratinjau Desain UI</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
