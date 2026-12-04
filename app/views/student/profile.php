<?php
$profile = $profile ?? [];
$categories = $categories ?? [];
$skills = json_decode((string) ($profile['skills'] ?? '[]'), true) ?: [];
$prefCategories = array_map('intval', json_decode((string) ($profile['preferred_categories'] ?? '[]'), true) ?: []);
$prefJobTypes = json_decode((string) ($profile['preferred_job_types'] ?? '[]'), true) ?: [];
$availableSchedule = json_decode((string) ($profile['available_schedule'] ?? '[]'), true) ?: [];
$scheduleOptions = ['Senin-Jumat', 'Akhir Pekan', 'Shift Pagi', 'Shift Siang', 'Shift Sore', 'Shift Malam', 'Fleksibel'];
?>
<form action="<?= e(url('/student/profile')) ?>" method="POST" enctype="multipart/form-data" class="row g-4">
    <?= csrf_field() ?>
    <div class="col-lg-8">
        <div class="ks-surface-padded">
            <h2 class="h6 fw-bold mb-3">Identitas Akademik &amp; Kontak</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="name">Nama Lengkap *</label>
                    <input type="text" id="name" name="name" class="form-control" value="<?= e($profile['name'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="phone">Nomor WhatsApp / Telepon</label>
                    <input type="text" id="phone" name="phone" class="form-control" value="<?= e($profile['phone'] ?? '') ?>" placeholder="0812xxxxxxxx">
                </div>
                <div class="col-md-5">
                    <label class="form-label" for="university">Universitas / Kampus *</label>
                    <input type="text" id="university" name="university" class="form-control" value="<?= e($profile['university'] ?? '') ?>" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label" for="major">Program Studi *</label>
                    <input type="text" id="major" name="major" class="form-control" value="<?= e($profile['major'] ?? '') ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="semester">Semester *</label>
                    <input type="number" id="semester" name="semester" min="1" max="14" class="form-control" value="<?= (int) ($profile['semester'] ?? 1) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="location">Lokasi / Kota Domisili *</label>
                    <input type="text" id="location" name="location" class="form-control" value="<?= e($profile['location'] ?? '') ?>" required placeholder="Contoh: Jakarta, Bandung">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="skills_text">Keterampilan (pisahkan dengan koma)</label>
                    <input type="text" id="skills_text" name="skills_text" class="form-control" value="<?= e(implode(', ', $skills)) ?>" placeholder="PHP, Canva, Excel, Komunikasi">
                </div>
                <div class="col-12">
                    <label class="form-label" for="bio">Ringkasan Diri / Pengalaman Singkat</label>
                    <textarea id="bio" name="bio" rows="3" class="form-control" placeholder="Ceritakan pengalaman organisasi, proyek kuliah, atau minat kerjamu..."><?= e($profile['bio'] ?? '') ?></textarea>
                </div>
            </div>

            <hr class="my-4">

            <h2 class="h6 fw-bold mb-3">Jadwal Tersedia &amp; Preferensi Rekomendasi</h2>
            <div class="mb-3">
                <label class="form-label d-block">Ketersediaan Hari &amp; Shift Kuliah</label>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($scheduleOptions as $opt): ?>
                        <label class="ks-chip-check">
                            <input type="checkbox" class="form-check-input m-0" name="available_schedule[]" value="<?= e($opt) ?>" <?= in_array($opt, $availableSchedule, true) ? 'checked' : '' ?>>
                            <span><?= e($opt) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="schedule_notes">Catatan Jadwal Kuliah</label>
                <input type="text" id="schedule_notes" name="schedule_notes" class="form-control" value="<?= e($profile['schedule_notes'] ?? '') ?>" placeholder="Misal: Kuliah pagi Senin-Kamis, luang setelah jam 14.00 dan akhir pekan">
            </div>

            <div class="mb-3">
                <label class="form-label d-block">Jenis Pekerjaan yang Diminati</label>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach (['part-time' => 'Part-Time', 'internship' => 'Magang', 'freelance' => 'Freelance'] as $val => $lbl): ?>
                        <label class="ks-chip-check">
                            <input type="checkbox" class="form-check-input m-0" name="preferred_job_types[]" value="<?= e($val) ?>" <?= in_array($val, $prefJobTypes, true) ? 'checked' : '' ?>>
                            <span><?= e($lbl) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div>
                <label class="form-label d-block">Kategori Minat</label>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($categories as $cat): ?>
                        <label class="ks-chip-check">
                            <input type="checkbox" class="form-check-input m-0" name="preferred_categories[]" value="<?= (int) $cat['id'] ?>" <?= in_array((int) $cat['id'], $prefCategories, true) ? 'checked' : '' ?>>
                            <span><?= e($cat['name']) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="ks-surface-padded mb-4">
            <h2 class="h6 fw-bold mb-3">Dokumen CV (PDF)</h2>
            <?php if (!empty($profile['cv_path'])): ?>
                <div class="p-3 rounded-3 bg-light border mb-3">
                    <div class="small text-muted-ks mb-1">CV Aktif Saat Ini:</div>
                    <div class="fw-bold text-truncate mb-2">
                        <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i>
                        <?= e($profile['cv_original_name'] ?: 'CV.pdf') ?>
                    </div>
                    <a href="<?= e(url('/student/cv/download')) ?>" target="_blank" class="btn btn-sm btn-ks-outline w-100">
                        <i class="bi bi-eye me-1"></i> Pratinjau CV Saya
                    </a>
                </div>
            <?php else: ?>
                <div class="alert alert-warning small">Belum ada CV diunggah. Unggah CV berformat PDF agar bisa melamar lowongan dengan cepat.</div>
            <?php endif; ?>

            <label class="form-label" for="cv_file">Unggah / Ganti CV (PDF, Maks 2 MB)</label>
            <input type="file" id="cv_file" name="cv_file" class="form-control" accept=".pdf,application/pdf" data-max-bytes="<?= (int) ks_config('branding', 'site.max_cv_size_bytes', 2097152) ?>" data-accept-ext="pdf" data-feedback-target="profileCvFeedback">
            <div id="profileCvFeedback" class="small text-muted-ks mt-1">Hanya file PDF asli yang diterima.</div>
        </div>

        <button type="submit" class="btn btn-ks-primary w-100 py-2">
            <i class="bi bi-save me-1"></i> Simpan Perubahan Profil
        </button>
    </div>
</form>
