<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-3"><?= view('customer/_sidebar') ?></div>
        <div class="col-lg-9">
            <div class="bg-white border rounded-4 p-4 shadow-sm mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-3 mb-4 border-bottom">
                    <div>
                        <div class="small text-muted">Detail & Pelacakan Pesanan</div>
                        <h1 class="h4 font-serif fw-bold mb-1"><?= esc($order['order_number']) ?></h1>
                        <div class="small text-muted">Dibuat: <?= date('d M Y H:i', strtotime($order['created_at'])) ?> WIB</div>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <?= payment_status_badge($order['payment_status']) ?>
                        <?= order_status_badge($order['order_status']) ?>
                        <a href="<?= base_url('account/orders/' . esc($order['order_number']) . '/invoice') ?>" target="_blank" class="btn btn-sm btn-outline-dark">
                            <i class="bi bi-printer me-1"></i> Cetak Invoice
                        </a>
                    </div>
                </div>

                <!-- Action Bar -->
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <?php if ($order['payment_method'] === 'midtrans' && in_array($order['payment_status'], ['unpaid', 'pending'], true) && $order['order_status'] !== 'cancelled'): ?>
                        <a href="<?= base_url('checkout/pay/' . esc($order['order_number'])) ?>" class="btn btn-gold btn-sm">
                            <i class="bi bi-credit-card me-1"></i> Lanjutkan Pembayaran Midtrans
                        </a>
                    <?php endif; ?>

                    <?php if (in_array($order['order_status'], ['shipped', 'in_transit', 'delivered'], true)): ?>
                        <?php if ($order['payment_method'] === 'midtrans' || $order['payment_status'] === 'paid'): ?>
                            <form action="<?= base_url('account/orders/' . esc($order['order_number']) . '/complete') ?>" method="post" onsubmit="return confirm('Konfirmasi bahwa paket telah diterima dalam kondisi baik?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-check2-all me-1"></i> Pesanan Diterima & Selesai</button>
                            </form>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php if ($order['order_status'] === 'completed'): ?>
                        <a href="<?= base_url('account/reviews') ?>" class="btn btn-gold btn-sm">
                            <i class="bi bi-star me-1"></i> Beri Rating & Ulasan
                        </a>
                    <?php endif; ?>

                    <?php if (in_array($order['order_status'], ['awaiting_payment', 'awaiting_confirmation'], true)): ?>
                        <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#cancelBox">
                            Batalkan Pesanan
                        </button>
                    <?php endif; ?>
                </div>

                <div class="collapse mb-4" id="cancelBox">
                    <form action="<?= base_url('account/orders/' . esc($order['order_number']) . '/cancel') ?>" method="post" class="p-3 border border-danger rounded-3 bg-danger-subtle">
                        <?= csrf_field() ?>
                        <label class="form-label small fw-bold">Alasan Pembatalan Pesanan</label>
                        <div class="input-group input-group-sm">
                            <input type="text" name="cancel_reason" required class="form-control" placeholder="Contoh: Ingin mengganti ukuran varian parfum">
                            <button type="submit" class="btn btn-danger">Konfirmasi Pembatalan</button>
                        </div>
                    </form>
                </div>

                <!-- Order Items Snapshot -->
                <h2 class="h6 fw-bold text-uppercase mb-3" style="letter-spacing:0.08em;">Daftar Produk Dibeli</h2>
                <div class="table-responsive mb-4">
                    <table class="table align-middle small">
                        <thead class="table-light">
                            <tr>
                                <th>Parfum</th>
                                <th>SKU / Variasi</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order['items'] as $it): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="<?= media_url($it['product_image']) ?>" alt="" class="rounded border" style="width:44px;height:48px;object-fit:cover;">
                                            <div>
                                                <div class="fw-bold"><?= esc($it['product_name']) ?></div>
                                                <div class="text-muted"><?= esc($it['brand_name'] ?? '') ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= esc($it['sku']) ?><br><span class="text-muted"><?= esc($it['variant_name']) ?></span></td>
                                    <td class="text-end"><?= format_rupiah($it['unit_price']) ?></td>
                                    <td class="text-center"><?= (int) $it['quantity'] ?></td>
                                    <td class="text-end fw-semibold"><?= format_rupiah($it['subtotal']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="border-top">
                            <tr><td colspan="4" class="text-end text-muted">Subtotal Produk</td><td class="text-end"><?= format_rupiah($order['subtotal']) ?></td></tr>
                            <?php if ((float) $order['coupon_discount'] > 0): ?>
                                <tr class="text-success"><td colspan="4" class="text-end">Diskon Voucher (<?= esc($order['coupon_code']) ?>)</td><td class="text-end">-<?= format_rupiah($order['coupon_discount']) ?></td></tr>
                            <?php endif; ?>
                            <tr><td colspan="4" class="text-end text-muted">Ongkos Kirim</td><td class="text-end"><?= format_rupiah($order['shipping_cost']) ?></td></tr>
                            <?php if ((float) $order['cod_fee'] > 0): ?>
                                <tr><td colspan="4" class="text-end text-muted">Biaya Layanan COD</td><td class="text-end"><?= format_rupiah($order['cod_fee']) ?></td></tr>
                            <?php endif; ?>
                            <tr class="fs-6 fw-bold"><td colspan="4" class="text-end">Total Tagihan</td><td class="text-end"><?= format_rupiah($order['grand_total']) ?></td></tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Shipping & Payment Metadata -->
                <div class="row g-3 mb-4 small">
                    <div class="col-md-6">
                        <div class="p-3 bg-light border rounded-3 h-100">
                            <div class="fw-bold text-uppercase mb-2">Informasi Pengiriman</div>
                            <div><strong><?= esc($order['recipient_name']) ?></strong> • <?= esc($order['recipient_phone']) ?></div>
                            <div class="text-muted mt-1"><?= esc($order['full_address']) ?>, <?= esc($order['subdistrict']) ?>, <?= esc($order['district']) ?>, <?= esc($order['city']) ?>, <?= esc($order['province']) ?> <?= esc($order['postal_code']) ?></div>
                            <?php if (! empty($order['shipment'])): ?>
                                <hr class="my-2">
                                <div>Kurir: <strong><?= esc($order['shipment']['courier_name']) ?></strong></div>
                                <div>No. Resi: <strong><?= esc($order['shipment']['tracking_number'] ?: 'Menunggu pengiriman') ?></strong></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light border rounded-3 h-100">
                            <div class="fw-bold text-uppercase mb-2">Informasi Pembayaran</div>
                            <div>Metode: <strong><?= strtoupper(esc($order['payment_method'])) ?></strong></div>
                            <?php if (! empty($order['payment']['transaction_id'])): ?>
                                <div>Transaction ID: <code><?= esc($order['payment']['transaction_id']) ?></code></div>
                            <?php endif; ?>
                            <?php if (! empty($order['payment']['payment_type'])): ?>
                                <div>Tipe: <strong><?= strtoupper(esc($order['payment']['payment_type'])) ?></strong></div>
                            <?php endif; ?>
                            <?php if (! empty($order['payment']['paid_at'])): ?>
                                <div>Waktu Lunas: <?= date('d M Y H:i', strtotime($order['payment']['paid_at'])) ?> WIB</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Order Tracking History Timeline (PRD 3.1.G) -->
                <h2 class="h6 fw-bold text-uppercase mb-3" style="letter-spacing:0.08em;">Riwayat Status & Pelacakan Pesanan</h2>
                <div class="lp-timeline">
                    <?php foreach (array_reverse($order['histories'] ?? []) as $h): ?>
                        <div class="lp-timeline-item">
                            <div class="lp-timeline-dot"></div>
                            <div class="fw-bold small"><?= esc($h['title']) ?></div>
                            <div class="text-muted" style="font-size:0.78rem;"><?= date('d M Y H:i:s', strtotime($h['created_at'])) ?> WIB</div>
                            <?php if (! empty($h['notes'])): ?>
                                <div class="small text-secondary mt-1"><?= esc($h['notes']) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
