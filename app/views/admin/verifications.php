<?php
$companies = $companies ?? [];
$statusFilter = $statusFilter ?? '';
?>
<div class="d-flex flex-wrap gap-2 mb-3">
    <?php foreach (['' => 'Semua', 'pending' => 'Menunggu Verifikasi', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak', 'unverified' => 'Belum Diajukan'] as $val => $lbl): ?>
        <a href="<?= e(url('/admin/verifications' . ($val !== '' ? '?status=' . $val : ''))) ?>" class="btn btn-sm <?= $statusFilter === $val ? 'btn-ks-primary' : 'btn-ks-outline' ?>"><?= e($lbl) ?></a>
    <?php endforeach; ?>
</div>

<?php if ($companies === []): ?>
    <div class="ks-surface-padded text-center py-5 text-muted-ks">Tidak ada data perusahaan pada filter ini.</div>
<?php else: ?>
    <div class="d-grid gap-3">
        <?php foreach ($companies as $c): ?>
            <div class="ks-surface-padded">
                <div class="row g-3 align-items-start">
                    <div class="col-lg-6">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <h2 class="h6 fw-bold mb-0"><?= e($c['company_name']) ?></h2>
                            <span class="ks-badge <?= status_badge_class((string) $c['verification_status']) ?>"><?= e(status_label_id((string) $c['verification_status'])) ?></span>
                        </div>
                        <div class="small text-muted-ks mb-2">
                            PIC: <?= e($c['pic_name']) ?> (<?= e($c['account_email']) ?>) &bull; <?= e($c['city']) ?> &bull; <?= (int) $c['total_jobs'] ?> lowongan
                        </div>
                        <?php if (!empty($c['verification_document_note'])): ?>
                            <div class="p-2 px-3 rounded-3 bg-light border small">
                                <strong>Keterangan Pengajuan:</strong> <?= e($c['verification_document_note']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-6">
                        <form action="<?= e(url('/admin/verifications/' . (int) $c['id'])) ?>" method="POST" class="row g-2">
                            <?= csrf_field() ?>
                            <div class="col-sm-4">
                                <select name="verification_status" class="form-select form-select-sm" required>
                                    <option value="verified" <?= $c['verification_status'] === 'verified' ? 'selected' : '' ?>>Setujui (Verified)</option>
                                    <option value="rejected" <?= $c['verification_status'] === 'rejected' ? 'selected' : '' ?>>Tolak</option>
                                    <option value="pending" <?= $c['verification_status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                </select>
                            </div>
                            <div class="col-sm-5">
                                <input type="text" name="verification_note" class="form-control form-control-sm" value="<?= e($c['verification_note'] ?? '') ?>" placeholder="Catatan admin (opsional)">
                            </div>
                            <div class="col-sm-3 d-grid">
                                <button type="submit" class="btn btn-sm btn-ks-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
