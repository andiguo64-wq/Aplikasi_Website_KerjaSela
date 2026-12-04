<?php
$stats = $stats ?? ['active_jobs' => 0, 'verified_companies' => 0, 'categories' => 0];
$categories = $categories ?? [];
$latestJobs = $latestJobs ?? [];
?>
<section class="ks-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7 ks-animate-in">
                <div class="ks-eyebrow mb-3">
                    <i class="bi bi-calendar2-week"></i> Platform Kerja Fleksibel Mahasiswa
                </div>
                <h1 class="ks-heading-xl mb-3">
                    Temukan Pekerjaan Fleksibel yang Cocok dengan Jadwal Kuliahmu.
                </h1>
                <p class="lead text-muted-ks mb-4" style="max-width: 600px;">
                    Satu tempat untuk mencari lowongan part-time, magang, dan freelance dari perusahaan serta UMKM terverifikasi—lengkap dengan rincian jadwal kerja sebelum kamu melamar.
                </p>

                <form action="<?= e(url('/jobs')) ?>" method="GET" class="ks-search-shell mb-4">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-0 text-muted-ks"><i class="bi bi-search"></i></span>
                                <input type="text" name="q" class="form-control" placeholder="Posisi, skill, atau nama usaha...">
                            </div>
                        </div>
                        <div class="col-md-3 border-start-md">
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-0 text-muted-ks"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" name="location" class="form-control" placeholder="Kota / Remote">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <select name="job_type" class="form-select">
                                <option value="">Semua Tipe</option>
                                <option value="part-time">Part-Time</option>
                                <option value="internship">Magang</option>
                                <option value="freelance">Freelance</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-ks-primary">Cari</button>
                        </div>
                    </div>
                </form>

                <div class="d-flex flex-wrap align-items-center gap-3 small text-muted-ks">
                    <span>Jadwal populer:</span>
                    <a href="<?= e(url('/jobs?schedule=Akhir+Pekan')) ?>" class="ks-schedule-pill"><i class="bi bi-clock"></i> Akhir Pekan</a>
                    <a href="<?= e(url('/jobs?schedule=Shift+Sore')) ?>" class="ks-schedule-pill"><i class="bi bi-sunset"></i> Shift Sore</a>
                    <a href="<?= e(url('/jobs?schedule=Fleksibel')) ?>" class="ks-schedule-pill"><i class="bi bi-laptop"></i> Remote Fleksibel</a>
                </div>
            </div>

            <div class="col-lg-5 ks-animate-in">
                <div class="ks-hero-panel">
                    <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom border-white border-opacity-10">
                        <div>
                            <div class="small text-info fw-semibold">RINGKASAN EKOSISTEM</div>
                            <div class="fw-bold fs-5">Lowongan Terkurasi &amp; Jelas Jadwalnya</div>
                        </div>
                        <span class="badge bg-primary bg-opacity-25 text-info border border-info border-opacity-25 px-3 py-2">Live DB</span>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-4">
                            <div class="p-3 rounded-3 bg-white bg-opacity-10">
                                <div class="fs-4 fw-bold text-white"><?= (int) $stats['active_jobs'] ?></div>
                                <div class="small text-light opacity-75">Lowongan Aktif</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 rounded-3 bg-white bg-opacity-10">
                                <div class="fs-4 fw-bold text-white"><?= (int) $stats['verified_companies'] ?></div>
                                <div class="small text-light opacity-75">Mitra Usaha</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 rounded-3 bg-white bg-opacity-10">
                                <div class="fs-4 fw-bold text-white"><?= (int) $stats['categories'] ?></div>
                                <div class="small text-light opacity-75">Kategori</div>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 rounded-3 bg-white bg-opacity-10 small">
                        <div class="d-flex align-items-center gap-2 text-white fw-semibold mb-1">
                            <i class="bi bi-sliders text-info"></i> Pencocokan Jadwal Kuliah Otomatis
                        </div>
                        <p class="mb-0 text-light opacity-75">
                            Tentukan hari kosong dan preferensi shift di profil mahasiswa, lalu lihat skor kecocokan untuk setiap lowongan yang tersedia.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kategori Populer -->
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
            <div>
                <div class="text-primary fw-bold small text-uppercase mb-1">Eksplorasi Bidang</div>
                <h2 class="ks-heading-lg mb-0">Kategori Populer</h2>
            </div>
            <a href="<?= e(url('/jobs')) ?>" class="fw-semibold small">
                Lihat semua lowongan <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <?php if ($categories === []): ?>
            <div class="ks-surface-padded text-center text-muted-ks">Belum ada kategori aktif tersedia.</div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($categories as $cat): ?>
                    <div class="col-sm-6 col-lg-3">
                        <a href="<?= e(url('/jobs?category=' . urlencode((string) $cat['slug']))) ?>" class="ks-category-tile text-decoration-none h-100">
                            <div class="d-flex align-items-center gap-3">
                                <div class="ks-icon-box">
                                    <i class="bi <?= e($cat['icon'] ?: 'bi-briefcase') ?>"></i>
                                </div>
                                <div>
                                    <div class="fw-bold"><?= e($cat['name']) ?></div>
                                    <div class="small text-muted-ks"><?= (int) ($cat['job_count'] ?? 0) ?> lowongan</div>
                                </div>
                            </div>
                            <i class="bi bi-chevron-right text-muted-ks"></i>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Lowongan Terbaru -->
<section class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
            <div>
                <div class="text-primary fw-bold small text-uppercase mb-1">Kesempatan Terkini</div>
                <h2 class="ks-heading-lg mb-0">Lowongan Terbaru</h2>
            </div>
            <a href="<?= e(url('/jobs')) ?>" class="btn btn-ks-outline">Telusuri Semua Lowongan</a>
        </div>

        <?php if ($latestJobs === []): ?>
            <div class="ks-surface-padded text-center py-5">
                <i class="bi bi-briefcase fs-1 text-muted-ks d-block mb-2"></i>
                <div class="fw-bold mb-1">Belum ada lowongan yang dipublikasikan</div>
                <p class="text-muted-ks small mb-3">Jadilah perusahaan pertama yang memasang lowongan fleksibel di KerjaSela.</p>
                <a href="<?= e(url('/register/company')) ?>" class="btn btn-ks-primary">Daftar Sebagai Perusahaan</a>
            </div>
        <?php else: ?>
            <div class="d-grid gap-3">
                <?php foreach ($latestJobs as $job): ?>
                    <div class="ks-job-item">
                        <div class="row align-items-center g-3">
                            <div class="col-lg-6 d-flex align-items-start gap-3">
                                <div class="ks-company-avatar">
                                    <?php if (!empty($job['logo_path'])): ?>
                                        <img src="<?= e(url('uploads/logos/' . $job['logo_path'])) ?>" alt="<?= e($job['company_name']) ?>">
                                    <?php else: ?>
                                        <?= e(ks_initials((string) $job['company_name'])) ?>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <a href="<?= e(url('/jobs/' . (int) $job['id'])) ?>" class="fw-bold fs-6 text-dark stretched-link-title">
                                            <?= e($job['title']) ?>
                                        </a>
                                        <span class="ks-badge ks-badge-blue"><?= e(job_type_label((string) $job['job_type'])) ?></span>
                                    </div>
                                    <div class="small text-muted-ks d-flex flex-wrap align-items-center gap-2">
                                        <span class="fw-medium text-dark">
                                            <?= e($job['company_name']) ?>
                                            <?php if (($job['verification_status'] ?? '') === 'verified'): ?>
                                                <i class="bi bi-patch-check-fill text-primary ms-1" title="Perusahaan Terverifikasi"></i>
                                            <?php endif; ?>
                                        </span>
                                        <span>&bull;</span>
                                        <span><i class="bi bi-geo-alt me-1"></i><?= e($job['location']) ?></span>
                                        <span>&bull;</span>
                                        <span><?= e(work_mode_label((string) $job['work_mode'])) ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="small fw-semibold text-dark mb-1">
                                    <i class="bi bi-calendar-check text-primary me-1"></i><?= e($job['schedule_summary']) ?>
                                </div>
                                <div class="small text-muted-ks">
                                    <?= e(format_rupiah($job['salary_min'] !== null ? (int) $job['salary_min'] : null, $job['salary_max'] !== null ? (int) $job['salary_max'] : null, (string) $job['salary_period'], (bool) $job['is_salary_negotiable'])) ?>
                                </div>
                            </div>
                            <div class="col-lg-2 text-lg-end">
                                <a href="<?= e(url('/jobs/' . (int) $job['id'])) ?>" class="btn btn-sm btn-ks-outline w-100 w-lg-auto">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Cara Kerja & Keunggulan -->
<section class="py-5">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-6">
                <div class="text-primary fw-bold small text-uppercase mb-1">Alur Sederhana</div>
                <h2 class="ks-heading-lg mb-3">Cara Kerja KerjaSela</h2>
                <p class="text-muted-ks mb-4">Dirancang agar mahasiswa tidak membuang waktu menebak jam kerja, dan UMKM cepat menemukan kandidat yang cocok secara waktu maupun keahlian.</p>

                <div class="ks-step-row">
                    <div class="ks-step-num">01</div>
                    <div>
                        <h3 class="h6 fw-bold mb-1">Lengkapi Profil &amp; Jadwal Kosong</h3>
                        <p class="small text-muted-ks mb-0">Isi universitas, prodi, keterampilan, hari luang, serta unggah CV PDF dalam satu profil terstruktur.</p>
                    </div>
                </div>
                <div class="ks-step-row">
                    <div class="ks-step-num">02</div>
                    <div>
                        <h3 class="h6 fw-bold mb-1">Filter &amp; Cek Skor Kecocokan</h3>
                        <p class="small text-muted-ks mb-0">Saring lowongan berdasarkan tipe kerja, jadwal shift, lokasi, dan gaji. Sistem menampilkan alasan kecocokan profilmu.</p>
                    </div>
                </div>
                <div class="ks-step-row">
                    <div class="ks-step-num">03</div>
                    <div>
                        <h3 class="h6 fw-bold mb-1">Lamar Sekali Klik &amp; Pantau Status</h3>
                        <p class="small text-muted-ks mb-0">Kirim lamaran langsung dan pantau progres secara transparan dari Pending, Reviewed, hingga Accepted.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="ks-surface-padded h-100">
                    <div class="text-primary fw-bold small text-uppercase mb-1">Mengapa KerjaSela</div>
                    <h2 class="ks-heading-lg mb-4">Keunggulan Platform</h2>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 border bg-light h-100">
                                <i class="bi bi-calendar-range text-primary fs-4 d-block mb-2"></i>
                                <div class="fw-bold mb-1">Transparansi Jadwal</div>
                                <div class="small text-muted-ks">Setiap lowongan wajib mencantumkan hari, shift, dan estimasi jam per minggu.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 border bg-light h-100">
                                <i class="bi bi-patch-check text-primary fs-4 d-block mb-2"></i>
                                <div class="fw-bold mb-1">Mitra Terverifikasi</div>
                                <div class="small text-muted-ks">Perusahaan dan UMKM melewati peninjauan admin untuk menjaga kredibilitas lowongan.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 border bg-light h-100">
                                <i class="bi bi-shield-lock text-primary fs-4 d-block mb-2"></i>
                                <div class="fw-bold mb-1">CV Terlindungi</div>
                                <div class="small text-muted-ks">File CV PDF disimpan aman dan hanya dapat diakses perusahaan tujuan lamaranmu.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 border bg-light h-100">
                                <i class="bi bi-stars text-primary fs-4 d-block mb-2"></i>
                                <div class="fw-bold mb-1">Rekomendasi Berbasis Aturan</div>
                                <div class="small text-muted-ks">Penilaian kecocokan kategori, skill, lokasi, dan jadwal ditampilkan secara jelas.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Perusahaan / UMKM -->
<section class="py-5">
    <div class="container">
        <div class="p-4 p-lg-5 rounded-4 text-white" style="background: linear-gradient(135deg, #14213D 0%, #1D3566 60%, #2563EB 100%);">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="badge bg-white bg-opacity-10 text-info mb-2 px-3 py-2">Untuk Perusahaan &amp; UMKM</div>
                    <h2 class="fw-bold mb-2">Butuh Talenta Mahasiswa yang Siap Kerja Sesuai Shift Usaha?</h2>
                    <p class="mb-0 text-light opacity-75">
                        Pasang lowongan part-time, magang, atau proyek freelance dalam hitungan menit. Kelola pelamar, tinjau CV secara aman, dan percepat proses rekrutmen Anda.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="d-flex flex-wrap justify-content-lg-end gap-2">
                        <a href="<?= e(url('/register/company')) ?>" class="btn btn-light fw-semibold px-4">Daftar Perusahaan</a>
                        <a href="<?= e(url('/register/student')) ?>" class="btn btn-outline-light fw-semibold px-4">Daftar Mahasiswa</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
