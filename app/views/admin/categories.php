<?php $categories = $categories ?? []; ?>
<div class="row g-4">
    <div class="col-lg-4">
        <form action="<?= e(url('/admin/categories')) ?>" method="POST" class="ks-surface-padded">
            <?= csrf_field() ?>
            <h2 class="h6 fw-bold mb-3">Tambah Kategori Baru</h2>
            <div class="mb-3">
                <label class="form-label" for="name">Nama Kategori *</label>
                <input type="text" id="name" name="name" class="form-control" required placeholder="Contoh: Riset & Survei">
            </div>
            <div class="mb-3">
                <label class="form-label" for="icon">Class Bootstrap Icon</label>
                <input type="text" id="icon" name="icon" class="form-control" value="bi-briefcase" placeholder="bi-code-slash">
            </div>
            <div class="mb-3">
                <label class="form-label" for="description">Deskripsi Singkat</label>
                <input type="text" id="description" name="description" class="form-control">
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                <label class="form-check-label small" for="is_active">Aktif ditampilkan</label>
            </div>
            <button type="submit" class="btn btn-ks-primary w-100">Tambah Kategori</button>
        </form>
    </div>

    <div class="col-lg-8">
        <div class="ks-table-wrap">
            <div class="table-responsive">
                <table class="table ks-table">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Lowongan</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td>
                                    <form action="<?= e(url('/admin/categories/' . (int) $cat['id'] . '/update')) ?>" method="POST" class="row g-2 align-items-center">
                                        <?= csrf_field() ?>
                                        <div class="col-sm-5">
                                            <input type="text" name="name" class="form-control form-control-sm" value="<?= e($cat['name']) ?>" required>
                                        </div>
                                        <div class="col-sm-3">
                                            <input type="text" name="icon" class="form-control form-control-sm" value="<?= e($cat['icon']) ?>">
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_active" value="1" <?= !empty($cat['is_active']) ? 'checked' : '' ?>>
                                                <label class="form-check-label small">Aktif</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <button type="submit" class="btn btn-sm btn-ks-outline">Simpan</button>
                                        </div>
                                    </form>
                                </td>
                                <td class="small fw-bold"><?= (int) $cat['total_jobs'] ?></td>
                                <td>
                                    <span class="ks-badge <?= !empty($cat['is_active']) ? 'ks-badge-success' : 'ks-badge-neutral' ?>">
                                        <?= !empty($cat['is_active']) ? 'Aktif' : 'Nonaktif' ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <form action="<?= e(url('/admin/categories/' . (int) $cat['id'] . '/delete')) ?>" method="POST" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm="Hapus kategori ini?">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
