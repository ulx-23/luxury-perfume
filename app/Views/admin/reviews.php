<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="btn-group btn-group-sm mb-3">
    <a href="<?= base_url('admin/reviews') ?>" class="btn <?= $filter === '' ? 'btn-dark' : 'btn-outline-secondary' ?>">Semua Ulasan</a>
    <a href="<?= base_url('admin/reviews?filter=approved') ?>" class="btn <?= $filter === 'approved' ? 'btn-success' : 'btn-outline-secondary' ?>">Disetujui</a>
    <a href="<?= base_url('admin/reviews?filter=reported') ?>" class="btn <?= $filter === 'reported' ? 'btn-danger' : 'btn-outline-secondary' ?>">Dilaporkan</a>
    <a href="<?= base_url('admin/reviews?filter=rejected') ?>" class="btn <?= $filter === 'rejected' ? 'btn-secondary' : 'btn-outline-secondary' ?>">Ditolak</a>
</div>

<div class="bg-white border rounded-3 p-4">
    <?php if (empty($reviews)): ?>
        <p class="text-muted small mb-0">Belum ada ulasan pada kategori ini.</p>
    <?php else: ?>
        <div class="d-grid gap-3">
            <?php foreach ($reviews as $rv): ?>
                <div class="border rounded-3 p-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                        <div>
                            <strong><?= esc($rv['customer_name']) ?></strong> untuk <strong><?= esc($rv['product_name']) ?></strong>
                            <span class="badge bg-light text-dark border ms-1">Pesanan <?= esc($rv['order_number']) ?></span>
                            <?php if ((int) $rv['is_reported'] === 1): ?>
                                <span class="badge bg-danger ms-1">Dilaporkan: <?= esc($rv['report_reason']) ?></span>
                            <?php endif; ?>
                            <div class="text-warning small mt-1">
                                <?php for ($i = 1; $i <= 5; $i++): ?><i class="bi <?= $i <= (int) $rv['rating'] ? 'bi-star-fill' : 'bi-star' ?>"></i><?php endfor; ?>
                                <span class="text-muted ms-2"><?= esc($rv['created_at']) ?></span>
                            </div>
                        </div>
                        <span class="badge bg-dark"><?= strtoupper(esc($rv['status'])) ?></span>
                    </div>

                    <p class="small my-2"><?= esc($rv['review_text']) ?></p>

                    <form action="<?= base_url('admin/reviews/moderate/' . (int) $rv['id']) ?>" method="post" class="row g-2 align-items-center mt-2 pt-2 border-top">
                        <?= csrf_field() ?>
                        <div class="col-md-3">
                            <select name="status" class="form-select form-select-sm">
                                <option value="approved" <?= $rv['status'] === 'approved' ? 'selected' : '' ?>>Approved (Tampil Publik)</option>
                                <option value="rejected" <?= $rv['status'] === 'rejected' ? 'selected' : '' ?>>Rejected (Sembunyikan)</option>
                            </select>
                        </div>
                        <div class="col-md-7">
                            <input type="text" name="admin_reply" value="<?= esc($rv['admin_reply'] ?? '') ?>" class="form-control form-control-sm" placeholder="Balasan resmi dari admin toko (opsional)">
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-sm btn-dark">Simpan</button>
                        </div>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
