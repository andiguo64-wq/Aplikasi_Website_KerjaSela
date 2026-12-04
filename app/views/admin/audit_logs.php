<?php
$logs = $logs ?? [];
$actionFilter = $actionFilter ?? '';
?>
<form action="<?= e(url('/admin/audit-logs')) ?>" method="GET" class="ks-surface-padded mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-8">
            <label class="form-label" for="action">Filter Kode Aksi</label>
            <input type="text" id="action" name="action" class="form-control" value="<?= e($actionFilter) ?>" placeholder="Contoh: admin., auth., application., job.">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-ks-primary flex-grow-1">Cari Log</button>
            <a href="<?= e(url('/admin/audit-logs')) ?>" class="btn btn-ks-outline">Reset</a>
        </div>
    </div>
</form>

<div class="ks-table-wrap">
    <div class="table-responsive">
        <table class="table ks-table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Aktor</th>
                    <th>Aksi</th>
                    <th>Target</th>
                    <th>Detail</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($logs === []): ?>
                    <tr><td colspan="6" class="text-center py-4 text-muted-ks">Belum ada catatan audit log.</td></tr>
                <?php else: ?>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td class="small text-muted-ks"><?= e(date('d M Y H:i:s', strtotime((string) $log['created_at']))) ?></td>
                            <td class="small">
                                <div class="fw-semibold"><?= e($log['actor_name'] ?: 'Sistem / Guest') ?></div>
                                <div class="text-muted-ks"><?= e($log['actor_email'] ?: '-') ?></div>
                            </td>
                            <td><code><?= e($log['action']) ?></code></td>
                            <td class="small"><?= e(($log['target_type'] ?: '-') . ($log['target_id'] ? ' #' . $log['target_id'] : '')) ?></td>
                            <td class="small text-muted-ks"><code><?= e($log['details'] ?: '-') ?></code></td>
                            <td class="small text-muted-ks"><?= e($log['ip_address'] ?: '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
