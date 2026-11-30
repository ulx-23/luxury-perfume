<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-3"><?= view('customer/_sidebar') ?></div>
        <div class="col-lg-9">
            <div class="bg-white border rounded-4 p-4 shadow-sm">
                <h1 class="h4 font-serif fw-bold mb-3">Daftar Pesanan Saya</h1>

                <!-- Filter Tabs -->
                <ul class="nav nav-pills gap-1 mb-4 small">
                    <?php
                    $tabs = [
                        'all'              => 'Semua Pesanan',
                        'awaiting_payment' => 'Menunggu Pembayaran',
                        'processing'       => 'Sedang Diproses',
                        'shipped'          => 'Dikirim',
                        'completed'        => 'Selesai',
                        'cancelled'        => 'Dibatalkan',
                    ];
                    ?>
                    <?php foreach ($tabs as $tKey => $tLabel): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $tab === $tKey ? 'bg-dark text-white' : 'bg-light text-dark border' ?>" href="<?= base_url('account/orders' . ($tKey === 'all' ? '' : '?tab=' . $tKey)) ?>">
                                <?= esc($tLabel) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <?php if (empty($orders)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        Tidak ada pesanan pada kategori status ini.
                    </div>
                <?php else: ?>
                    <div class="d-grid gap-3">
                        <?php foreach ($orders as $o): ?>
                            <div class="border rounded-3 p-3">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-2 mb-2 border-bottom">
                                    <div>
                                        <span class="fw-bold"><?= esc($o['order_number']) ?></span>
                                        <span class="small text-muted ms-2"><?= date('d M Y H:i', strtotime($o['created_at'])) ?> WIB</span>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <?= payment_status_badge($o['payment_status']) ?>
                                        <?= order_status_badge($o['order_status']) ?>
                                    </div>
                                </div>
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <div class="small">
                                        Metode: <strong><?= strtoupper(esc($o['payment_method'])) ?></strong> • Total Tagihan: <strong class="fs-6"><?= format_rupiah($o['grand_total']) ?></strong>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <?php if ($o['payment_method'] === 'midtrans' && in_array($o['payment_status'], ['unpaid', 'pending'], true) && $o['order_status'] !== 'cancelled'): ?>
                                            <a href="<?= base_url('checkout/pay/' . esc($o['order_number'])) ?>" class="btn btn-sm btn-gold">Bayar Sekarang</a>
                                        <?php endif; ?>
                                        <a href="<?= base_url('account/orders/' . esc($o['order_number'])) ?>" class="btn btn-sm btn-outline-luxury">Detail & Lacak</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-4">
                        <?= $pager->links('orders', 'luxury_pager') ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
