<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$reportTypes = [
    'sales'         => '1. Laporan Penjualan',
    'transactions'  => '2. Laporan Transaksi',
    'midtrans'      => '3. Pembayaran Midtrans',
    'cod'           => '4. Pembayaran COD',
    'bestsellers'   => '5. Produk Terlaris',
    'stock'         => '6. Laporan Stok',
    'customers'     => '7. Laporan Pelanggan',
    'cancellations' => '8. Laporan Pembatalan',
    'vouchers'      => '9. Laporan Voucher',
];

$queryBase = http_build_query(array_merge($filters, ['type' => $type]));
?>

<!-- 9 Report Tabs (PRD 3.11) -->
<div class="d-flex flex-wrap gap-1 mb-3">
    <?php foreach ($reportTypes as $rk => $rl): ?>
        <a href="<?= base_url('admin/reports?type=' . $rk . '&period=' . urlencode($filters['period'])) ?>"
           class="btn btn-sm <?= $type === $rk ? 'btn-dark' : 'btn-outline-secondary bg-white' ?>">
            <?= esc($rl) ?>
        </a>
    <?php endforeach; ?>
</div>

<!-- Filter & Export Toolbar -->
<div class="bg-white border rounded-3 p-3 mb-4">
    <form action="<?= base_url('admin/reports') ?>" method="get" class="row g-2 align-items-end">
        <input type="hidden" name="type" value="<?= esc($type) ?>">
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Periode</label>
            <select name="period" class="form-select form-select-sm">
                <option value="today" <?= $filters['period'] === 'today' ? 'selected' : '' ?>>Hari Ini</option>
                <option value="week" <?= $filters['period'] === 'week' ? 'selected' : '' ?>>Minggu Ini</option>
                <option value="month" <?= $filters['period'] === 'month' ? 'selected' : '' ?>>Bulan Ini</option>
                <option value="year" <?= $filters['period'] === 'year' ? 'selected' : '' ?>>Tahun Ini</option>
                <option value="all" <?= $filters['period'] === 'all' ? 'selected' : '' ?>>Semua Waktu</option>
                <option value="custom" <?= $filters['period'] === 'custom' ? 'selected' : '' ?>>Rentang Khusus</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" value="<?= esc($report['range']['start_date']) ?>" class="form-control form-control-sm">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" value="<?= esc($report['range']['end_date']) ?>" class="form-control form-control-sm">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Metode Pembayaran</label>
            <select name="payment_method" class="form-select form-select-sm">
                <option value="">Semua Metode</option>
                <option value="midtrans" <?= $filters['payment_method'] === 'midtrans' ? 'selected' : '' ?>>Midtrans</option>
                <option value="cod" <?= $filters['payment_method'] === 'cod' ? 'selected' : '' ?>>COD</option>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-dark px-3">Terapkan</button>
            <a href="<?= base_url('admin/reports?' . $queryBase . '&export=pdf') ?>" class="btn btn-sm btn-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
            </a>
            <a href="<?= base_url('admin/reports?' . $queryBase . '&export=excel') ?>" class="btn btn-sm btn-success">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export Excel
            </a>
            <a href="<?= base_url('admin/reports?' . $queryBase . '&export=print') ?>" target="_blank" class="btn btn-sm btn-outline-dark">
                <i class="bi bi-printer"></i>
            </a>
        </div>
    </form>
</div>

<!-- Report Table -->
<div class="bg-white border rounded-3 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h5 fw-bold mb-0"><?= esc($report['title']) ?></h2>
            <div class="small text-muted">Periode: <?= esc($report['range']['start_date']) ?> s/d <?= esc($report['range']['end_date']) ?></div>
        </div>
        <span class="badge bg-light text-dark border"><?= count($report['rows']) ?> Baris Data</span>
    </div>

    <?php if (empty($report['rows'])): ?>
        <p class="text-muted small py-4 text-center mb-0">Tidak terdapat data pada periode/filter yang dipilih.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-sm align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <?php foreach ($report['headers'] as $h): ?>
                            <th><?= esc($h) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($report['rows'] as $r): ?>
                        <tr>
                            <?php foreach ($r as $cell): ?>
                                <td><?= esc((string) $cell) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
