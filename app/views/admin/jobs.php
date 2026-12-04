<?php
$jobs = $jobs ?? [];
$statusFilter = $statusFilter ?? '';
$search = $search ?? '';
?>
<form action="<?= e(url('/admin/jobs')) ?>" method="GET" class="ks-surface-padded mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-6">
            <label class="form-label" for="q">Cari Judul, Perusahaan, atau Lokasi</label>
            <input type="text" id="q" name="q" class="form-control" value="<?= e($search) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="status">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua</option>
                <option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Aktif</option>
                <option value="closed" <?= $statusFilter === 'closed' ? 'selected' : '' ?>>Ditutup</option>
                <option value="suspended" <?= $statusFilter === 'suspended' ? 'selected' : '' ?>>Dinonaktifkan</option>
                <option value="draft" <?= $statusFilter === 'draft' ? 'selected' : '' ?>>Draft</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-ks-primary flex-grow-1">Filter</button>
            <a href="<?= e(url('/admin/jobs')) ?>" class="btn btn-ks-outline">Reset</a>
        </div>
    </div>
</form>

<div class="ks-table-wrap">
    <div class="table-responsive">
        <table class="table ks-table">
            <thead>
                <tr>
                    <th>Lowongan</th>
                    <th>Perusahaan</th>
                    <th>Pelamar</th>
                    <th>Status</th>
                    <th class="text-end">Moderasi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jobs as $j): ?>
                    <tr>
                        <td>
                            <a href="<?= e(url('/jobs/' . (int) $j['id'])) ?>" target="_blank" class="fw-bold text-dark"><?= e($j['title']) ?></a>
                            <div class="small text-muted-ks"><?= e($j['category_name']) ?> &bull; <?= e($j['location']) ?></div>
                        </td>
                        <td class="small"><?= e($j['company_name']) ?></td>
                        <td class="small fw-bold"><?= (int) $j['applicant_count'] ?></td>
                        <td><span class="ks-badge <?= status_badge_class((string) $j['status']) ?>"><?= e(status_label_id((string) $j['status'])) ?></span></td>
                        <td class="text-end">
                            <form action="<?= e(url('/admin/jobs/' . (int) $j['id'] . '/status')) ?>" method="POST" class="d-inline-flex gap-1">
                                <?= csrf_field() ?>
                                <?php if ($j['status'] !== 'suspended'): ?>
                                    <input type="hidden" name="status" value="suspended">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm="Nonaktifkan lowongan ini karena pelanggaran aturan?">Nonaktifkan</button>
                                <?php else: ?>
                                    <input type="hidden" name="status" value="active">
                                    <button type="submit" class="btn btn-sm btn-outline-success">Pulihkan Aktif</button>
                                <?php endif; ?>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
