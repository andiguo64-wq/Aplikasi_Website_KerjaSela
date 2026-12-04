<?php
$job = $job ?? null;
$categories = $categories ?? [];
$isEdit = $job !== null;
$actionUrl = $isEdit ? url('/company/jobs/' . (int) $job['id'] . '/update') : url('/company/jobs');
$selectedDays = $isEdit ? (json_decode((string) ($job['schedule_days'] ?? '[]'), true) ?: []) : old('schedule_days', []);
$selectedShifts = $isEdit ? (json_decode((string) ($job['schedule_shifts'] ?? '[]'), true) ?: []) : old('schedule_shifts', []);
$dayOptions = ['Senin-Jumat', 'Akhir Pekan', 'Fleksibel'];
$shiftOptions = ['Shift Pagi', 'Shift Siang', 'Shift Sore', 'Shift Malam', 'Fleksibel'];
?>
<form action="<?= e($actionUrl) ?>" method="POST" class="ks-surface-padded">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label" for="title">Judul Lowongan *</label>
            <input type="text" id="title" name="title" class="form-control" value="<?= e($job['title'] ?? old('title')) ?>" required placeholder="Contoh: Kasir & Barista Part-Time Shift Sore">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="category_id">Kategori *</label>
            <select id="category_id" name="category_id" class="form-select" required>
                <option value="">Pilih kategori</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= (string) ($job['category_id'] ?? old('category_id')) === (string) $cat['id'] ? 'selected' : '' ?>>
                        <?= e($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label" for="job_type">Jenis Pekerjaan *</label>
            <select id="job_type" name="job_type" class="form-select" required>
                <option value="part-time" <?= ($job['job_type'] ?? old('job_type')) === 'part-time' ? 'selected' : '' ?>>Part-Time</option>
                <option value="internship" <?= ($job['job_type'] ?? old('job_type')) === 'internship' ? 'selected' : '' ?>>Magang</option>
                <option value="freelance" <?= ($job['job_type'] ?? old('job_type')) === 'freelance' ? 'selected' : '' ?>>Freelance</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="work_mode">Sistem Kerja *</label>
            <select id="work_mode" name="work_mode" class="form-select" required>
                <option value="onsite" <?= ($job['work_mode'] ?? old('work_mode')) === 'onsite' ? 'selected' : '' ?>>Onsite</option>
                <option value="hybrid" <?= ($job['work_mode'] ?? old('work_mode')) === 'hybrid' ? 'selected' : '' ?>>Hybrid</option>
                <option value="remote" <?= ($job['work_mode'] ?? old('work_mode')) === 'remote' ? 'selected' : '' ?>>Remote</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="location">Lokasi / Kota *</label>
            <input type="text" id="location" name="location" class="form-control" value="<?= e($job['location'] ?? old('location')) ?>" required placeholder="Jakarta / Bandung / Remote">
        </div>

        <div class="col-md-6">
            <label class="form-label d-block">Hari Kerja</label>
            <div class="d-flex flex-wrap gap-2">
                <?php foreach ($dayOptions as $d): ?>
                    <label class="ks-chip-check">
                        <input type="checkbox" class="form-check-input m-0" name="schedule_days[]" value="<?= e($d) ?>" <?= in_array($d, (array) $selectedDays, true) ? 'checked' : '' ?>>
                        <span><?= e($d) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="col-md-6">
            <label class="form-label d-block">Shift Kerja</label>
            <div class="d-flex flex-wrap gap-2">
                <?php foreach ($shiftOptions as $s): ?>
                    <label class="ks-chip-check">
                        <input type="checkbox" class="form-check-input m-0" name="schedule_shifts[]" value="<?= e($s) ?>" <?= in_array($s, (array) $selectedShifts, true) ? 'checked' : '' ?>>
                        <span><?= e($s) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-md-8">
            <label class="form-label" for="schedule_summary">Ringkasan Jadwal Kerja (Ditampilkan ke Mahasiswa) *</label>
            <input type="text" id="schedule_summary" name="schedule_summary" class="form-control" value="<?= e($job['schedule_summary'] ?? old('schedule_summary')) ?>" required placeholder="Contoh: Senin-Jumat Shift Sore (16.00 - 20.00 WIB)">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="hours_per_week">Estimasi Jam / Minggu</label>
            <input type="number" id="hours_per_week" name="hours_per_week" min="1" max="60" class="form-control" value="<?= e($job['hours_per_week'] ?? old('hours_per_week', '15')) ?>">
        </div>

        <div class="col-md-3">
            <label class="form-label" for="salary_min">Gaji Minimal (Rp)</label>
            <input type="number" id="salary_min" name="salary_min" min="0" class="form-control" value="<?= e($job['salary_min'] ?? old('salary_min')) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="salary_max">Gaji Maksimal (Rp)</label>
            <input type="number" id="salary_max" name="salary_max" min="0" class="form-control" value="<?= e($job['salary_max'] ?? old('salary_max')) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="salary_period">Periode Gaji</label>
            <select id="salary_period" name="salary_period" class="form-select">
                <?php foreach (['hour' => 'Per Jam', 'day' => 'Per Hari', 'week' => 'Per Minggu', 'month' => 'Per Bulan', 'project' => 'Per Proyek'] as $pVal => $pLbl): ?>
                    <option value="<?= e($pVal) ?>" <?= ($job['salary_period'] ?? old('salary_period', 'month')) === $pVal ? 'selected' : '' ?>><?= e($pLbl) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" id="is_salary_negotiable" name="is_salary_negotiable" value="1" <?= !empty($job['is_salary_negotiable']) ? 'checked' : '' ?>>
                <label class="form-check-label small" for="is_salary_negotiable">Gaji dapat dinegosiasikan</label>
            </div>
        </div>

        <div class="col-12">
            <label class="form-label" for="skills_text">Keterampilan Dibutuhkan (pisahkan dengan koma)</label>
            <input type="text" id="skills_text" name="skills_text" class="form-control" value="<?= e($jobSkillsText ?? old('skills_text')) ?>" placeholder="Contoh: PHP, MySQL, Komunikasi">
        </div>

        <div class="col-12">
            <label class="form-label" for="description">Deskripsi Pekerjaan *</label>
            <textarea id="description" name="description" rows="4" class="form-control" required><?= e($job['description'] ?? old('description')) ?></textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="responsibilities">Tanggung Jawab *</label>
            <textarea id="responsibilities" name="responsibilities" rows="4" class="form-control" required><?= e($job['responsibilities'] ?? old('responsibilities')) ?></textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="requirements">Persyaratan *</label>
            <textarea id="requirements" name="requirements" rows="4" class="form-control" required><?= e($job['requirements'] ?? old('requirements')) ?></textarea>
        </div>

        <div class="col-md-4">
            <label class="form-label" for="quota">Kuota Penerimaan</label>
            <input type="number" id="quota" name="quota" min="1" max="100" class="form-control" value="<?= e($job['quota'] ?? old('quota', '1')) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="deadline">Batas Waktu Lamaran</label>
            <input type="date" id="deadline" name="deadline" class="form-control" value="<?= e($job['deadline'] ?? old('deadline')) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="status">Status Publikasi</label>
            <select id="status" name="status" class="form-select" <?= ($job['status'] ?? '') === 'suspended' ? 'disabled' : '' ?>>
                <option value="active" <?= ($job['status'] ?? old('status', 'active')) === 'active' ? 'selected' : '' ?>>Aktif (Tayang)</option>
                <option value="draft" <?= ($job['status'] ?? old('status')) === 'draft' ? 'selected' : '' ?>>Draft</option>
                <option value="closed" <?= ($job['status'] ?? old('status')) === 'closed' ? 'selected' : '' ?>>Ditutup</option>
            </select>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-ks-primary px-4"><?= $isEdit ? 'Simpan Perubahan' : 'Terbitkan Lowongan' ?></button>
        <a href="<?= e(url('/company/jobs')) ?>" class="btn btn-ks-outline">Batal</a>
    </div>
</form>
