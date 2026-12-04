<?php
$stats = $stats ?? ['students' => 0, 'companies' => 0, 'total_jobs' => 0, 'active_jobs' => 0, 'total_applications' => 0, 'pending_verifications' => 0];
$appStatusCounts = $appStatusCounts ?? ['pending' => 0, 'reviewed' => 0, 'accepted' => 0, 'rejected' => 0];
$jobTypeCounts = $jobTypeCounts ?? ['part-time' => 0, 'internship' => 0, 'freelance' => 0];
$recentLogs = $recentLogs ?? [];
?>
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-2">
        <div class="ks-kpi-card">
            <div class="small text-muted-ks mb-1">Total Mahasiswa</div>
            <div class="ks-kpi-value"><?= (int) $stats['students'] ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-2">
        <div class="ks-kpi-card">
            <div class="small text-muted-ks mb-1">Total Perusahaan</div>
            <div class="ks-kpi-value"><?= (int) $stats['companies'] ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-2">
        <div class="ks-kpi-card">
            <div class="small text-muted-ks mb-1">Total Lowongan</div>
            <div class="ks-kpi-value text-primary"><?= (int) $stats['total_jobs'] ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-2">
        <div class="ks-kpi-card">
            <div class="small text-muted-ks mb-1">Lowongan Aktif</div>
            <div class="ks-kpi-value text-success"><?= (int) $stats['active_jobs'] ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-2">
        <div class="ks-kpi-card">
            <div class="small text-muted-ks mb-1">Total Lamaran</div>
            <div class="ks-kpi-value"><?= (int) $stats['total_applications'] ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-2">
        <div class="ks-kpi-card border-warning">
            <div class="small text-muted-ks mb-1">Menunggu Verifikasi</div>
            <div class="ks-kpi-value text-warning"><?= (int) $stats['pending_verifications'] ?></div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="ks-surface-padded h-100">
            <h2 class="h6 fw-bold mb-1">Distribusi Jenis Lowongan</h2>
            <p class="small text-muted-ks mb-3">Data aktual dari tabel <code>jobs</code></p>
            <canvas id="adminJobTypeChart" height="160"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="ks-surface-padded h-100">
            <h2 class="h6 fw-bold mb-1">Status Lamaran Platform</h2>
            <p class="small text-muted-ks mb-3">Data aktual dari tabel <code>applications</code></p>
            <canvas id="adminAppStatusChart" height="160"></canvas>
        </div>
    </div>
</div>

<div class="ks-surface-padded">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h6 fw-bold mb-0">Aktivitas Terbaru (Audit Log)</h2>
        <a href="<?= e(url('/admin/audit-logs')) ?>" class="small fw-semibold">Lihat Semua Log &rarr;</a>
    </div>
    <?php if ($recentLogs === []): ?>
        <div class="small text-muted-ks">Belum ada aktivitas tercatat.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table ks-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Aktor</th>
                        <th>Aksi</th>
                        <th>Target</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentLogs as $log): ?>
                        <tr>
                            <td class="small text-muted-ks"><?= e(date('d M Y H:i', strtotime((string) $log['created_at']))) ?></td>
                            <td class="small">
                                <span class="fw-semibold"><?= e($log['actor_name'] ?: 'Sistem / Guest') ?></span>
                                <?php if (!empty($log['actor_role'])): ?>
                                    <span class="ks-badge ks-badge-neutral ms-1"><?= e($log['actor_role']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td><code><?= e($log['action']) ?></code></td>
                            <td class="small text-muted-ks"><?= e(($log['target_type'] ?: '-') . ($log['target_id'] ? ' #' . $log['target_id'] : '')) ?></td>
                            <td class="small text-muted-ks"><?= e($log['ip_address'] ?: '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') return;
    const jobCtx = document.getElementById('adminJobTypeChart');
    if (jobCtx) {
        new Chart(jobCtx, {
            type: 'bar',
            data: {
                labels: ['Part-Time', 'Magang', 'Freelance'],
                datasets: [{
                    label: 'Jumlah Lowongan',
                    data: [
                        <?= (int) $jobTypeCounts['part-time'] ?>,
                        <?= (int) $jobTypeCounts['internship'] ?>,
                        <?= (int) $jobTypeCounts['freelance'] ?>
                    ],
                    backgroundColor: ['#2563EB', '#14213D', '#0F766E'],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    }

    const appCtx = document.getElementById('adminAppStatusChart');
    if (appCtx) {
        new Chart(appCtx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Reviewed', 'Accepted', 'Rejected'],
                datasets: [{
                    data: [
                        <?= (int) $appStatusCounts['pending'] ?>,
                        <?= (int) $appStatusCounts['reviewed'] ?>,
                        <?= (int) $appStatusCounts['accepted'] ?>,
                        <?= (int) $appStatusCounts['rejected'] ?>
                    ],
                    backgroundColor: ['#F59E0B', '#2563EB', '#0F766E', '#BE123C'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }
});
</script>
