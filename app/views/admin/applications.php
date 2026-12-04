<?php
$applications = $applications ?? [];
$statusFilter = $statusFilter ?? '';
?>
<div class="d-flex flex-wrap gap-2 mb-3">
    <?php foreach (['' => 'Semua', 'pending' => 'Pending', 'reviewed' => 'Reviewed', 'accepted' => 'Accepted', 'rejected' => 'Rejected'] as $val => $lbl): ?>
        <a href="<?= e(url('/admin/applications' . ($val !== '' ? '?status=' . $val : ''))) ?>" class="btn btn-sm <?= $statusFilter === $val ? 'btn-ks-primary' : 'btn-ks-outline' ?>"><?= e($lbl) ?></a>
    <?php endforeach; ?>
</div>

<div class="ks-table-wrap">
    <div class="table-responsive">
        <table class="table ks-table">
            <thead>
                <tr>
                    <th>Pelamar</th>
                    <th>Lowongan</th>
                    <th>Perusahaan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($applications === []): ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted-ks">Belum ada data lamaran.</td></tr>
                <?php else: ?>
                    <?php foreach ($applications as $a): ?>
                        <tr>
                            <td>
                                <div class="fw-bold"><?= e($a['student_name']) ?></div>
                                <div class="small text-muted-ks"><?= e($a['student_email']) ?></div>
                            </td>
                            <td class="small fw-medium"><?= e($a['job_title']) ?></td>
                            <td class="small"><?= e($a['company_name']) ?></td>
                            <td class="small text-muted-ks"><?= e(date('d M Y H:i', strtotime((string) $a['created_at']))) ?></td>
                            <td><span class="ks-badge <?= status_badge_class((string) $a['status']) ?>"><?= e(status_label_id((string) $a['status'])) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
