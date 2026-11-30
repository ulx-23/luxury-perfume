<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="container-luxury py-5" style="max-width: 960px;">
    <div class="text-center mb-4">
        <div class="lp-eyebrow">Concierge Shipment Tracking</div>
        <h1 class="display-6 font-serif mt-1 mb-2">Lacak Perjalanan Pesanan</h1>
        <p class="text-muted small">Masukkan nomor pesanan beserta email atau 4 digit akhir telepon penerima.</p>
    </div>

    <div class="bg-white border rounded-1 p-4 mb-4">
        <form action="<?= base_url('track-order') ?>" method="get" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold">Nomor Pesanan</label>
                <input type="text" name="order_number" value="<?= esc($orderNumber) ?>" required class="form-control" placeholder="LP-20261130-XXXXX">
            </div>
            <div class="col-md-5">
                <label class="form-label small fw-semibold">Email Penerima / 4 Digit Akhir No. HP</label>
                <input type="text" name="verify" value="<?= esc($verify) ?>" class="form-control" placeholder="Contoh: 6655 atau email@domain.com">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-luxury">Lacak</button>
            </div>
        </form>
        <?php if (! empty($searchError)): ?>
            <div class="alert alert-warning border-0 rounded-1 mt-3 mb-0 small"><i class="bi bi-info-circle me-1"></i><?= esc($searchError) ?></div>
        <?php endif; ?>
    </div>

    <?php if (! empty($order)): ?>
        <div class="bg-white border rounded-1 p-4 p-lg-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-4 mb-4 border-bottom">
                <div>
                    <div class="lp-eyebrow">Order Reference</div>
                    <h2 class="h3 font-serif mb-1"><?= esc($order['order_number']) ?></h2>
                    <div class="small text-muted">Tanggal Pesanan: <?= date('d M Y H:i', strtotime($order['created_at'])) ?> WIB</div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <?= payment_status_badge($order['payment_status']) ?>
                    <?= order_status_badge($order['order_status']) ?>
                </div>
            </div>

            <div class="row g-4 mb-4 small">
                <div class="col-md-6">
                    <div class="p-3 rounded-1 h-100" style="background:var(--lp-secondary);border:1px solid var(--lp-border);">
                        <div class="lp-eyebrow mb-2" style="font-size:0.65rem;">Informasi Pengiriman</div>
                        <div class="fw-semibold"><?= esc($order['recipient_name']) ?> • <?= esc($order['recipient_phone']) ?></div>
                        <div class="text-muted mt-1"><?= esc($order['full_address']) ?>, <?= esc($order['subdistrict']) ?>, <?= esc($order['district']) ?>, <?= esc($order['city']) ?>, <?= esc($order['province']) ?> <?= esc($order['postal_code']) ?></div>
                        <?php if (! empty($order['shipment'])): ?>
                            <hr class="my-2">
                            <div>Layanan Kurir: <strong><?= esc($order['shipment']['courier_name']) ?></strong></div>
                            <div class="mt-1">Nomor Resi:
                                <?php if (! empty($order['shipment']['tracking_number'])): ?>
                                    <code class="fw-bold fs-6"><?= esc($order['shipment']['tracking_number']) ?></code>
                                    <button type="button" class="btn btn-link btn-sm p-0 ms-1 text-dark" onclick="navigator.clipboard.writeText('<?= esc($order['shipment']['tracking_number']) ?>');window.lpNotify('success','Nomor resi disalin.');"><i class="bi bi-copy"></i></button>
                                <?php else: ?>
                                    <span class="text-muted">Menunggu penyerahan ke kurir</span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-1 h-100" style="background:var(--lp-secondary);border:1px solid var(--lp-border);">
                        <div class="lp-eyebrow mb-2" style="font-size:0.65rem;">Informasi Pembayaran</div>
                        <div>Metode Pembayaran: <strong><?= strtoupper(esc($order['payment_method'])) ?></strong></div>
                        <div>Status Pembayaran: <strong><?= esc(payment_status_label($order['payment_status'])) ?></strong></div>
                        <div class="mt-1">Total Tagihan: <strong class="fs-5 tabular-nums"><?= format_rupiah($order['grand_total']) ?></strong></div>
                    </div>
                </div>
            </div>

            <div class="lp-eyebrow mb-1">Journey Timeline</div>
            <h3 class="h5 font-serif mb-3">Riwayat Perjalanan Pesanan</h3>
            <div class="lp-timeline">
                <?php foreach (array_reverse($order['histories'] ?? []) as $h): ?>
                    <div class="lp-timeline-item">
                        <div class="lp-timeline-dot"></div>
                        <div class="fw-semibold small"><?= esc($h['title']) ?></div>
                        <div class="text-muted" style="font-size:0.78rem;"><?= date('d M Y H:i:s', strtotime($h['created_at'])) ?> WIB • <?= esc(order_status_label($h['status'])) ?></div>
                        <?php if (! empty($h['notes'])): ?>
                            <div class="small text-secondary mt-1"><?= esc($h['notes']) ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
