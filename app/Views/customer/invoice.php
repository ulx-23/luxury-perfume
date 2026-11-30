<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice <?= esc($order['order_number']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; font-family: 'Segoe UI', Arial, sans-serif; color: #141414; }
        .invoice-sheet { max-width: 820px; margin: 28px auto; background: #fff; padding: 40px; border: 1px solid #ddd; }
        @media print {
            body { background: #fff; }
            .invoice-sheet { margin: 0; border: none; padding: 10px; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="invoice-sheet">
        <div class="d-flex justify-content-between align-items-start pb-4 mb-4 border-bottom">
            <div>
                <h2 class="fw-bold mb-1"><?= esc($siteSettings['store_name'] ?? 'L\'Essence Royale') ?></h2>
                <div class="small text-muted"><?= esc($siteSettings['store_address'] ?? '') ?></div>
                <div class="small text-muted"><?= esc($siteSettings['store_email'] ?? '') ?> • <?= esc($siteSettings['store_phone'] ?? '') ?></div>
            </div>
            <div class="text-end">
                <h4 class="text-uppercase fw-bold mb-1">INVOICE</h4>
                <div class="fw-bold"><?= esc($order['order_number']) ?></div>
                <div class="small text-muted">Tanggal: <?= date('d M Y H:i', strtotime($order['created_at'])) ?> WIB</div>
                <div class="mt-2"><?= payment_status_badge($order['payment_status']) ?></div>
            </div>
        </div>

        <div class="row mb-4 small">
            <div class="col-6">
                <div class="text-uppercase fw-bold text-muted mb-1">Ditagihkan & Dikirim Kepada:</div>
                <div class="fw-bold"><?= esc($order['recipient_name']) ?></div>
                <div><?= esc($order['recipient_phone']) ?> • <?= esc($order['recipient_email']) ?></div>
                <div><?= esc($order['full_address']) ?>, <?= esc($order['subdistrict']) ?>, <?= esc($order['district']) ?>, <?= esc($order['city']) ?>, <?= esc($order['province']) ?> <?= esc($order['postal_code']) ?></div>
            </div>
            <div class="col-6 text-end">
                <div class="text-uppercase fw-bold text-muted mb-1">Detail Pembayaran & Kurir:</div>
                <div>Metode Pembayaran: <strong><?= strtoupper(esc($order['payment_method'])) ?></strong></div>
                <?php if (! empty($order['payment']['transaction_id'])): ?>
                    <div>ID Transaksi: <?= esc($order['payment']['transaction_id']) ?></div>
                <?php endif; ?>
                <div>Status Pesanan: <strong><?= esc(order_status_label($order['order_status'])) ?></strong></div>
                <?php if (! empty($order['shipment']['tracking_number'])): ?>
                    <div>No. Resi: <strong><?= esc($order['shipment']['tracking_number']) ?></strong></div>
                <?php endif; ?>
            </div>
        </div>

        <table class="table table-bordered small align-middle">
            <thead class="table-light">
                <tr>
                    <th>Produk Parfum</th>
                    <th>SKU / Ukuran</th>
                    <th class="text-end">Harga Satuan</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order['items'] as $it): ?>
                    <tr>
                        <td><strong><?= esc($it['product_name']) ?></strong><br><span class="text-muted"><?= esc($it['brand_name'] ?? '') ?></span></td>
                        <td><?= esc($it['sku']) ?> (<?= esc($it['variant_name']) ?>)</td>
                        <td class="text-end"><?= format_rupiah($it['unit_price']) ?></td>
                        <td class="text-center"><?= (int) $it['quantity'] ?></td>
                        <td class="text-end"><?= format_rupiah($it['subtotal']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr><td colspan="4" class="text-end">Subtotal</td><td class="text-end"><?= format_rupiah($order['subtotal']) ?></td></tr>
                <?php if ((float) $order['coupon_discount'] > 0): ?>
                    <tr><td colspan="4" class="text-end">Diskon Voucher (<?= esc($order['coupon_code']) ?>)</td><td class="text-end">-<?= format_rupiah($order['coupon_discount']) ?></td></tr>
                <?php endif; ?>
                <tr><td colspan="4" class="text-end">Ongkos Kirim</td><td class="text-end"><?= format_rupiah($order['shipping_cost']) ?></td></tr>
                <?php if ((float) $order['cod_fee'] > 0): ?>
                    <tr><td colspan="4" class="text-end">Biaya Penanganan COD</td><td class="text-end"><?= format_rupiah($order['cod_fee']) ?></td></tr>
                <?php endif; ?>
                <tr class="fw-bold fs-6"><td colspan="4" class="text-end">TOTAL PEMBAYARAN</td><td class="text-end"><?= format_rupiah($order['grand_total']) ?></td></tr>
            </tfoot>
        </table>

        <div class="d-flex justify-content-between align-items-center pt-3 border-top small text-muted">
            <div>Terima kasih telah berbelanja di <?= esc($siteSettings['store_name'] ?? 'L\'Essence Royale') ?>.</div>
            <button onclick="window.print()" class="btn btn-dark btn-sm no-print">Cetak / Simpan PDF</button>
        </div>
    </div>
</div>
</body>
</html>
