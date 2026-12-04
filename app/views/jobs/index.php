<?php
$filters = $filters ?? [];
$jobs = $jobs ?? [];
$categories = $categories ?? [];
$pagination = $pagination ?? ['page' => 1, 'total_pages' => 1, 'total' => 0];
$savedJobIds = $savedJobIds ?? [];

$activeFilters = [];
if (!empty($filters['q'])) $activeFilters['Kata kunci'] = $filters['q'];
if (!empty($filters['location'])) $activeFilters['Lokasi'] = $filters['location'];
if (!empty($filters['category'])) $activeFilters['Kategori'] = $filters['category'];
if (!empty($filters['job_type'])) $activeFilters['Tipe'] = job_type_label((string) $filters['job_type']);
if (!empty($filters['schedule'])) $activeFilters['Jadwal'] = $filters['schedule'];
if (!empty($filters['salary_min'])) $activeFilters['Gaji Min'] = 'Rp ' . number_format((int) $filters['salary_min'], 0, ',', '.');
?>
<section class="py-4 bg-white border-bottom">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <div>
                <h1 class="ks-heading-lg mb-1">Cari Lowongan Fleksibel</h1>
                <p class="small text-muted-ks mb-0">Menampilkan <strong><?= (int) $pagination['total'] ?></strong> lowongan aktif yang sesuai kriteria pencarianmu.</p>
            </div>
            <?php if ($activeFilters !== []): ?>
                <a href="<?= e(url('/jobs')) ?>" class="btn btn-sm btn-ks-outline">
                    <i class="bi bi-x-circle me-1"></i> Bersihkan Semua Filter
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <div class="row g-4">
            <!-- Sidebar Filter -->
            <div class="col-lg-3">
                <form action="<?= e(url('/jobs')) ?>" method="GET" class="ks-surface-padded sticky-lg-top" style="top: 86px;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h6 fw-bold mb-0"><i class="bi bi-funnel me-1 text-primary"></i> Filter Lowongan</h2>
                        <?php if ($activeFilters !== []): ?>
                            <a href="<?= e(url('/jobs')) ?>" class="small">Reset</a>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="filter_q">Kata Kunci</label>
                        <input type="text" id="filter_q" name="q" class="form-control" value="<?= e($filters['q'] ?? '') ?>" placeholder="Desain, Admin, Barista...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="filter_location">Lokasi / Kota</label>
                        <input type="text" id="filter_location" name="location" class="form-control" value="<?= e($filters['location'] ?? '') ?>" placeholder="Jakarta, Bandung, Remote">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="filter_category">Kategori</label>
                        <select id="filter_category" name="category" class="form-select">
                            <option value="">Semua Kategori</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= e($cat['slug']) ?>" <?= ($filters['category'] ?? '') === $cat['slug'] ? 'selected' : '' ?>>
                                    <?= e($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="filter_job_type">Jenis Pekerjaan</label>
                        <select id="filter_job_type" name="job_type" class="form-select">
                            <option value="">Semua Tipe</option>
                            <option value="part-time" <?= ($filters['job_type'] ?? '') === 'part-time' ? 'selected' : '' ?>>Part-Time</option>
                            <option value="internship" <?= ($filters['job_type'] ?? '') === 'internship' ? 'selected' : '' ?>>Magang</option>
                            <option value="freelance" <?= ($filters['job_type'] ?? '') === 'freelance' ? 'selected' : '' ?>>Freelance</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="filter_schedule">Jadwal Kerja</label>
                        <select id="filter_schedule" name="schedule" class="form-select">
                            <option value="">Semua Jadwal</option>
                            <?php foreach (['Senin-Jumat', 'Akhir Pekan', 'Shift Pagi', 'Shift Siang', 'Shift Sore', 'Shift Malam', 'Fleksibel'] as $sched): ?>
                                <option value="<?= e($sched) ?>" <?= ($filters['schedule'] ?? '') === $sched ? 'selected' : '' ?>><?= e($sched) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="filter_salary">Gaji Minimal (Rp)</label>
                        <select id="filter_salary" name="salary_min" class="form-select">
                            <option value="">Semua Kisaran</option>
                            <option value="500000" <?= ($filters['salary_min'] ?? '') === '500000' ? 'selected' : '' ?>>Minimal Rp 500.000</option>
                            <option value="1000000" <?= ($filters['salary_min'] ?? '') === '1000000' ? 'selected' : '' ?>>Minimal Rp 1.000.000</option>
                            <option value="1500000" <?= ($filters['salary_min'] ?? '') === '1500000' ? 'selected' : '' ?>>Minimal Rp 1.500.000</option>
                            <option value="2500000" <?= ($filters['salary_min'] ?? '') === '2500000' ? 'selected' : '' ?>>Minimal Rp 2.500.000</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-ks-primary w-100">Terapkan Filter</button>
                </form>
            </div>

            <!-- Job List -->
            <div class="col-lg-9">
                <?php if ($activeFilters !== []): ?>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="small text-muted-ks">Filter aktif:</span>
                        <?php foreach ($activeFilters as $label => $val): ?>
                            <span class="ks-badge ks-badge-blue"><?= e($label) ?>: <?= e($val) ?></span>
                        <?php endforeach; ?>
                        <a href="<?= e(url('/jobs')) ?>" class="small text-danger ms-1">Hapus filter</a>
                    </div>
                <?php endif; ?>

                <?php if ($jobs === []): ?>
                    <div class="ks-surface-padded text-center py-5">
                        <i class="bi bi-search fs-1 text-muted-ks d-block mb-3"></i>
                        <h2 class="h5 fw-bold mb-2">Tidak ada lowongan yang cocok</h2>
                        <p class="text-muted-ks small mb-3">Coba ubah kata kunci, perluas lokasi, atau bersihkan sebagian filter jadwal.</p>
                        <a href="<?= e(url('/jobs')) ?>" class="btn btn-ks-primary">Reset Pencarian</a>
                    </div>
                <?php else: ?>
                    <div class="d-grid gap-3">
                        <?php foreach ($jobs as $job): ?>
                            <?php $isSaved = in_array((int) $job['id'], $savedJobIds, true); ?>
                            <article class="ks-job-item">
                                <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
                                    <div class="d-flex align-items-start gap-3">
                                        <div class="ks-company-avatar">
                                            <?php if (!empty($job['logo_path'])): ?>
                                                <img src="<?= e(url('uploads/logos/' . $job['logo_path'])) ?>" alt="<?= e($job['company_name']) ?>">
                                            <?php else: ?>
                                                <?= e(ks_initials((string) $job['company_name'])) ?>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                                <h2 class="h6 fw-bold mb-0">
                                                    <a href="<?= e(url('/jobs/' . (int) $job['id'])) ?>" class="text-dark"><?= e($job['title']) ?></a>
                                                </h2>
                                                <span class="ks-badge ks-badge-blue"><?= e(job_type_label((string) $job['job_type'])) ?></span>
                                                <span class="ks-badge ks-badge-neutral"><?= e(work_mode_label((string) $job['work_mode'])) ?></span>
                                            </div>
                                            <div class="small text-muted-ks mb-2">
                                                <span class="fw-semibold text-dark"><?= e($job['company_name']) ?></span>
                                                <?php if (($job['verification_status'] ?? '') === 'verified'): ?>
                                                    <i class="bi bi-patch-check-fill text-primary ms-1" title="Terverifikasi"></i>
                                                <?php endif; ?>
                                                <span class="mx-1">&bull;</span>
                                                <span><i class="bi bi-geo-alt me-1"></i><?= e($job['location']) ?></span>
                                                <span class="mx-1">&bull;</span>
                                                <span><?= e($job['category_name']) ?></span>
                                            </div>
                                            <div class="d-flex flex-wrap gap-2 small">
                                                <span class="ks-schedule-pill"><i class="bi bi-calendar2-check"></i> <?= e($job['schedule_summary']) ?></span>
                                                <?php if (!empty($job['hours_per_week'])): ?>
                                                    <span class="ks-badge ks-badge-navy"><?= (int) $job['hours_per_week'] ?> jam/minggu</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-column justify-content-between align-items-md-end gap-2" style="min-width: 190px;">
                                        <div class="text-md-end">
                                            <div class="fw-bold text-dark">
                                                <?= e(format_rupiah($job['salary_min'] !== null ? (int) $job['salary_min'] : null, $job['salary_max'] !== null ? (int) $job['salary_max'] : null, (string) $job['salary_period'], (bool) $job['is_salary_negotiable'])) ?>
                                            </div>
                                            <?php if (!empty($job['deadline'])): ?>
                                                <div class="small text-muted-ks">Batas: <?= e(date('d M Y', strtotime((string) $job['deadline']))) ?></div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <?php if (is_role('student')): ?>
                                                <form action="<?= e(url('/student/saved-jobs/toggle')) ?>" method="POST">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="job_id" value="<?= (int) $job['id'] ?>">
                                                    <input type="hidden" name="redirect_to" value="<?= e($_SERVER['REQUEST_URI'] ?? '/jobs') ?>">
                                                    <button type="submit" class="btn btn-sm <?= $isSaved ? 'btn-ks-navy' : 'btn-ks-outline' ?>" title="<?= $isSaved ? 'Hapus dari favorit' : 'Simpan lowongan' ?>">
                                                        <i class="bi <?= $isSaved ? 'bi-bookmark-fill' : 'bi-bookmark' ?>"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            <a href="<?= e(url('/jobs/' . (int) $job['id'])) ?>" class="btn btn-sm btn-ks-primary">Detail &amp; Lamar</a>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <?php if (($pagination['total_pages'] ?? 1) > 1): ?>
                        <nav class="mt-4" aria-label="Navigasi halaman lowongan">
                            <ul class="pagination justify-content-center">
                                <?php
                                $currentPage = (int) $pagination['page'];
                                $totalPages = (int) $pagination['total_pages'];
                                $queryBase = $_GET;
                                ?>
                                <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                                    <?php $queryBase['page'] = max(1, $currentPage - 1); ?>
                                    <a class="page-link" href="<?= e(url('/jobs?' . http_build_query($queryBase))) ?>">Sebelumnya</a>
                                </li>
                                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                                    <?php $queryBase['page'] = $p; ?>
                                    <li class="page-item <?= $p === $currentPage ? 'active' : '' ?>">
                                        <a class="page-link" href="<?= e(url('/jobs?' . http_build_query($queryBase))) ?>"><?= $p ?></a>
                                    </li>
                                <?php endfor; ?>
                                <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                                    <?php $queryBase['page'] = min($totalPages, $currentPage + 1); ?>
                                    <a class="page-link" href="<?= e(url('/jobs?' . http_build_query($queryBase))) ?>">Berikutnya</a>
                                </li>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
