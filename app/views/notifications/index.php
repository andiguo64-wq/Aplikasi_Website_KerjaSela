<?php $notifications = $notifications ?? []; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="small text-muted-ks">Menampilkan maksimal 50 notifikasi terbaru akunmu.</div>
    <?php if ($notifications !== []): ?>
        <form action="<?= e(url('/notifications/read-all')) ?>" method="POST">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-sm btn-ks-outline">
                <i class="bi bi-check2-all me-1"></i> Tandai Semua Dibaca
            </button>
        </form>
    <?php endif; ?>
</div>

<?php if ($notifications === []): ?>
    <div class="ks-surface-padded text-center py-5">
        <i class="bi bi-bell-slash fs-1 text-muted-ks d-block mb-2"></i>
        <div class="fw-bold">Belum ada notifikasi</div>
        <div class="small text-muted-ks">Pembaruan lamaran, verifikasi, dan pengumuman sistem akan muncul di sini.</div>
    </div>
<?php else: ?>
    <div class="d-grid gap-2">
        <?php foreach ($notifications as $n): ?>
            <div class="ks-surface-padded d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 <?= empty($n['is_read']) ? 'border-primary border-opacity-50' : '' ?>" style="<?= empty($n['is_read']) ? 'background: var(--ks-light-blue);' : '' ?>">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <?php if (empty($n['is_read'])): ?>
                            <span class="badge bg-primary">Baru</span>
                        <?php endif; ?>
                        <span class="fw-bold"><?= e($n['title']) ?></span>
                        <span class="small text-muted-ks">&bull; <?= e(date('d M Y H:i', strtotime((string) $n['created_at']))) ?></span>
                    </div>
                    <p class="small text-muted-ks mb-0"><?= e($n['message']) ?></p>
                </div>
                <div class="d-flex gap-2 flex-shrink-0">
                    <?php if (!empty($n['link_url'])): ?>
                        <a href="<?= e(url((string) $n['link_url'])) ?>" class="btn btn-sm btn-ks-primary">Buka</a>
                    <?php endif; ?>
                    <?php if (empty($n['is_read'])): ?>
                        <form action="<?= e(url('/notifications/' . (int) $n['id'] . '/read')) ?>" method="POST">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-ks-outline">Tandai Dibaca</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
