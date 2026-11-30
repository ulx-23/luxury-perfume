<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="container py-5" style="max-width: 880px;">
    <div class="bg-white border rounded-4 p-4 p-lg-5 shadow-sm">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-3 mb-4 border-bottom">
            <div>
                <div class="lp-eyebrow">Midtrans Payment Gateway</div>
                <h1 class="h3 font-serif fw-bold mb-1">Pembayaran Pesanan <?= esc($order['order_number']) ?></h1>
                <div class="small text-muted">
                    Batas Waktu Pembayaran: <strong><?= $order['payment_deadline'] ? date('d M Y H:i', strtotime($order['payment_deadline'])) . ' WIB' : '-' ?></strong>
                </div>
            </div>
            <div class="d-flex gap-2">
                <?= payment_status_badge($order['payment_status']) ?>
                <?= order_status_badge($order['order_status']) ?>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="p-3 rounded-3 bg-light border h-100 small">
                    <div class="text-muted text-uppercase fw-bold mb-1" style="font-size:0.72rem;">Total Pembayaran</div>
                    <div class="fs-3 fw-bold" style="color:var(--lp-primary);"><?= format_rupiah($order['grand_total']) ?></div>
                    <?php if (! empty($payment['transaction_id'])): ?>
                        <div class="mt-2">Transaction ID: <code><?= esc($payment['transaction_id']) ?></code></div>
                    <?php endif; ?>
                    <?php if (! empty($payment['payment_type'])): ?>
                        <div>Kanal Pembayaran: <strong><?= strtoupper(esc($payment['payment_type'])) ?></strong></div>
                    <?php endif; ?>
                    <?php if (! empty($payment['va_number'])): ?>
                        <div>Nomor Virtual Account (<?= esc($payment['bank']) ?>): <code class="fs-6 fw-bold"><?= esc($payment['va_number']) ?></code></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-6">
                <div class="p-3 rounded-3 bg-light border h-100 small">
                    <div class="text-muted text-uppercase fw-bold mb-1" style="font-size:0.72rem;">Tujuan Pengiriman</div>
                    <div class="fw-bold"><?= esc($order['recipient_name']) ?> (<?= esc($order['recipient_phone']) ?>)</div>
                    <div class="text-muted mt-1"><?= esc($order['full_address']) ?>, <?= esc($order['district']) ?>, <?= esc($order['city']) ?>, <?= esc($order['province']) ?></div>
                </div>
            </div>
        </div>

        <?php if (in_array($order['payment_status'], ['unpaid', 'pending'], true) && $order['order_status'] !== 'cancelled'): ?>
            <?php if ($hasLiveApiKeys && ! empty($payment['snap_token']) && ! str_starts_with($payment['snap_token'], 'SANDBOX-SNAP-')): ?>
                <div class="text-center py-3 mb-4 border rounded-4" style="background:var(--lp-secondary);">
                    <p class="small text-muted mb-3">Klik tombol di bawah untuk membuka jendela pembayaran resmi Midtrans Snap.</p>
                    <button type="button" id="btnSnapPay" class="btn btn-gold px-5 py-3">
                        <i class="bi bi-credit-card me-2"></i> Bayar Sekarang via Midtrans Snap
                    </button>
                </div>
            <?php endif; ?>

            <?php if ($isSandbox): ?>
                <!-- Midtrans Sandbox Simulator & Official Webhook Signature Verifier -->
                <div class="border border-warning rounded-4 p-4 mb-4" style="background:#FFFDF7;">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                        <span class="badge bg-warning text-dark"><i class="bi bi-shield-check me-1"></i>MIDTRANS SANDBOX ENVIRONMENT</span>
                        <code class="small">Snap Token: <?= esc($payment['snap_token'] ?? '-') ?></code>
                    </div>
                    <h3 class="h6 fw-bold mb-1">Panel Pengujian Pembayaran & Webhook Midtrans Sandbox</h3>
                    <p class="small text-muted mb-3">
                        Simulasikan kanal pembayaran pelanggan. Setiap aksi mengirim payload notifikasi bertanda tangan <strong>SHA-512 Signature Key</strong> ke prosesor Webhook resmi sistem (lengkap dengan uji <em>idempotency</em> & penolakan signature palsu).
                    </p>

                    <form action="<?= base_url('checkout/simulate-webhook/' . esc($order['order_number'])) ?>" method="post" class="row g-2 align-items-end">
                        <?= csrf_field() ?>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Metode Pembayaran</label>
                            <select name="payment_type" class="form-select form-select-sm">
                                <option value="bca_va">BCA Virtual Account</option>
                                <option value="bni_va">BNI Virtual Account</option>
                                <option value="bri_va">BRI Virtual Account</option>
                                <option value="qris">QRIS</option>
                                <option value="gopay">GoPay</option>
                                <option value="credit_card">Kartu Kredit</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Status Notifikasi Webhook</label>
                            <select name="transaction_status" class="form-select form-select-sm">
                                <option value="settlement">Settlement (Pembayaran Berhasil)</option>
                                <option value="pending">Pending (Terbitkan VA / Menunggu)</option>
                                <option value="expire">Expire (Kedaluwarsa & Lepas Stok)</option>
                                <option value="cancel">Cancel (Batalkan & Kembalikan Stok)</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-grid">
                            <button type="submit" class="btn btn-luxury btn-sm py-2">
                                <i class="bi bi-send-check me-1"></i> Kirim Webhook Valid
                            </button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        <?php elseif ($order['payment_status'] === 'paid'): ?>
            <div class="alert alert-success border-0 shadow-sm d-flex align-items-center gap-3">
                <i class="bi bi-check-circle-fill fs-3"></i>
                <div>
                    <div class="fw-bold">Pembayaran Telah Terverifikasi Lunas!</div>
                    <div class="small">Terima kasih. Pesanan Anda sedang kami siapkan untuk proses pengemasan & pengiriman.</div>
                </div>
            </div>
        <?php endif; ?>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top">
            <a href="<?= base_url('account/orders/' . esc($order['order_number'])) ?>" class="btn btn-outline-luxury">
                <i class="bi bi-receipt me-1"></i> Lihat Detail & Pelacakan Pesanan
            </a>
            <form action="<?= base_url('checkout/check-status/' . esc($order['order_number'])) ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-clockwise me-1"></i> Sinkronkan Status Server
                </button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if ($hasLiveApiKeys && ! empty($clientKey) && ! empty($payment['snap_token']) && ! str_starts_with($payment['snap_token'], 'SANDBOX-SNAP-')): ?>
<script src="<?= esc($snapJsUrl) ?>" data-client-key="<?= esc($clientKey) ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('btnSnapPay');
    if (btn && window.snap) {
        btn.addEventListener('click', () => {
            window.snap.pay('<?= esc($payment['snap_token']) ?>', {
                onSuccess: function () {
                    // Never trust client redirect alone; trigger server-side status check
                    window.location.href = '<?= base_url('account/orders/' . esc($order['order_number'])) ?>';
                },
                onPending: function () {
                    window.location.reload();
                },
                onError: function () {
                    window.lpNotify('error', 'Pembayaran belum berhasil. Silakan coba kembali.');
                }
            });
        });
    }
});
</script>
<?php endif; ?>
<?= $this->endSection() ?>
