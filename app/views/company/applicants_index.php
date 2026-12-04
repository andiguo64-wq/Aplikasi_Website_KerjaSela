<?php
$applicants = $applicants ?? [];
$jobs = $jobs ?? [];
$jobFilter = $jobFilter ?? null;
$statusFilter = $statusFilter ?? '';
?>
<form action="<?= e(url('/company/applicants')) ?>" method="GET" class="ks-surface-padded mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label" for="job_id">Filter Lowongan</label>
            <select id="job_id" name="job_id" class="form-select">
                <option value="">Semua Lowongan</option>
                <?php foreach ($jobs as $j): ?>
                    <option value="<?= (int) $j['id'] ?>" <?= (int) $jobFilter === (int) $j['id'] ? 'selected' : '' ?>><?= e($j['title']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="status">Filter Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua Status</option>
                <?php foreach (['pending', 'reviewed', 'accepted', 'rejected'] as $st): ?>
                    <option value="<?= e($st) ?>" <?= $statusFilter === $st ? 'selected' : '' ?>><?= e(status_label_id($st)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-ks-primary flex-grow-1">Saring</button>
            <a href="<?= e(url('/company/applicants')) ?>" class="btn btn-ks-outline">Reset</a>
        </div>
    </div>
</form>

<?php if ($applicants === []): ?>
    <div class="ks-surface-padded text-center py-5">
        <i class="bi bi-people fs-1 text-muted-ks d-block mb-2"></i>
        <div class="fw-bold">Belum ada pelamar ditemukan</div>
        <div class="small text-muted-ks">Kandidat yang melamar lowongan perusahaan Anda akan tampil di sini.</div>
    </div>
<?php else: ?>
    <div class="ks-table-wrap">
        <div class="table-responsive">
            <table class="table ks-table">
                <thead>
                    <tr>
                        <th>Nama Mahasiswa</th>
                        <th>Pendidikan</th>
                        <th>Lowongan Dilamar</th>
                        <th>Tanggal Masuk</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($applicants as $app): ?>
                        <tr>
                            <td>
                                <div class="fw-bold"><?= e($app['student_name']) ?></div>
                                <div class="small text-muted-ks"><?= e($app['student_email']) ?></div>
                            </td>
                            <td class="small">
                                <div><?= e($app['university'] ?: '-') ?></div>
                                <div class="text-muted-ks"><?= e(($app['major'] ?: '-') . ' • Sem. ' . (int) ($app['semester'] ?? 1)) ?></div>
                            </td>
                            <td class="small fw-medium"><?= e($app['job_title']) ?></td>
                            <td class="small text-muted-ks"><?= e(date('d M Y H:i', strtotime((string) $app['created_at']))) ?></td>
                            <td><span class="ks-badge <?= status_badge_class((string) $app['status']) ?>"><?= e(status_label_id((string) $app['status'])) ?></span></td>
                            <td class="text-end">
                                <a href="<?= e(url('/company/applicants/' . (int) $app['id'])) ?>" class="btn btn-sm btn-ks-primary">Detail &amp; CV</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
