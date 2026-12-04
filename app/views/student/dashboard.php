<?php
$stats = $stats ?? ['total' => 0, 'pending' => 0, 'reviewed' => 0, 'accepted' => 0, 'saved' => 0];
$profile = $profile ?? [];
$recentApplications = $recentApplications ?? [];
$recommendations = $recommendations ?? [];
$skills = json_decode((string) ($profile['skills'] ?? '[]'), true) ?: [];
$schedules = json_decode((string) ($profile['available_schedule'] ?? '[]'), true) ?: [];
$profileReady = !empty($profile['cv_path']) && $skills !== [] && $schedules !== [];
?>

<?php if (!$profileReady): ?>
    <div class="p-3 rounded-3 border border-primary border-opacity-25 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3" style="background: var(--ks-light-blue);">
        <div>
            <div class="fw-bold text-navy"><i class="bi bi-sliders text-primary me-1"></i> Optimalkan Pencocokan Jadwal &amp; Peluang Diterima</div>
            <div class="small text-muted-ks">Lengkapi keterampilan, jadwal kuliah tersedia, dan unggah CV PDF agar rekomendasi lowongan tampil akurat.</div>
        </div>
        <a href="<?= e(url('/student/profile')) ?>" class="btn btn-sm btn-ks-primary flex-shrink-0">Lengkapi Profil Sekarang</a>
    </div>
<?php endif; ?>

<!-- KPI Strip -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl">
        <div class="ks-kpi-card">
            <div class="small text-muted-ks mb-1">Total Lamaran</div>
            <div class="ks-kpi-value"><?= (int) $stats['total'] ?></div>
        </div>
    </div>
    <div class="col-6 col-xl">
        <div class="ks-kpi-card">
            <div class="small text-muted-ks mb-1">Pending</div>
            <div class="ks-kpi-value text-warning"><?= (int) $stats['pending'] ?></div>
        </div>
    </div>
    <div class="col-6 col-xl">
        <div class="ks-kpi-card">
            <div class="small text-muted-ks mb-1">Reviewed</div>
            <div class="ks-kpi-value text-primary"><?= (int) $stats['reviewed'] ?></div>
        </div>
    </div>
    <div class="col-6 col-xl">
        <div class="ks-kpi-card">
            <div class="small text-muted-ks mb-1">Accepted</div>
            <div class="ks-kpi-value text-success"><?= (int) $stats['accepted'] ?></div>
        </div>
    </div>
    <div class="col-12 col-xl">
        <div class="ks-kpi-card">
            <div class="small text-muted-ks mb-1">Lowongan Favorit</div>
            <div class="ks-kpi-value"><?= (int) $stats['saved'] ?></div>
        </div>
    </div>
</div>

<!-- Asymmetric Two-Column Workspace -->
<div class="row g-4">
    <div class="col-lg-7">
        <div class="ks-surface-padded h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-stars text-primary me-1"></i> Rekomendasi Pekerjaan Untukmu</h2>
                    <div class="small text-muted-ks">Berdasarkan pencocokan aturan kategori, skill, lokasi, tipe, dan jadwal</div>
                </div>
                <a href="<?= e(url('/jobs')) ?>" class="small fw-semibold">Cari lainnya</a>
            </div>

            <?php if ($recommendations === []): ?>
                <div class="p-4 text-center bg-light rounded-3 border">
                    <div class="fw-semibold mb-1">Belum ada skor kecocokan yang terbentuk</div>
                    <p class="small text-muted-ks mb-3">Isi kategori minat, keterampilan, kota, dan jadwal tersedia di profil untuk mengaktifkan rekomendasi.</p>
                    <a href="<?= e(url('/student/profile')) ?>" class="btn btn-sm btn-ks-primary">Atur Preferensi</a>
                </div>
            <?php else: ?>
                <div class="d-grid gap-3">
                    <?php foreach ($recommendations as $rec): ?>
                        <div class="p-3 rounded-3 border bg-white">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <div>
                                    <a href="<?= e(url('/jobs/' . (int) $rec['id'])) ?>" class="fw-bold text-dark"><?= e($rec['title']) ?></a>
                                    <div class="small text-muted-ks">
                                        <?= e($rec['company_name']) ?> &bull; <?= e($rec['location']) ?> &bull; <?= e(job_type_label((string) $rec['job_type'])) ?>
                                    </div>
                                </div>
                                <span class="ks-badge ks-badge-blue flex-shrink-0"><?= (int) $rec['match_score'] ?>% Cocok</span>
                            </div>
                            <div class="progress mb-2" style="height: 6px;">
                                <div class="progress-bar bg-primary" style="width: <?= (int) $rec['match_score'] ?>%;"></div>
                            </div>
                            <div class="small text-muted-ks mb-2">
                                <strong>Alasan:</strong> <?= e(implode(' • ', $rec['match_reasons'])) ?>
                            </div>
                            <div class="d-flex justify-content-between align-items-center small">
                                <span class="text-dark fw-medium"><i class="bi bi-calendar2-check text-primary me-1"></i><?= e($rec['schedule_summary']) ?></span>
                                <a href="<?= e(url('/jobs/' . (int) $rec['id'])) ?>" class="fw-semibold">Lihat Lowongan &rarr;</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-5 d-grid gap-4 align-content-start">
        <div class="ks-surface-padded">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Ringkasan Profil Mahasiswa</h2>
                <a href="<?= e(url('/student/profile')) ?>" class="small">Ubah</a>
            </div>
            <div class="small d-grid gap-2">
                <div><span class="text-muted-ks">Kampus:</span> <strong><?= e($profile['university'] ?: '-') ?></strong></div>
                <div><span class="text-muted-ks">Prodi / Sem:</span> <strong><?= e(($profile['major'] ?: '-') . ' (Sem. ' . (int) ($profile['semester'] ?? 1) . ')') ?></strong></div>
                <div><span class="text-muted-ks">Lokasi:</span> <strong><?= e($profile['location'] ?: 'Belum diisi') ?></strong></div>
                <div><span class="text-muted-ks">Jadwal:</span> <strong><?= $schedules !== [] ? e(implode(', ', $schedules)) : 'Belum diatur' ?></strong></div>
                <div>
                    <span class="text-muted-ks">CV PDF:</span>
                    <?php if (!empty($profile['cv_path'])): ?>
                        <a href="<?= e(url('/student/cv/download')) ?>" target="_blank" class="fw-semibold"><i class="bi bi-file-earmark-pdf text-danger"></i> <?= e($profile['cv_original_name']) ?></a>
                    <?php else: ?>
                        <span class="text-danger fw-semibold">Belum diunggah</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="ks-surface-padded">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Riwayat Lamaran Terbaru</h2>
                <a href="<?= e(url('/student/applications')) ?>" class="small">Semua</a>
            </div>
            <?php if ($recentApplications === []): ?>
                <div class="small text-muted-ks">Kamu belum mengirim lamaran pekerjaan.</div>
            <?php else: ?>
                <div class="d-grid gap-2">
                    <?php foreach ($recentApplications as $app): ?>
                        <div class="p-2 px-3 rounded-3 border bg-light d-flex justify-content-between align-items-center gap-2">
                            <div class="text-truncate">
                                <div class="fw-semibold small text-truncate"><?= e($app['job_title']) ?></div>
                                <div class="small text-muted-ks text-truncate"><?= e($app['company_name']) ?></div>
                            </div>
                            <span class="ks-badge <?= status_badge_class((string) $app['status']) ?> flex-shrink-0">
                                <?= e(status_label_id((string) $app['status'])) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
