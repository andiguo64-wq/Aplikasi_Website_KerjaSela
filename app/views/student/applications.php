<?php $applications = $applications ?? []; ?>
<?php if ($applications === []): ?>
    <div class="ks-surface-padded text-center py-5">
        <i class="bi bi-send fs-1 text-muted-ks d-block mb-2"></i>
        <h2 class="h6 fw-bold">Belum ada riwayat lamaran</h2>
        <p class="small text-muted-ks mb-3">Cari pekerjaan part-time, magang, atau freelance yang cocok dengan jadwal kuliahmu.</p>
        <a href="<?= e(url('/jobs')) ?>" class="btn btn-sm btn-ks-primary">Cari Lowongan</a>
    </div>
<?php else: ?>
    <div class="ks-table-wrap">
        <div class="table-responsive">
            <table class="table ks-table">
                <thead>
                    <tr>
                        <th>Posisi &amp; Perusahaan</th>
                        <th>Jadwal &amp; Lokasi</th>
                        <th>CV Terlampir</th>
                        <th>Tanggal Lamar</th>
                        <th>Status</th>
                        <th>Catatan Perusahaan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($applications as $app): ?>
                        <tr>
                            <td>
                                <a href="<?= e(url('/jobs/' . (int) $app['job_id'])) ?>" class="fw-bold text-dark d-block"><?= e($app['job_title']) ?></a>
                                <span class="small text-muted-ks"><?= e($app['company_name']) ?> &bull; <?= e(job_type_label((string) $app['job_type'])) ?></span>
                            </td>
                            <td class="small">
                                <div><?= e($app['schedule_summary']) ?></div>
                                <div class="text-muted-ks"><?= e($app['location']) ?></div>
                            </td>
                            <td class="small">
                                <span class="text-muted-ks"><i class="bi bi-file-earmark-pdf text-danger me-1"></i><?= e($app['cv_snapshot_name']) ?></span>
                            </td>
                            <td class="small text-muted-ks"><?= e(date('d M Y H:i', strtotime((string) $app['created_at']))) ?></td>
                            <td>
                                <span class="ks-badge <?= status_badge_class((string) $app['status']) ?>"><?= e(status_label_id((string) $app['status'])) ?></span>
                            </td>
                            <td class="small text-muted-ks"><?= e($app['company_note'] ?: '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
