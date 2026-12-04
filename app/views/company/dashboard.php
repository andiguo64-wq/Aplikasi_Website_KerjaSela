<?php
$company = $company ?? [];
$stats = $stats ?? ['total_jobs' => 0, 'active_jobs' => 0, 'total_applicants' => 0, 'new_applicants' => 0, 'reviewed' => 0, 'accepted' => 0, 'rejected' => 0];
$jobs = $jobs ?? [];
$recentApplicants = $recentApplicants ?? [];
$verifStatus = $company['verification_status'] ?? 'unverified';
?>

<?php if ($verifStatus !== 'verified'): ?>
    <div class="p-3 rounded-3 border mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 <?= $verifStatus === 'rejected' ? 'border-danger bg-danger bg-opacity-10' : 'border-warning bg-warning bg-opacity-10' ?>">
        <div>
            <div class="fw-bold">
                <i class="bi bi-patch-exclamation me-1"></i>
                Status Verifikasi Perusahaan: <?= e(status_label_id((string) $verifStatus)) ?>
            </div>
            <div class="small text-muted-ks">
                <?= $verifStatus === 'pending'
                    ? 'Pengajuan verifikasi Anda sedang ditinjau oleh Administrator.'
                    : 'Ajukan verifikasi profil usaha untuk menampilkan lencana Terverifikasi pada setiap lowongan Anda.' ?>
            </div>
        </div>
        <a href="<?= e(url('/company/profile#verifikasi')) ?>" class="btn btn-sm btn-ks-navy flex-shrink-0">Kelola Verifikasi</a>
    </div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="ks-kpi-card">
            <div class="small text-muted-ks mb-1">Total Lowongan</div>
            <div class="ks-kpi-value"><?= (int) $stats['total_jobs'] ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="ks-kpi-card">
            <div class="small text-muted-ks mb-1">Lowongan Aktif</div>
            <div class="ks-kpi-value text-primary"><?= (int) $stats['active_jobs'] ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="ks-kpi-card">
            <div class="small text-muted-ks mb-1">Total Pelamar</div>
            <div class="ks-kpi-value"><?= (int) $stats['total_applicants'] ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="ks-kpi-card">
            <div class="small text-muted-ks mb-1">Pelamar Baru (Pending)</div>
            <div class="ks-kpi-value text-warning"><?= (int) $stats['new_applicants'] ?></div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Statistik Rekrutmen Chart.js -->
    <div class="col-lg-5">
        <div class="ks-surface-padded h-100">
            <h2 class="h6 fw-bold mb-1">Statistik Status Pelamar</h2>
            <p class="small text-muted-ks mb-3">Distribusi status lamaran dari seluruh lowongan perusahaan Anda</p>
            <div style="max-height: 240px;" class="d-flex justify-content-center">
                <canvas id="companyRecruitmentChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Daftar Lowongan Ringkas -->
    <div class="col-lg-7">
        <div class="ks-surface-padded h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Lowongan Terbaru Anda</h2>
                <div class="d-flex gap-2">
                    <a href="<?= e(url('/company/jobs/create')) ?>" class="btn btn-sm btn-ks-primary"><i class="bi bi-plus-lg"></i> Pasang Lowongan</a>
                    <a href="<?= e(url('/company/jobs')) ?>" class="btn btn-sm btn-ks-outline">Semua</a>
                </div>
            </div>
            <?php if ($jobs === []): ?>
                <div class="p-4 text-center bg-light rounded-3 border">
                    <div class="small text-muted-ks mb-2">Belum ada lowongan dipasang.</div>
                    <a href="<?= e(url('/company/jobs/create')) ?>" class="btn btn-sm btn-ks-primary">Buat Lowongan Pertama</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table ks-table">
                        <thead>
                            <tr>
                                <th>Posisi</th>
                                <th>Pelamar</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jobs as $j): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?= e($j['title']) ?></div>
                                        <div class="small text-muted-ks"><?= e(job_type_label((string) $j['job_type'])) ?> &bull; <?= e($j['schedule_summary']) ?></div>
                                    </td>
                                    <td><span class="fw-bold"><?= (int) $j['applicant_count'] ?></span></td>
                                    <td><span class="ks-badge <?= status_badge_class((string) $j['status']) ?>"><?= e(status_label_id((string) $j['status'])) ?></span></td>
                                    <td class="text-end">
                                        <a href="<?= e(url('/company/jobs/' . (int) $j['id'] . '/edit')) ?>" class="btn btn-sm btn-ks-outline">Edit</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Daftar Pelamar Terbaru -->
<div class="ks-surface-padded">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h6 fw-bold mb-0">Pelamar Terbaru</h2>
        <a href="<?= e(url('/company/applicants')) ?>" class="small fw-semibold">Lihat Semua Pelamar &rarr;</a>
    </div>
    <?php if ($recentApplicants === []): ?>
        <div class="small text-muted-ks">Belum ada pelamar yang masuk.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table ks-table">
                <thead>
                    <tr>
                        <th>Kandidat</th>
                        <th>Lowongan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentApplicants as $app): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= e($app['student_name']) ?></div>
                                <div class="small text-muted-ks"><?= e(($app['university'] ?: '-') . ' • ' . ($app['major'] ?: '-')) ?></div>
                            </td>
                            <td class="small"><?= e($app['job_title']) ?></td>
                            <td class="small text-muted-ks"><?= e(date('d M Y', strtotime((string) $app['created_at']))) ?></td>
                            <td><span class="ks-badge <?= status_badge_class((string) $app['status']) ?>"><?= e(status_label_id((string) $app['status'])) ?></span></td>
                            <td class="text-end">
                                <a href="<?= e(url('/company/applicants/' . (int) $app['id'])) ?>" class="btn btn-sm btn-ks-primary">Tinjau</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('companyRecruitmentChart');
    if (!ctx || typeof Chart === 'undefined') return;
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Reviewed', 'Accepted', 'Rejected'],
            datasets: [{
                data: [
                    <?= (int) $stats['new_applicants'] ?>,
                    <?= (int) $stats['reviewed'] ?>,
                    <?= (int) $stats['accepted'] ?>,
                    <?= (int) $stats['rejected'] ?>
                ],
                backgroundColor: ['#F59E0B', '#2563EB', '#0F766E', '#BE123C'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
});
</script>
