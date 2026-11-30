<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-3">
            <?= view('customer/_sidebar') ?>
        </div>
        <div class="col-lg-9">
            <div class="bg-white border rounded-4 p-4 shadow-sm mb-4">
                <div class="lp-eyebrow">Portal Pelanggan</div>
                <h1 class="h3 font-serif fw-bold mb-3">Halo, <?= esc($currentUser['full_name'] ?? '') ?></h1>

                <div class="row g-3">
                    <div class="col-6 col-md-4">
                        <a href="<?= base_url('account/orders?tab=awaiting_payment') ?>" class="d-block p-3 rounded-3 border bg-light text-center">
                            <div class="fs-3 fw-bold text-warning-emphasis"><?= (int) $counts['awaiting_payment'] ?></div>
                            <div class="small text-muted">Menunggu Pembayaran / Konfirmasi</div>
                        </a>
                    </div>
                    <div class="col-6 col-md-4">
                        <a href="<?= base_url('account/orders?tab=processing') ?>" class="d-block p-3 rounded-3 border bg-light text-center">
                            <div class="fs-3 fw-bold text-info-emphasis"><?= (int) $counts['processing'] ?></div>
                            <div class="small text-muted">Sedang Diproses / Dikemas</div>
                        </a>
                    </div>
                    <div class="col-6 col-md-4">
                        <a href="<?= base_url('account/orders?tab=shipped') ?>" class="d-block p-3 rounded-3 border bg-light text-center">
                            <div class="fs-3 fw-bold text-primary"><?= (int) $counts['shipped'] ?></div>
                            <div class="small text-muted">Dalam Pengiriman</div>
                        </a>
                    </div>
                    <div class="col-6 col-md-6">
                        <a href="<?= base_url('account/orders?tab=completed') ?>" class="d-block p-3 rounded-3 border bg-light text-center">
                            <div class="fs-4 fw-bold text-success"><?= (int) $counts['completed'] ?></div>
                            <div class="small text-muted">Pesanan Selesai</div>
                        </a>
                    </div>
                    <div class="col-6 col-md-6">
                        <a href="<?= base_url('account/orders?tab=cancelled') ?>" class="d-block p-3 rounded-3 border bg-light text-center">
                            <div class="fs-4 fw-bold text-danger"><?= (int) $counts['cancelled'] ?></div>
                            <div class="small text-muted">Pesanan Dibatalkan</div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="bg-white border rounded-4 p-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 font-serif fw-bold mb-0">Pesanan Terbaru Anda</h2>
                    <a href="<?= base_url('account/orders') ?>" class="small fw-semibold">Lihat Semua</a>
                </div>

                <?php if (empty($recentOrders)): ?>
                    <p class="text-muted small mb-0">Belum ada riwayat transaksi. <a href="<?= base_url('catalog') ?>" class="fw-bold">Mulai belanja parfum sekarang</a>.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle small mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No. Pesanan</th>
                                    <th>Tanggal</th>
                                    <th>Metode</th>
                                    <th>Pembayaran</th>
                                    <th>Status</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentOrders as $ro): ?>
                                    <tr>
                                        <td class="fw-bold"><?= esc($ro['order_number']) ?></td>
                                        <td><?= date('d M Y H:i', strtotime($ro['created_at'])) ?></td>
                                        <td><span class="badge bg-dark"><?= strtoupper(esc($ro['payment_method'])) ?></span></td>
                                        <td><?= payment_status_badge($ro['payment_status']) ?></td>
                                        <td><?= order_status_badge($ro['order_status']) ?></td>
                                        <td class="fw-bold"><?= format_rupiah($ro['grand_total']) ?></td>
                                        <td class="text-end">
                                            <a href="<?= base_url('account/orders/' . esc($ro['order_number'])) ?>" class="btn btn-sm btn-outline-luxury py-1 px-2">Detail</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
