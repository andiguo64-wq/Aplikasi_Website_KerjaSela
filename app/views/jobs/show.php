<?php
$job = $job ?? [];
$skills = $skills ?? [];
$isSaved = (bool) ($isSaved ?? false);
$existingApplication = $existingApplication ?? null;
$studentProfile = $studentProfile ?? null;
$recommendation = $recommendation ?? null;
$user = auth_user();
$isClosed = ($job['status'] ?? '') !== 'active' || (!empty($job['deadline']) && $job['deadline'] < date('Y-m-d'));
?>
<section class="py-4 bg-white border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= e(url('/jobs')) ?>">Cari Lowongan</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= e($job['title']) ?></li>
            </ol>
        </nav>

        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div class="d-flex align-items-start gap-3">
                <div class="ks-company-avatar ks-company-avatar-lg">
                    <?php if (!empty($job['logo_path'])): ?>
                        <img src="<?= e(url('uploads/logos/' . $job['logo_path'])) ?>" alt="<?= e($job['company_name']) ?>">
                    <?php else: ?>
                        <?= e(ks_initials((string) $job['company_name'])) ?>
                    <?php endif; ?>
                </div>
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <span class="ks-badge ks-badge-blue"><?= e(job_type_label((string) $job['job_type'])) ?></span>
                        <span class="ks-badge ks-badge-neutral"><?= e(work_mode_label((string) $job['work_mode'])) ?></span>
                        <span class="ks-badge ks-badge-navy"><?= e($job['category_name']) ?></span>
                    </div>
                    <h1 class="ks-heading-lg mb-1"><?= e($job['title']) ?></h1>
                    <div class="text-muted-ks small">
                        <strong class="text-dark"><?= e($job['company_name']) ?></strong>
                        <?php if (($job['verification_status'] ?? '') === 'verified'): ?>
                            <span class="ks-badge ks-badge-success ms-1"><i class="bi bi-patch-check-fill"></i> Terverifikasi</span>
                        <?php endif; ?>
                        <span class="mx-2">&bull;</span>
                        <span><i class="bi bi-geo-alt me-1"></i><?= e($job['location']) ?></span>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <?php if (is_role('student')): ?>
                    <form action="<?= e(url('/student/saved-jobs/toggle')) ?>" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="job_id" value="<?= (int) $job['id'] ?>">
                        <input type="hidden" name="redirect_to" value="<?= e('/jobs/' . (int) $job['id']) ?>">
                        <button type="submit" class="btn <?= $isSaved ? 'btn-ks-navy' : 'btn-ks-outline' ?>">
                            <i class="bi <?= $isSaved ? 'bi-bookmark-fill' : 'bi-bookmark' ?> me-1"></i>
                            <?= $isSaved ? 'Tersimpan' : 'Simpan Lowongan' ?>
                        </button>
                    </form>
                <?php endif; ?>
                <?php if ($existingApplication): ?>
                    <span class="btn btn-success disabled">
                        <i class="bi bi-check2-circle me-1"></i> Sudah Dilamar (<?= e(status_label_id((string) $existingApplication['status'])) ?>)
                    </span>
                <?php elseif (!$isClosed): ?>
                    <a href="#form-lamar" class="btn btn-ks-primary">Lamar Sekarang</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <div class="row g-4">
            <!-- Left Content -->
            <div class="col-lg-8">
                <?php if ($recommendation): ?>
                    <div class="p-3 rounded-3 border border-primary border-opacity-25 mb-4" style="background: var(--ks-light-blue);">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold text-primary"><i class="bi bi-stars me-1"></i> Skor Kecocokan Profilmu: <?= (int) $recommendation['score'] ?>%</span>
                            <span class="ks-badge ks-badge-blue">Pencocokan Berbasis Aturan</span>
                        </div>
                        <div class="small text-dark">
                            Alasan cocok: <?= e(implode(' • ', $recommendation['reasons'])) ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="ks-surface-padded mb-4">
                    <h2 class="h5 fw-bold mb-3">Ringkasan Informasi &amp; Jadwal</h2>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light border">
                                <div class="small text-muted-ks">Jadwal Kerja</div>
                                <div class="fw-bold text-dark"><i class="bi bi-calendar2-week text-primary me-1"></i><?= e($job['schedule_summary']) ?></div>
                                <?php if (!empty($job['hours_per_week'])): ?>
                                    <div class="small text-muted-ks mt-1">Estimasi <?= (int) $job['hours_per_week'] ?> jam / minggu</div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light border">
                                <div class="small text-muted-ks">Kompensasi / Gaji</div>
                                <div class="fw-bold text-dark">
                                    <?= e(format_rupiah($job['salary_min'] !== null ? (int) $job['salary_min'] : null, $job['salary_max'] !== null ? (int) $job['salary_max'] : null, (string) $job['salary_period'], (bool) $job['is_salary_negotiable'])) ?>
                                </div>
                                <div class="small text-muted-ks mt-1">Kuota: <?= (int) ($job['quota'] ?? 1) ?> orang</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light border">
                                <div class="small text-muted-ks">Batas Waktu Lamaran</div>
                                <div class="fw-bold text-dark">
                                    <?= !empty($job['deadline']) ? e(date('d F Y', strtotime((string) $job['deadline']))) : 'Selama lowongan aktif' ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light border">
                                <div class="small text-muted-ks">Status Lowongan</div>
                                <div>
                                    <span class="ks-badge <?= status_badge_class($isClosed ? 'closed' : (string) $job['status']) ?>">
                                        <?= e($isClosed ? 'Ditutup / Melewati Batas' : status_label_id((string) $job['status'])) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h3 class="h6 fw-bold text-uppercase text-muted-ks mb-2">Deskripsi Pekerjaan</h3>
                    <div class="mb-4" style="white-space: pre-line;"><?= e($job['description']) ?></div>

                    <h3 class="h6 fw-bold text-uppercase text-muted-ks mb-2">Tanggung Jawab</h3>
                    <div class="mb-4" style="white-space: pre-line;"><?= e($job['responsibilities']) ?></div>

                    <h3 class="h6 fw-bold text-uppercase text-muted-ks mb-2">Persyaratan</h3>
                    <div class="mb-4" style="white-space: pre-line;"><?= e($job['requirements']) ?></div>

                    <?php if ($skills !== []): ?>
                        <h3 class="h6 fw-bold text-uppercase text-muted-ks mb-2">Keterampilan yang Dibutuhkan</h3>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($skills as $skill): ?>
                                <span class="ks-badge ks-badge-blue"><?= e($skill) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Form Lamar -->
                <div id="form-lamar" class="ks-surface-padded">
                    <h2 class="h5 fw-bold mb-3">Kirim Lamaran</h2>

                    <?php if ($isClosed): ?>
                        <div class="alert alert-warning mb-0">
                            Lowongan ini sudah ditutup atau melewati batas waktu pendaftaran.
                        </div>
                    <?php elseif (!$user): ?>
                        <p class="small text-muted-ks mb-3">Masuk sebagai mahasiswa untuk melamar pekerjaan ini dan melacak status lamaranmu.</p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="<?= e(url('/login')) ?>" class="btn btn-ks-primary">Login Mahasiswa</a>
                            <a href="<?= e(url('/register/student')) ?>" class="btn btn-ks-outline">Daftar Akun Mahasiswa</a>
                        </div>
                    <?php elseif (!is_role('student')): ?>
                        <div class="alert alert-info mb-0">
                            Anda masuk sebagai <strong><?= e($user['role']) ?></strong>. Hanya akun mahasiswa yang dapat mengirim lamaran pekerjaan.
                        </div>
                    <?php elseif ($existingApplication): ?>
                        <div class="alert alert-success mb-0">
                            Kamu sudah mengirim lamaran pada <strong><?= e(date('d M Y H:i', strtotime((string) $existingApplication['created_at']))) ?></strong>.
                            Status saat ini: <strong><?= e(status_label_id((string) $existingApplication['status'])) ?></strong>.
                            <a href="<?= e(url('/student/applications')) ?>" class="alert-link ms-1">Lihat riwayat lamaran</a>.
                        </div>
                    <?php else: ?>
                        <form action="<?= e(url('/jobs/' . (int) $job['id'] . '/apply')) ?>" method="POST" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label class="form-label" for="cover_letter">Surat Pengantar Singkat / Alasan Kecocokan Jadwal *</label>
                                <textarea id="cover_letter" name="cover_letter" rows="4" class="form-control" required minlength="20" placeholder="Jelaskan pengalaman singkatmu, ketersediaan jadwal kuliah, dan mengapa kamu cocok untuk posisi ini..."><?= e(old('cover_letter')) ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="cv_file">CV PDF</label>
                                <?php if (!empty($studentProfile['cv_path'])): ?>
                                    <div class="p-2 px-3 rounded-3 bg-light border small mb-2 d-flex justify-content-between align-items-center">
                                        <span><i class="bi bi-file-earmark-pdf text-danger me-1"></i> CV tersimpan di profil: <strong><?= e($studentProfile['cv_original_name'] ?: 'CV.pdf') ?></strong></span>
                                        <span class="text-success fw-semibold">Otomatis digunakan jika tidak mengganti</span>
                                    </div>
                                <?php endif; ?>
                                <input type="file" id="cv_file" name="cv_file" class="form-control" accept=".pdf,application/pdf" data-max-bytes="<?= (int) ks_config('branding', 'site.max_cv_size_bytes', 2097152) ?>" data-accept-ext="pdf" data-feedback-target="applyCvFeedback" <?= empty($studentProfile['cv_path']) ? 'required' : '' ?>>
                                <div id="applyCvFeedback" class="small text-muted-ks mt-1">Format wajib PDF, maksimal 2 MB.</div>
                            </div>

                            <button type="submit" class="btn btn-ks-primary px-4">
                                <i class="bi bi-send me-1"></i> Kirim Lamaran Sekarang
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Company Profile -->
            <div class="col-lg-4">
                <div class="ks-surface-padded sticky-lg-top" style="top: 86px;">
                    <div class="small text-muted-ks text-uppercase fw-bold mb-3">Profil Perusahaan / UMKM</div>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="ks-company-avatar">
                            <?php if (!empty($job['logo_path'])): ?>
                                <img src="<?= e(url('uploads/logos/' . $job['logo_path'])) ?>" alt="<?= e($job['company_name']) ?>">
                            <?php else: ?>
                                <?= e(ks_initials((string) $job['company_name'])) ?>
                            <?php endif; ?>
                        </div>
                        <div>
                            <h3 class="h6 fw-bold mb-0"><?= e($job['company_name']) ?></h3>
                            <div class="small text-muted-ks"><?= e($job['industry'] ?: 'Perusahaan / UMKM') ?></div>
                        </div>
                    </div>

                    <?php if (!empty($job['company_description'])): ?>
                        <p class="small text-muted-ks mb-3"><?= e($job['company_description']) ?></p>
                    <?php endif; ?>

                    <ul class="list-unstyled small d-grid gap-2 mb-0">
                        <?php if (!empty($job['company_address'])): ?>
                            <li><i class="bi bi-geo-alt text-primary me-2"></i><?= e($job['company_address']) ?></li>
                        <?php endif; ?>
                        <?php if (!empty($job['company_size'])): ?>
                            <li><i class="bi bi-people text-primary me-2"></i>Skala Tim: <?= e($job['company_size']) ?></li>
                        <?php endif; ?>
                        <?php if (!empty($job['website'])): ?>
                            <li><i class="bi bi-globe text-primary me-2"></i><a href="<?= e($job['website']) ?>" target="_blank" rel="noopener noreferrer"><?= e($job['website']) ?></a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
