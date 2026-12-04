<?php $jobs = $jobs ?? []; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="small text-muted-ks">Total <strong><?= count($jobs) ?></strong> lowongan terdaftar.</div>
    <a href="<?= e(url('/company/jobs/create')) ?>" class="btn btn-sm btn-ks-primary">
        <i class="bi bi-plus-circle me-1"></i> Pasang Lowongan Baru
    </a>
</div>

<?php if ($jobs === []): ?>
    <div class="ks-surface-padded text-center py-5">
        <i class="bi bi-briefcase fs-1 text-muted-ks d-block mb-2"></i>
        <h2 class="h6 fw-bold">Belum ada lowongan dipasang</h2>
        <p class="small text-muted-ks mb-3">Mulai pasang lowongan part-time, magang, atau freelance untuk menjangkau mahasiswa.</p>
        <a href="<?= e(url('/company/jobs/create')) ?>" class="btn btn-sm btn-ks-primary">Pasang Lowongan Pertama</a>
    </div>
<?php else: ?>
    <div class="ks-table-wrap">
        <div class="table-responsive">
            <table class="table ks-table">
                <thead>
                    <tr>
                        <th>Judul &amp; Kategori</th>
                        <th>Jadwal &amp; Tipe</th>
                        <th>Pelamar</th>
                        <th>Batas Waktu</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($jobs as $job): ?>
                        <tr>
                            <td>
                                <a href="<?= e(url('/jobs/' . (int) $job['id'])) ?>" class="fw-bold text-dark d-block" target="_blank"><?= e($job['title']) ?></a>
                                <span class="small text-muted-ks"><?= e($job['category_name']) ?> &bull; <?= e($job['location']) ?></span>
                            </td>
                            <td class="small">
                                <span class="ks-badge ks-badge-blue mb-1"><?= e(job_type_label((string) $job['job_type'])) ?></span>
                                <div class="text-muted-ks"><?= e($job['schedule_summary']) ?></div>
                            </td>
                            <td>
                                <a href="<?= e(url('/company/applicants?job_id=' . (int) $job['id'])) ?>" class="fw-bold">
                                    <?= (int) $job['applicant_count'] ?> pelamar
                                </a>
                            </td>
                            <td class="small text-muted-ks"><?= !empty($job['deadline']) ? e(date('d M Y', strtotime((string) $job['deadline']))) : '-' ?></td>
                            <td>
                                <span class="ks-badge <?= status_badge_class((string) $job['status']) ?>"><?= e(status_label_id((string) $job['status'])) ?></span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?= e(url('/company/jobs/' . (int) $job['id'] . '/edit')) ?>" class="btn btn-sm btn-ks-outline">Edit</a>
                                    <?php if ($job['status'] !== 'suspended'): ?>
                                        <form action="<?= e(url('/company/jobs/' . (int) $job['id'] . '/toggle-status')) ?>" method="POST">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                                <?= $job['status'] === 'active' ? 'Tutup' : 'Aktifkan' ?>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <form action="<?= e(url('/company/jobs/' . (int) $job['id'] . '/delete')) ?>" method="POST">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm="Hapus lowongan ini beserta semua lamarannya?">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
