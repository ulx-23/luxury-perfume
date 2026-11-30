<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="btn-group btn-group-sm">
        <a href="<?= base_url('admin/inventory') ?>" class="btn <?= $filter === '' ? 'btn-dark' : 'btn-outline-secondary' ?>">Semua Variasi</a>
        <a href="<?= base_url('admin/inventory?filter=low') ?>" class="btn <?= $filter === 'low' ? 'btn-warning' : 'btn-outline-secondary' ?>">Stok Menipis</a>
        <a href="<?= base_url('admin/inventory?filter=out') ?>" class="btn <?= $filter === 'out' ? 'btn-danger' : 'btn-outline-secondary' ?>">Produk Habis</a>
    </div>
    <form action="<?= base_url('admin/inventory/release-expired') ?>" method="post">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-sm btn-outline-dark">
            <i class="bi bi-arrow-repeat me-1"></i> Lepaskan Reservasi Kedaluwarsa
        </button>
    </form>
</div>

<div class="row g-4 mb-4">
    <!-- Stock Adjustment Form (PRD 3.7) -->
    <div class="col-lg-4">
        <div class="bg-white border rounded-3 p-4">
            <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">Catat Mutasi Stok (Masuk / Keluar / Penyesuaian)</h2>
            <form action="<?= base_url('admin/inventory/adjust') ?>" method="post" class="d-grid gap-2">
                <?= csrf_field() ?>
                <div>
                    <label class="form-label small fw-semibold mb-1">Pilih Variasi Parfum *</label>
                    <select name="variant_id" required class="form-select form-select-sm">
                        <?php foreach ($variants as $v): ?>
                            <option value="<?= (int) $v['id'] ?>"><?= esc($v['sku']) ?> — <?= esc($v['product_name']) ?> (<?= esc($v['variant_name']) ?> | Stok: <?= (int) $v['stock'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row g-2">
                    <div class="col-7">
                        <label class="form-label small fw-semibold mb-1">Tipe Mutasi *</label>
                        <select name="movement_type" class="form-select form-select-sm" required>
                            <option value="in">Stok Masuk (+)</option>
                            <option value="out">Stok Keluar (-)</option>
                            <option value="adjustment">Penyesuaian Stok Akhir (=)</option>
                        </select>
                    </div>
                    <div class="col-5">
                        <label class="form-label small fw-semibold mb-1">Jumlah *</label>
                        <input type="number" name="quantity" min="0" value="10" required class="form-control form-control-sm">
                    </div>
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Kode Referensi PO / Opname</label>
                    <input type="text" name="reference_code" class="form-control form-control-sm" placeholder="Contoh: PO-2026-01">
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Catatan Mutasi</label>
                    <input type="text" name="notes" class="form-control form-control-sm" placeholder="Restock distributor resmi">
                </div>
                <button type="submit" class="btn btn-dark btn-sm py-2 mt-1">Simpan Mutasi Persediaan</button>
            </form>
        </div>
    </div>

    <!-- Variants Stock Table -->
    <div class="col-lg-8">
        <div class="bg-white border rounded-3 p-3">
            <h2 class="h6 fw-bold mb-3">Status Persediaan Berdasarkan Variasi Ukuran</h2>
            <div class="table-responsive" style="max-height:360px;overflow-y:auto;">
                <table class="table table-sm align-middle small mb-0">
                    <thead class="table-light">
                        <tr><th>SKU</th><th>Parfum & Ukuran</th><th class="text-center">Tersedia</th><th class="text-center">Direservasi</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($variants as $v): ?>
                            <tr>
                                <td><code><?= esc($v['sku']) ?></code></td>
                                <td><strong><?= esc($v['product_name']) ?></strong> (<?= esc($v['variant_name']) ?>)</td>
                                <td class="text-center fw-bold"><?= (int) $v['stock'] ?></td>
                                <td class="text-center"><?= (int) $v['reserved_stock'] ?></td>
                                <td>
                                    <?php if ((int) $v['stock'] <= 0): ?>
                                        <span class="badge bg-danger">HABIS</span>
                                    <?php elseif ((int) $v['stock'] <= (int) $v['low_stock_threshold']): ?>
                                        <span class="badge bg-warning text-dark">MENIPIS</span>
                                    <?php else: ?>
                                        <span class="badge bg-success-subtle text-success-emphasis">AMAN</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Stock Movement History & Reservations -->
<div class="bg-white border rounded-3 p-4 mb-4">
    <h2 class="h6 fw-bold mb-3">Riwayat Perubahan Stok (Inventory Movement Ledger)</h2>
    <div class="table-responsive">
        <table class="table table-sm align-middle small mb-0">
            <thead class="table-light">
                <tr><th>Waktu</th><th>Tipe</th><th>Parfum / Variasi</th><th>Perubahan</th><th>Sebelum → Sesudah</th><th>Referensi & Catatan</th></tr>
            </thead>
            <tbody>
                <?php foreach ($movements as $m): ?>
                    <tr>
                        <td><?= esc($m['created_at']) ?></td>
                        <td><span class="badge bg-secondary"><?= strtoupper(esc($m['movement_type'])) ?></span></td>
                        <td><?= esc($m['product_name']) ?> (<?= esc($m['variant_name'] ?? '-') ?>)</td>
                        <td class="fw-bold <?= (int) $m['quantity'] >= 0 ? 'text-success' : 'text-danger' ?>"><?= (int) $m['quantity'] >= 0 ? '+' . (int) $m['quantity'] : (int) $m['quantity'] ?></td>
                        <td><?= (int) $m['stock_before'] ?> → <strong><?= (int) $m['stock_after'] ?></strong></td>
                        <td><code><?= esc($m['reference_code'] ?? '-') ?></code> • <?= esc($m['notes'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
