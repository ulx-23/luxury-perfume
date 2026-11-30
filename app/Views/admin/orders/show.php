<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <a href="<?= base_url('admin/orders') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Pesanan</a>
    <div class="d-flex gap-2">
        <a href="<?= base_url('account/orders/' . esc($order['order_number']) . '/invoice') ?>" target="_blank" class="btn btn-sm btn-outline-dark">
            <i class="bi bi-printer me-1"></i> Cetak Invoice
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Items, Payment, History -->
    <div class="col-lg-8">
        <div class="bg-white border rounded-3 p-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                <div>
                    <h2 class="h5 fw-bold mb-1"><?= esc($order['order_number']) ?></h2>
                    <div class="small text-muted">Waktu Transaksi: <?= date('d M Y H:i:s', strtotime($order['created_at'])) ?> WIB</div>
                </div>
                <div class="d-flex gap-2">
                    <?= payment_status_badge($order['payment_status']) ?>
                    <?= order_status_badge($order['order_status']) ?>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm align-middle small">
                    <thead class="table-light">
                        <tr><th>Produk Parfum</th><th>SKU / Variasi</th><th class="text-end">Harga</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['items'] as $it): ?>
                            <tr>
                                <td><strong><?= esc($it['product_name']) ?></strong><br><span class="text-muted"><?= esc($it['brand_name'] ?? '') ?></span></td>
                                <td><code><?= esc($it['sku']) ?></code> (<?= esc($it['variant_name']) ?>)</td>
                                <td class="text-end"><?= format_rupiah($it['unit_price']) ?></td>
                                <td class="text-center"><?= (int) $it['quantity'] ?></td>
                                <td class="text-end fw-semibold"><?= format_rupiah($it['subtotal']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="border-top">
                        <tr><td colspan="4" class="text-end">Subtotal</td><td class="text-end"><?= format_rupiah($order['subtotal']) ?></td></tr>
                        <?php if ((float) $order['coupon_discount'] > 0): ?>
                            <tr class="text-success"><td colspan="4" class="text-end">Diskon Voucher (<?= esc($order['coupon_code']) ?>)</td><td class="text-end">-<?= format_rupiah($order['coupon_discount']) ?></td></tr>
                        <?php endif; ?>
                        <tr><td colspan="4" class="text-end">Ongkos Kirim</td><td class="text-end"><?= format_rupiah($order['shipping_cost']) ?></td></tr>
                        <?php if ((float) $order['cod_fee'] > 0): ?>
                            <tr><td colspan="4" class="text-end">Biaya COD</td><td class="text-end"><?= format_rupiah($order['cod_fee']) ?></td></tr>
                        <?php endif; ?>
                        <tr class="fw-bold fs-6"><td colspan="4" class="text-end">Grand Total</td><td class="text-end"><?= format_rupiah($order['grand_total']) ?></td></tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Status History -->
        <div class="bg-white border rounded-3 p-4 mb-4">
            <h3 class="h6 fw-bold mb-3">Riwayat Perubahan Status (Order Status History)</h3>
            <div class="table-responsive">
                <table class="table table-sm small mb-0">
                    <thead class="table-light">
                        <tr><th>Waktu</th><th>Tahapan</th><th>Status Bayar</th><th>Keterangan</th><th>Oleh</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['histories'] as $h): ?>
                            <tr>
                                <td><?= date('d M Y H:i:s', strtotime($h['created_at'])) ?></td>
                                <td><?= order_status_badge($h['status']) ?></td>
                                <td><?= esc(payment_status_label($h['payment_status'])) ?></td>
                                <td><strong><?= esc($h['title']) ?></strong><br><span class="text-muted"><?= esc($h['notes'] ?? '') ?></span></td>
                                <td><?= esc($h['actor_name'] ?: ($h['actor_role'] ?? 'System')) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if (! empty($webhooks)): ?>
            <div class="bg-white border rounded-3 p-4">
                <h3 class="h6 fw-bold mb-3">Log Notifikasi Webhook Midtrans (Idempotency & Signature Audit)</h3>
                <div class="table-responsive">
                    <table class="table table-sm small mb-0">
                        <thead class="table-light">
                            <tr><th>Waktu</th><th>Status Midtrans</th><th>Tipe</th><th>Signature Valid</th><th>Diproses</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($webhooks as $wh): ?>
                                <tr>
                                    <td><?= esc($wh['created_at']) ?></td>
                                    <td><code><?= esc($wh['transaction_status']) ?></code></td>
                                    <td><?= esc($wh['payment_type']) ?></td>
                                    <td><?= (int) $wh['is_signature_valid'] === 1 ? '<span class="badge bg-success">Valid SHA-512</span>' : '<span class="badge bg-danger">Invalid</span>' ?></td>
                                    <td><?= (int) $wh['is_processed'] === 1 ? 'Ya' : 'Ditolak' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Right Column: Customer Info & Operational Actions -->
    <div class="col-lg-4">
        <div class="bg-white border rounded-3 p-4 mb-4 small">
            <h3 class="h6 fw-bold mb-3">Penerima & Pengiriman</h3>
            <div class="fw-bold"><?= esc($order['recipient_name']) ?></div>
            <div><?= esc($order['recipient_phone']) ?> • <?= esc($order['recipient_email']) ?></div>
            <div class="text-muted mt-1"><?= esc($order['full_address']) ?>, <?= esc($order['subdistrict']) ?>, <?= esc($order['district']) ?>, <?= esc($order['city']) ?>, <?= esc($order['province']) ?> <?= esc($order['postal_code']) ?></div>
            <?php if (! empty($order['order_notes'])): ?>
                <div class="mt-2 p-2 bg-warning-subtle rounded"><strong>Catatan:</strong> <?= esc($order['order_notes']) ?></div>
            <?php endif; ?>
            <hr>
            <div>Metode Pembayaran: <strong><?= strtoupper(esc($order['payment_method'])) ?></strong></div>
            <?php if (! empty($order['payment']['transaction_id'])): ?>
                <div>Transaction ID: <code><?= esc($order['payment']['transaction_id']) ?></code></div>
            <?php endif; ?>
            <?php if (! empty($order['shipment']['tracking_number'])): ?>
                <div>Nomor Resi: <code class="fs-6 fw-bold"><?= esc($order['shipment']['tracking_number']) ?></code> (<?= esc($order['shipment']['courier_name']) ?>)</div>
            <?php endif; ?>
        </div>

        <?php if (! in_array($order['order_status'], ['cancelled', 'completed'], true)): ?>
            <!-- COD Payment Collection Confirmation (FR-025) -->
            <?php if ($order['payment_method'] === 'cod' && $order['payment_status'] !== 'paid'): ?>
                <div class="bg-warning-subtle border border-warning rounded-3 p-3 mb-4">
                    <h3 class="h6 fw-bold mb-2"><i class="bi bi-cash-coin me-1"></i>Konfirmasi Penerimaan Dana COD</h3>
                    <form action="<?= base_url('admin/orders/' . (int) $order['id'] . '/confirm-cod') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="text" name="cod_notes" class="form-control form-control-sm mb-2" placeholder="Catatan setoran kurir (opsional)">
                        <button type="submit" class="btn btn-sm btn-dark w-100">Tandai Dana COD Telah Lunas</button>
                    </form>
                </div>
            <?php endif; ?>

            <!-- Update Order Status & Resi -->
            <div class="bg-white border rounded-3 p-4 mb-4">
                <h3 class="h6 fw-bold mb-3">Perbarui Tahapan & Pengiriman</h3>
                <form action="<?= base_url('admin/orders/' . (int) $order['id'] . '/status') ?>" method="post" class="d-grid gap-2">
                    <?= csrf_field() ?>
                    <div>
                        <label class="form-label small fw-semibold mb-1">Tahapan Pesanan Baru</label>
                        <select name="order_status" class="form-select form-select-sm" required>
                            <?php foreach (['processing' => 'Diproses (Konfirmasi Pesanan)', 'packed' => 'Dikemas (Siap Kirim)', 'shipped' => 'Dikirim (Input Nomor Resi)', 'in_transit' => 'Dalam Perjalanan Kurir', 'delivered' => 'Diterima di Tujuan', 'completed' => 'Selesai'] as $val => $lbl): ?>
                                <option value="<?= $val ?>" <?= $order['order_status'] === $val ? 'selected' : '' ?>><?= esc($lbl) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold mb-1">Nama Ekspedisi / Kurir</label>
                        <input type="text" name="courier_name" value="<?= esc($order['shipment']['courier_name'] ?? 'JNE / SiCepat Insured') ?>" class="form-control form-control-sm">
                    </div>
                    <div>
                        <label class="form-label small fw-semibold mb-1">Nomor Resi Pengiriman</label>
                        <input type="text" name="tracking_number" value="<?= esc($order['shipment']['tracking_number'] ?? '') ?>" class="form-control form-control-sm" placeholder="Wajib saat status Dikirim">
                    </div>
                    <div>
                        <label class="form-label small fw-semibold mb-1">Catatan Pembaruan</label>
                        <textarea name="notes" rows="2" class="form-control form-control-sm" placeholder="Catatan internal/pelanggan"></textarea>
                    </div>
                    <button type="submit" class="btn btn-dark btn-sm py-2 mt-1">Simpan Perubahan Status</button>
                </form>
            </div>

            <!-- Cancel Order with Reason -->
            <div class="bg-white border border-danger-subtle rounded-3 p-4">
                <h3 class="h6 fw-bold text-danger mb-2">Batalkan Pesanan</h3>
                <form action="<?= base_url('admin/orders/' . (int) $order['id'] . '/cancel') ?>" method="post" onsubmit="return confirm('Batalkan pesanan ini dan kembalikan stok ke gudang?');">
                    <?= csrf_field() ?>
                    <input type="text" name="cancel_reason" required class="form-control form-control-sm mb-2" placeholder="Alasan pembatalan wajib diisi">
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">Batalkan & Kembalikan Stok</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
