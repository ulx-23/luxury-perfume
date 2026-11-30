<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form action="<?= base_url('admin/system') ?>" method="get" class="d-flex gap-2">
        <input type="text" name="module" value="<?= esc($module) ?>" class="form-control form-control-sm" placeholder="Filter modul (auth, orders, inventory...)">
        <button type="submit" class="btn btn-sm btn-outline-dark">Filter</button>
    </form>

    <a href="<?= base_url('admin/system/backup') ?>" class="btn btn-sm btn-dark">
        <i class="bi bi-cloud-arrow-down me-1"></i> Download Backup Database (.SQL)
    </a>
</div>

<div class="bg-white border rounded-3 p-3">
    <h2 class="h6 fw-bold mb-3">Log Audit Aktivitas Sistem & Administrator</h2>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr><th>Waktu</th><th>Pengguna & Role</th><th>Modul</th><th>Aksi</th><th>Deskripsi</th><th>IP Address</th></tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $lg): ?>
                    <tr>
                        <td class="text-nowrap"><?= esc($lg['created_at']) ?></td>
                        <td><strong><?= esc($lg['user_name']) ?></strong><br><span class="text-muted"><?= esc($lg['user_role']) ?></span></td>
                        <td><span class="badge bg-secondary"><?= esc($lg['module']) ?></span></td>
                        <td><code><?= esc($lg['action']) ?></code></td>
                        <td><?= esc($lg['description']) ?></td>
                        <td><?= esc($lg['ip_address']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        <?= $pager->links('audit', 'luxury_pager') ?>
    </div>
</div>

<?= $this->endSection() ?>
