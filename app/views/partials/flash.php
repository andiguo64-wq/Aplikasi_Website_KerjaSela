<?php
$success = flash('success');
$error = flash('error');
$info = flash('info');
$errors = flash('errors');
?>
<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" data-auto-dismiss="true">
        <i class="bi bi-check-circle-fill me-2"></i><?= e($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= e($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<?php if ($info): ?>
    <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm" role="alert" data-auto-dismiss="true">
        <i class="bi bi-info-circle-fill me-2"></i><?= e($info) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<?php if (is_array($errors) && $errors !== []): ?>
    <div class="alert alert-danger border-0 shadow-sm" role="alert">
        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle-fill me-2"></i>Periksa kembali isian berikut:</div>
        <ul class="mb-0 small ps-3">
            <?php foreach ($errors as $msg): ?>
                <li><?= e($msg) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
