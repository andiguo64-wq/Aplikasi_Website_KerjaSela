<?php $savedJobs = $savedJobs ?? []; ?>
<?php if ($savedJobs === []): ?>
    <div class="ks-surface-padded text-center py-5">
        <i class="bi bi-bookmark fs-1 text-muted-ks d-block mb-2"></i>
        <h2 class="h6 fw-bold">Belum ada lowongan yang disimpan</h2>
        <p class="small text-muted-ks mb-3">Simpan lowongan yang menarik perhatianmu saat menjelajah agar mudah dibandingkan nanti.</p>
        <a href="<?= e(url('/jobs')) ?>" class="btn btn-sm btn-ks-primary">Jelajah Lowongan</a>
    </div>
<?php else: ?>
    <div class="d-grid gap-3">
        <?php foreach ($savedJobs as $job): ?>
            <div class="ks-job-item d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <a href="<?= e(url('/jobs/' . (int) $job['id'])) ?>" class="fw-bold text-dark"><?= e($job['title']) ?></a>
                        <span class="ks-badge ks-badge-blue"><?= e(job_type_label((string) $job['job_type'])) ?></span>
                        <span class="ks-badge <?= status_badge_class((string) $job['status']) ?>"><?= e(status_label_id((string) $job['status'])) ?></span>
                    </div>
                    <div class="small text-muted-ks">
                        <?= e($job['company_name']) ?> &bull; <?= e($job['location']) ?> &bull; <?= e($job['schedule_summary']) ?>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= e(url('/jobs/' . (int) $job['id'])) ?>" class="btn btn-sm btn-ks-primary">Detail &amp; Lamar</a>
                    <form action="<?= e(url('/student/saved-jobs/toggle')) ?>" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="job_id" value="<?= (int) $job['id'] ?>">
                        <input type="hidden" name="redirect_to" value="/student/saved-jobs">
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus dari favorit">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
