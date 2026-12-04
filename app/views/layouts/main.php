<?php
$brand = ks_config('branding');
$appName = $brand['app_name'] ?? 'KerjaSela';
$tagline = $brand['tagline'] ?? 'Temukan Kerja, Sesuai Jadwalmu';
$colors = $brand['colors'] ?? [];
$metaDesc = $brand['site']['meta_description'] ?? '';
$fullTitle = isset($pageTitle) && $pageTitle !== '' ? $pageTitle . ' — ' . $appName : $appName . ' — ' . $tagline;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($metaDesc) ?>">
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
    <?php require ks_base_path('app/views/partials/navbar.php'); ?>

    <main>
        <?php if (empty($hideMainFlash)): ?>
            <div class="container pt-3">
                <?php require ks_base_path('app/views/partials/flash.php'); ?>
            </div>
        <?php endif; ?>
        <?= $content ?>
    </main>

    <?php if (empty($hideFooter)): ?>
        <?php require ks_base_path('app/views/partials/footer.php'); ?>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
