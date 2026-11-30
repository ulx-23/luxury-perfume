<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<!-- Period Filter Toolbar -->
<div class="adm-card p-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="d-flex flex-wrap gap-1">
        <?php
        $periods = [
            'today' => 'Hari Ini',
            'week'  => 'Minggu Ini',
            'month' => 'Bulan Ini',
            'year'  => 'Tahun Ini',
            'all'   => 'Semua Waktu',
        ];
        ?>
        <?php foreach ($periods as $pk => $pl): ?>
            <a href="<?= base_url('admin?period=' . $pk) ?>" class="btn btn-sm <?= $range['period'] === $pk ? 'btn-adm-primary' : 'btn-outline-secondary' ?>">
                <?= esc($pl) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <form action="<?= base_url('admin') ?>" method="get" class="d-flex flex-wrap align-items-center gap-2">
        <input type="hidden" name="period" value="custom">
        <input type="date" name="start_date" value="<?= esc($range['start_date']) ?>" class="form-control form-control-sm" style="width:auto;">
        <span class="small text-muted">–</span>
        <input type="date" name="end_date" value="<?= esc($range['end_date']) ?>" class="form-control form-control-sm" style="width:auto;">
        <button type="submit" class="btn btn-sm btn-adm-primary">Terapkan</button>
    </form>
</div>

<!-- All 8 Required Executive KPI Cards (Section 9.1) -->
<?php $k = $stats['kpis']; ?>
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted text-uppercase" style="font-size:0.7rem;letter-spacing:0.1em;">Total Revenue</div>
                    <div class="fs-4 fw-bold mt-1"><?= format_rupiah($k['total_sales']) ?></div>
                </div>
                <span class="kpi-icon"><i class="bi bi-cash-stack"></i></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted text-uppercase" style="font-size:0.7rem;letter-spacing:0.1em;">Total Orders</div>
                    <div class="fs-4 fw-bold mt-1"><?= (int) $k['total_transactions'] ?></div>
                </div>
                <span class="kpi-icon"><i class="bi bi-bag-check"></i></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted text-uppercase" style="font-size:0.7rem;letter-spacing:0.1em;">Total Customers</div>
                    <div class="fs-4 fw-bold mt-1"><?= (int) $k['total_customers'] ?></div>
                </div>
                <span class="kpi-icon"><i class="bi bi-people"></i></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted text-uppercase" style="font-size:0.7rem;letter-spacing:0.1em;">Total Products</div>
                    <div class="fs-4 fw-bold mt-1"><?= (int) $k['total_products'] ?></div>
                </div>
                <span class="kpi-icon"><i class="bi bi-droplet-half"></i></span>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted text-uppercase" style="font-size:0.7rem;letter-spacing:0.1em;">Pending Payments</div>
                    <div class="fs-4 fw-bold mt-1"><?= (int) $k['awaiting_payment'] ?></div>
                </div>
                <span class="kpi-icon"><i class="bi bi-hourglass-split"></i></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted text-uppercase" style="font-size:0.7rem;letter-spacing:0.1em;">COD Orders</div>
                    <div class="fs-4 fw-bold mt-1"><?= (int) $k['cod_orders'] ?></div>
                </div>
                <span class="kpi-icon"><i class="bi bi-truck"></i></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted text-uppercase" style="font-size:0.7rem;letter-spacing:0.1em;">Completed Orders</div>
                    <div class="fs-4 fw-bold mt-1 text-success"><?= (int) $k['completed_orders'] ?></div>
                </div>
                <span class="kpi-icon"><i class="bi bi-check2-circle"></i></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted text-uppercase" style="font-size:0.7rem;letter-spacing:0.1em;">Low Stock Variants</div>
                    <div class="fs-4 fw-bold mt-1 text-danger"><?= (int) $k['low_stock_count'] ?></div>
                </div>
                <span class="kpi-icon"><i class="bi bi-exclamation-diamond"></i></span>
            </div>
        </div>
    </div>
</div>

<!-- Analytics Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="adm-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 font-serif fw-bold mb-0">Sales Revenue Performance</h2>
                <span class="small text-muted"><?= esc($range['start_date']) ?> – <?= esc($range['end_date']) ?></span>
            </div>
            <div style="height: 270px;"><canvas id="salesChart"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="adm-card p-4 h-100">
            <h2 class="h5 font-serif fw-bold mb-3">Payment Method Distribution</h2>
            <div style="height: 220px;"><canvas id="paymentMethodChart"></canvas></div>
            <?php if (! empty($stats['order_status_breakdown'])): ?>
                <div class="border-top pt-3 mt-3 small">
                    <div class="fw-semibold mb-1">Order Statistics:</div>
                    <div class="d-flex flex-wrap gap-1">
                        <?php foreach ($stats['order_status_breakdown'] as $osb): ?>
                            <span class="badge bg-light text-dark border"><?= esc(order_status_label($osb['order_status'])) ?>: <?= (int) $osb['cnt'] ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Top Selling Products & Low Stock Alerts -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="adm-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 font-serif fw-bold mb-0">Top Selling Creations</h2>
                <a href="<?= base_url('admin/products') ?>" class="small text-decoration-underline">Kelola Produk</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle small mb-0">
                    <thead><tr><th>Parfum</th><th>Terjual</th><th>Stok</th><th class="text-end">Harga</th></tr></thead>
                    <tbody>
                        <?php foreach ($stats['best_sellers'] as $bs): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?= media_url($bs['main_image']) ?>" alt="" class="rounded-1 border" style="width:36px;height:44px;object-fit:cover;">
                                        <div>
                                            <div class="fw-semibold"><?= esc($bs['name']) ?></div>
                                            <div class="text-muted" style="font-size:0.72rem;"><?= esc($bs['brand_name'] ?? '') ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-bold"><?= (int) $bs['sold_count'] ?></td>
                                <td><?= (int) $bs['stock'] ?></td>
                                <td class="text-end"><?= format_rupiah($bs['base_price']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="adm-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 font-serif fw-bold mb-0">Low Stock & Depleted Variants</h2>
                <a href="<?= base_url('admin/inventory') ?>" class="small text-decoration-underline">Buka Gudang</a>
            </div>
            <?php if (empty($stats['low_stock_variants'])): ?>
                <p class="small text-muted mb-0">Seluruh variasi stok berada dalam batas aman.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm align-middle small mb-0">
                        <thead><tr><th>SKU</th><th>Parfum & Ukuran</th><th>Sisa</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php foreach ($stats['low_stock_variants'] as $lv): ?>
                                <tr>
                                    <td><code><?= esc($lv['sku']) ?></code></td>
                                    <td><?= esc($lv['product_name']) ?> (<?= esc($lv['variant_name']) ?>)</td>
                                    <td class="fw-bold"><?= (int) $lv['stock'] ?></td>
                                    <td><?= (int) $lv['stock'] <= 0 ? '<span class="badge bg-danger">HABIS</span>' : '<span class="badge bg-warning text-dark">MENIPIS</span>' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Recent Transactions & Recent Customers -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="adm-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 font-serif fw-bold mb-0">Recent Transactions</h2>
                <a href="<?= base_url('admin/orders') ?>" class="btn btn-sm btn-outline-dark">Semua Pesanan</a>
            </div>
            <?php if (empty($stats['recent_orders'])): ?>
                <p class="text-muted small mb-0">Belum terdapat transaksi pada database.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead>
                            <tr><th>Order #</th><th>Penerima</th><th>Metode</th><th>Bayar</th><th>Status</th><th class="text-end">Total</th><th></th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($stats['recent_orders'] as $ro): ?>
                                <tr>
                                    <td class="fw-bold"><?= esc($ro['order_number']) ?></td>
                                    <td><?= esc($ro['recipient_name']) ?></td>
                                    <td><span class="badge bg-dark"><?= strtoupper(esc($ro['payment_method'])) ?></span></td>
                                    <td><?= payment_status_badge($ro['payment_status']) ?></td>
                                    <td><?= order_status_badge($ro['order_status']) ?></td>
                                    <td class="text-end fw-bold"><?= format_rupiah($ro['grand_total']) ?></td>
                                    <td class="text-end"><a href="<?= base_url('admin/orders/' . (int) $ro['id']) ?>" class="btn btn-sm btn-adm-primary py-0 px-2">Detail</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="adm-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 font-serif fw-bold mb-0">Recent Customers</h2>
                <a href="<?= base_url('admin/customers') ?>" class="small text-decoration-underline">Semua</a>
            </div>
            <div class="d-grid gap-3">
                <?php foreach (($stats['recent_customers'] ?? []) as $rc): ?>
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 small">
                        <div class="overflow-hidden">
                            <div class="fw-semibold text-truncate"><?= esc($rc['full_name']) ?></div>
                            <div class="text-muted text-truncate" style="font-size:0.74rem;"><?= esc($rc['email']) ?></div>
                        </div>
                        <span class="badge bg-light text-dark border"><?= (int) $rc['orders_count'] ?> order</span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const dailyData = <?= json_encode($stats['daily_sales']) ?>;
    const paySplit = <?= json_encode($stats['payment_split']) ?>;

    const salesCtx = document.getElementById('salesChart');
    if (salesCtx) {
        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: dailyData.length ? dailyData.map(d => d.trx_date) : ['Belum ada transaksi lunas'],
                datasets: [{
                    label: 'Revenue (IDR)',
                    data: dailyData.length ? dailyData.map(d => Number(d.revenue)) : [0],
                    borderColor: '#C6A36B',
                    backgroundColor: 'rgba(198, 163, 107, 0.14)',
                    fill: true,
                    tension: 0.35
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    }

    const payCtx = document.getElementById('paymentMethodChart');
    if (payCtx) {
        new Chart(payCtx, {
            type: 'doughnut',
            data: {
                labels: paySplit.length ? paySplit.map(p => String(p.payment_method).toUpperCase()) : ['MIDTRANS', 'COD'],
                datasets: [{
                    data: paySplit.length ? paySplit.map(p => Number(p.total_count)) : [0, 0],
                    backgroundColor: ['#151515', '#C6A36B', '#38291F']
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    }
});
</script>
<?= $this->endSection() ?>
