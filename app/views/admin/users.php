<?php
$users = $users ?? [];
$roleFilter = $roleFilter ?? '';
$statusFilter = $statusFilter ?? '';
$search = $search ?? '';
?>
<form action="<?= e(url('/admin/users')) ?>" method="GET" class="ks-surface-padded mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label" for="q">Cari Nama / Email / Kampus / Perusahaan</label>
            <input type="text" id="q" name="q" class="form-control" value="<?= e($search) ?>" placeholder="Kata kunci...">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="role">Role</label>
            <select id="role" name="role" class="form-select">
                <option value="">Semua Role</option>
                <option value="student" <?= $roleFilter === 'student' ? 'selected' : '' ?>>Mahasiswa</option>
                <option value="company" <?= $roleFilter === 'company' ? 'selected' : '' ?>>Perusahaan</option>
                <option value="admin" <?= $roleFilter === 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="status">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua</option>
                <option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Aktif</option>
                <option value="suspended" <?= $statusFilter === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                <option value="inactive" <?= $statusFilter === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-ks-primary flex-grow-1">Filter</button>
            <a href="<?= e(url('/admin/users')) ?>" class="btn btn-ks-outline">Reset</a>
        </div>
    </div>
</form>

<div class="ks-table-wrap">
    <div class="table-responsive">
        <table class="table ks-table">
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Role</th>
                    <th>Detail Profil</th>
                    <th>Status</th>
                    <th class="text-end">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td>
                            <div class="fw-bold"><?= e($u['name']) ?></div>
                            <div class="small text-muted-ks"><?= e($u['email']) ?></div>
                        </td>
                        <td><span class="ks-badge ks-badge-navy"><?= e(strtoupper((string) $u['role'])) ?></span></td>
                        <td class="small text-muted-ks">
                            <?php if ($u['role'] === 'student'): ?>
                                <?= e(($u['university'] ?: '-') . ' • ' . ($u['major'] ?: '-')) ?>
                            <?php elseif ($u['role'] === 'company'): ?>
                                <?= e(($u['company_name'] ?: '-') . ' (' . status_label_id((string) ($u['verification_status'] ?? 'unverified')) . ')') ?>
                            <?php else: ?>
                                Administrator Platform
                            <?php endif; ?>
                        </td>
                        <td><span class="ks-badge <?= status_badge_class((string) $u['status']) ?>"><?= e(status_label_id((string) $u['status'])) ?></span></td>
                        <td class="text-end">
                            <?php if ((int) $u['id'] !== (int) auth_user()['id']): ?>
                                <form action="<?= e(url('/admin/users/' . (int) $u['id'] . '/status')) ?>" method="POST" class="d-inline-flex gap-1">
                                    <?= csrf_field() ?>
                                    <?php if ($u['status'] === 'active'): ?>
                                        <input type="hidden" name="status" value="suspended">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm="Nonaktifkan akun <?= e($u['name']) ?>?">Nonaktifkan</button>
                                    <?php else: ?>
                                        <input type="hidden" name="status" value="active">
                                        <button type="submit" class="btn btn-sm btn-outline-success">Aktifkan</button>
                                    <?php endif; ?>
                                </form>
                            <?php else: ?>
                                <span class="small text-muted-ks">Akun Anda</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
