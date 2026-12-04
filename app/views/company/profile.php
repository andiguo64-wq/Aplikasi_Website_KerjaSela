<?php
$company = $company ?? [];
$verifStatus = $company['verification_status'] ?? 'unverified';
?>
<div class="row g-4">
    <div class="col-lg-8">
        <form action="<?= e(url('/company/profile')) ?>" method="POST" enctype="multipart/form-data" class="ks-surface-padded">
            <?= csrf_field() ?>
            <h2 class="h6 fw-bold mb-3">Profil Perusahaan / UMKM</h2>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="company_name">Nama Perusahaan / UMKM *</label>
                    <input type="text" id="company_name" name="company_name" class="form-control" value="<?= e($company['company_name'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="pic_name">Nama PIC / HR *</label>
                    <input type="text" id="pic_name" name="pic_name" class="form-control" value="<?= e($company['pic_name'] ?? '') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="industry">Bidang Industri</label>
                    <input type="text" id="industry" name="industry" class="form-control" value="<?= e($company['industry'] ?? '') ?>" placeholder="F&B, Teknologi, Edukasi">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="company_size">Skala Tim</label>
                    <select id="company_size" name="company_size" class="form-select">
                        <option value="">Pilih skala</option>
                        <?php foreach (['1-10 Karyawan', '11-50 Karyawan', '51-200 Karyawan', '200+ Karyawan'] as $sz): ?>
                            <option value="<?= e($sz) ?>" <?= ($company['company_size'] ?? '') === $sz ? 'selected' : '' ?>><?= e($sz) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="city">Kota *</label>
                    <input type="text" id="city" name="city" class="form-control" value="<?= e($company['city'] ?? '') ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label" for="address">Alamat Lengkap</label>
                    <input type="text" id="address" name="address" class="form-control" value="<?= e($company['address'] ?? '') ?>" placeholder="Jalan, Kecamatan, Kota">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="contact_email">Email Kontak</label>
                    <input type="email" id="contact_email" name="contact_email" class="form-control" value="<?= e($company['contact_email'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="contact_phone">Telepon / WhatsApp *</label>
                    <input type="text" id="contact_phone" name="contact_phone" class="form-control" value="<?= e($company['contact_phone'] ?? '') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="website">Website (Opsional)</label>
                    <input type="url" id="website" name="website" class="form-control" value="<?= e($company['website'] ?? '') ?>" placeholder="https://...">
                </div>
                <div class="col-12">
                    <label class="form-label" for="description">Deskripsi Perusahaan</label>
                    <textarea id="description" name="description" rows="4" class="form-control"><?= e($company['description'] ?? '') ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label" for="logo_file">Logo Perusahaan (PNG/JPG/WEBP, Maks 2 MB)</label>
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="ks-company-avatar">
                            <?php if (!empty($company['logo_path'])): ?>
                                <img src="<?= e(url('uploads/logos/' . $company['logo_path'])) ?>" alt="<?= e($company['company_name']) ?>">
                            <?php else: ?>
                                <?= e(ks_initials((string) ($company['company_name'] ?? 'KS'))) ?>
                            <?php endif; ?>
                        </div>
                        <input type="file" id="logo_file" name="logo_file" class="form-control" accept="image/png,image/jpeg,image/webp" data-max-bytes="<?= (int) ks_config('branding', 'site.max_logo_size_bytes', 2097152) ?>" data-accept-ext="png,jpg,jpeg,webp" data-feedback-target="logoFeedback">
                    </div>
                    <div id="logoFeedback" class="small text-muted-ks"></div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-ks-primary px-4">Simpan Profil Perusahaan</button>
            </div>
        </form>
    </div>

    <div class="col-lg-4" id="verifikasi">
        <div class="ks-surface-padded">
            <h2 class="h6 fw-bold mb-2">Verifikasi Perusahaan</h2>
            <div class="mb-3">
                <span class="ks-badge <?= status_badge_class((string) $verifStatus) ?>">
                    Status: <?= e(status_label_id((string) $verifStatus)) ?>
                </span>
            </div>

            <?php if (!empty($company['verification_note'])): ?>
                <div class="alert alert-info small">
                    <strong>Catatan Admin:</strong> <?= e($company['verification_note']) ?>
                </div>
            <?php endif; ?>

            <?php if ($verifStatus === 'verified'): ?>
                <div class="alert alert-success small mb-0">
                    <i class="bi bi-patch-check-fill me-1"></i> Perusahaan Anda telah terverifikasi pada <?= e(date('d M Y', strtotime((string) ($company['verified_at'] ?? 'now')))) ?>.
                </div>
            <?php else: ?>
                <form action="<?= e(url('/company/verification')) ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="verification_document_note">Keterangan Legalitas / Portofolio Usaha *</label>
                        <textarea id="verification_document_note" name="verification_document_note" rows="4" class="form-control" required minlength="10" placeholder="Cantumkan NIB/NPWP usaha, tautan media sosial resmi usaha, atau alamat lokasi usaha yang dapat diverifikasi admin..."><?= e($company['verification_document_note'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-ks-navy w-100" <?= $verifStatus === 'pending' ? 'disabled' : '' ?>>
                        <?= $verifStatus === 'pending' ? 'Menunggu Peninjauan Admin' : 'Ajukan Verifikasi Perusahaan' ?>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
