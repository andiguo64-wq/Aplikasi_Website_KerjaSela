<?php
$app = $application ?? [];
$skills = json_decode((string) ($app['skills'] ?? '[]'), true) ?: [];
$schedule = json_decode((string) ($app['available_schedule'] ?? '[]'), true) ?: [];
?>
<div class="mb-3">
    <a href="<?= e(url('/company/applicants')) ?>" class="small fw-semibold"><i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pelamar</a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="ks-surface-padded">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-1"><?= e($app['student_name']) ?></h2>
                    <div class="small text-muted-ks">
                        <?= e($app['student_email']) ?>
                        <?php if (!empty($app['student_phone'])): ?> &bull; <?= e($app['student_phone']) ?><?php endif; ?>
                    </div>
                </div>
                <span class="ks-badge <?= status_badge_class((string) $app['status']) ?>"><?= e(status_label_id((string) $app['status'])) ?></span>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <div class="p-3 rounded-3 bg-light border small">
                        <div class="text-muted-ks">Kampus &amp; Prodi</div>
                        <div class="fw-bold"><?= e($app['university'] ?: '-') ?></div>
                        <div><?= e(($app['major'] ?: '-') . ' (Semester ' . (int) ($app['semester'] ?? 1) . ')') ?></div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 rounded-3 bg-light border small">
                        <div class="text-muted-ks">Jadwal Tersedia &amp; Lokasi</div>
                        <div class="fw-bold"><?= $schedule !== [] ? e(implode(', ', $schedule)) : 'Belum diisi' ?></div>
                        <div><?= e($app['student_location'] ?: '-') ?></div>
                    </div>
                </div>
            </div>

            <?php if ($skills !== []): ?>
                <div class="mb-4">
                    <div class="small text-muted-ks fw-bold text-uppercase mb-2">Keterampilan</div>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($skills as $sk): ?>
                            <span class="ks-badge ks-badge-blue"><?= e($sk) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="mb-4">
                <div class="small text-muted-ks fw-bold text-uppercase mb-2">Surat Pengantar Pelamar</div>
                <div class="p-3 rounded-3 bg-light border" style="white-space: pre-line;"><?= e($app['cover_letter']) ?></div>
            </div>

            <div>
                <div class="small text-muted-ks fw-bold text-uppercase mb-2">Dokumen CV</div>
                <a href="<?= e(url('/company/applicants/' . (int) $app['id'] . '/cv')) ?>" target="_blank" class="btn btn-ks-outline">
                    <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> Buka CV PDF (<?= e($app['cv_snapshot_name']) ?>)
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="ks-surface-padded">
            <h2 class="h6 fw-bold mb-3">Perbarui Status Seleksi</h2>
            <form action="<?= e(url('/company/applicants/' . (int) $app['id'] . '/status')) ?>" method="POST">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="status">Status Lamaran</label>
                    <select id="status" name="status" class="form-select" required>
                        <?php foreach (['pending', 'reviewed', 'accepted', 'rejected'] as $st): ?>
                            <option value="<?= e($st) ?>" <?= $app['status'] === $st ? 'selected' : '' ?>><?= e(status_label_id($st)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="company_note">Catatan untuk Kandidat (Opsional)</label>
                    <textarea id="company_note" name="company_note" rows="4" class="form-control" placeholder="Contoh: Jadwal wawancara online Jumat pukul 15.00 WIB..."><?= e($app['company_note'] ?? '') ?></textarea>
                </div>
                <button type="submit" class="btn btn-ks-primary w-100">Simpan &amp; Kirim Notifikasi</button>
            </form>
        </div>
    </div>
</div>
