<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<!-- Filter Bar (PRD 3.3) -->
<form action="<?= base_url('admin/orders') ?>" method="get" class="bg-white border rounded-3 p-3 mb-4 row g-2 align-items-end">
    <div class="col-md-3">
        <label class="form-label small fw-semibold mb-1">Cari No. Pesanan / Pelanggan</label>
        <input type="text" name="q" value="<?= esc($filters['q']) ?>" class="form-control form-control-sm" placeholder="LP-... atau nama">
    </div>
    <div class="col-md-2">
        <label class="form-label small fw-semibold mb-1">Status Pesanan</label>
        <select name="order_status" class="form-select form-select-sm">
            <option value="">Semua Status</option>
            <?php foreach (['awaiting_payment','awaiting_confirmation','payment_success','processing','packed','shipped','in_transit','delivered','completed','cancelled'] as $st): ?>
                <option value="<?= $st ?>" <?= $filters['order_status'] === $st ? 'selected' : '' ?>><?= esc(order_status_label($st)) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label small fw-semibold mb-1">Metode Bayar</label>
        <select name="payment_method" class="form-select form-select-sm">
            <option value="">Midtrans & COD</option>
            <option value="midtrans" <?= $filters['payment_method'] === 'midtrans' ? 'selected' : '' ?>>Midtrans</option>
            <option value="cod" <?= $filters['payment_method'] === 'cod' ? 'selected' : '' ?>>COD</option>
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label small fw-semibold mb-1">Dari Tanggal</label>
        <input type="date" name="start_date" value="<?= esc($filters['start_date']) ?>" class="form-control form-control-sm">
    </div>
    <div class="col-md-2">
        <label class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
        <input type="date" name="end_date" value="<?= esc($filters['end_date']) ?>" class="form-control form-control-sm">
    </div>
    <div class="col-md-1 d-grid">
        <button type="submit" class="btn btn-sm btn-dark">Filter</button>
    </div>
</form>

<div class="bg-white border rounded-3 p-3">
    <?php if (empty($orders)): ?>
        <p class="text-muted small text-center py-4 mb-0">Tidak ada data pesanan yang cocok dengan filter.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Waktu</th>
                        <th>Pelanggan & Kota</th>
                        <th>Metode</th>
                        <th>Status Pembayaran</th>
                        <th>Status Pesanan</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td class="fw-bold"><?= esc($o['order_number']) ?></td>
                            <td><?= date('d M Y H:i', strtotime($o['created_at'])) ?></td>
                            <td>
                                <div class="fw-semibold"><?= esc($o['recipient_name']) ?></div>
                                <div class="text-muted" style="font-size:0.74rem;"><?= esc($o['city']) ?>, <?= esc($o['province']) ?></div>
                            </td>
                            <td><span class="badge bg-dark"><?= strtoupper(esc($o['payment_method'])) ?></span></td>
                            <td><?= payment_status_badge($o['payment_status']) ?></td>
                            <td><?= order_status_badge($o['order_status']) ?></td>
                            <td class="text-end fw-bold"><?= format_rupiah($o['grand_total']) ?></td>
                            <td class="text-end">
                                <a href="<?= base_url('admin/orders/' . (int) $o['id']) ?>" class="btn btn-sm btn-dark py-1 px-2">Detail & Proses</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            <?= $pager->links('admin_orders', 'luxury_pager') ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
