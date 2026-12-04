<?php $recentNotifications = $recentNotifications ?? []; ?>
<div class="row g-4">
    <div class="col-lg-5">
        <form action="<?= e(url('/admin/notifications')) ?>" method="POST" class="ks-surface-padded">
            <?= csrf_field() ?>
            <h2 class="h6 fw-bold mb-3">Kirim Pengumuman / Notifikasi</h2>
            <div class="mb-3">
                <label class="form-label" for="target_role">Target Penerima</label>
                <select id="target_role" name="target_role" class="form-select">
                    <option value="all">Semua Pengguna Aktif</option>
                    <option value="student">Semua Mahasiswa</option>
                    <option value="company">Semua Perusahaan / UMKM</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" for="title">Judul Notifikasi *</label>
                <input type="text" id="title" name="title" class="form-control" required placeholder="Contoh: Pembaruan Fitur Pencocokan Jadwal">
            </div>
            <div class="mb-3">
                <label class="form-label" for="message">Isi Pesan *</label>
                <textarea id="message" name="message" rows="4" class="form-control" required></textarea>
            </div>
            <button type="submit" class="btn btn-ks-primary w-100">Kirim Notifikasi</button>
        </form>
    </div>

    <div class="col-lg-7">
        <div class="ks-table-wrap">
            <div class="table-responsive">
                <table class="table ks-table">
                    <thead>
                        <tr>
                            <th>Penerima</th>
                            <th>Judul &amp; Pesan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($recentNotifications === []): ?>
                            <tr><td colspan="3" class="text-center py-4 text-muted-ks">Belum ada riwayat notifikasi.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recentNotifications as $rn): ?>
                                <tr>
                                    <td class="small">
                                        <div class="fw-semibold"><?= e($rn['user_name']) ?></div>
                                        <div class="text-muted-ks"><?= e($rn['user_role']) ?></div>
                                    </td>
                                    <td class="small">
                                        <div class="fw-bold"><?= e($rn['title']) ?></div>
                                        <div class="text-muted-ks"><?= e($rn['message']) ?></div>
                                    </td>
                                    <td>
                                        <span class="ks-badge <?= !empty($rn['is_read']) ? 'ks-badge-neutral' : 'ks-badge-blue' ?>">
                                            <?= !empty($rn['is_read']) ? 'Dibaca' : 'Belum' ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
