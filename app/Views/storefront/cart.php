<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="container-luxury py-4 py-lg-5">
    <nav aria-label="breadcrumb" class="mb-2">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url() ?>">Beranda</a></li>
            <li class="breadcrumb-item active">Tas Belanja</li>
        </ol>
    </nav>

    <div class="mb-4 pb-3 border-bottom">
        <div class="lp-eyebrow">Shopping Bag</div>
        <h1 class="display-5 font-serif mt-1 mb-0">Tas Belanja Anda</h1>
    </div>

    <?php if (empty($summary['items'])): ?>
        <!-- Engaging Empty Cart State + Curated Recommendations (Section 7.1) -->
        <div class="bg-white border rounded-1 p-5 text-center mb-5">
            <i class="bi bi-bag display-4 text-muted mb-3 d-block"></i>
            <h2 class="h3 font-serif mb-2">Tas Belanja Anda Masih Kosong</h2>
            <p class="text-muted small mx-auto mb-4" style="max-width:460px;">
                Temukan komposisi aroma signature Anda dari koleksi Extrait de Parfum, Eau de Parfum, dan mahakarya niche kurasi L'ESSENCE.
            </p>
            <a href="<?= base_url('catalog') ?>" class="btn btn-luxury">Jelajahi Katalog Parfum</a>
        </div>

        <?php if (! empty($recommended)): ?>
            <div class="lp-eyebrow">Maison Recommendations</div>
            <h3 class="h2 font-serif mt-1 mb-4">Koleksi Signature Pilihan</h3>
            <div class="row g-3 g-md-4">
                <?php foreach ($recommended as $rp): ?>
                    <div class="col-6 col-md-3">
                        <?= view('partials/product_card', ['p' => $rp, 'userWishlistIds' => $userWishlistIds ?? []]) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="row g-4 g-xl-5">
            <!-- Cart Items + Shipping Estimator -->
            <div class="col-lg-8">
                <div class="bg-white border rounded-1 p-3 p-md-4 mb-4">
                    <?php foreach ($summary['items'] as $item): ?>
                        <div class="row align-items-center g-3 py-3 border-bottom">
                            <div class="col-3 col-sm-2">
                                <a href="<?= base_url('product/' . esc($item['product_slug'])) ?>" class="d-block border rounded-1 overflow-hidden" style="aspect-ratio:4/5;background:#F4F0EA;">
                                    <img src="<?= media_url($item['image']) ?>" alt="<?= esc($item['product_name']) ?>" class="w-100 h-100" style="object-fit:cover;">
                                </a>
                            </div>
                            <div class="col-9 col-sm-5">
                                <div class="lp-eyebrow" style="font-size:0.65rem;"><?= esc($item['brand_name'] ?? 'L\'ESSENCE') ?></div>
                                <a href="<?= base_url('product/' . esc($item['product_slug'])) ?>" class="font-serif fw-bold fs-5 d-block"><?= esc($item['product_name']) ?></a>
                                <div class="small text-muted">Ukuran: <?= esc($item['variant_name']) ?> • SKU: <?= esc($item['sku']) ?></div>
                                <div class="mt-1 tabular-nums">
                                    <?php if ($item['original_price'] > $item['unit_price']): ?>
                                        <span class="small text-muted text-decoration-line-through me-1"><?= format_rupiah($item['original_price']) ?></span>
                                    <?php endif; ?>
                                    <span class="fw-semibold small"><?= format_rupiah($item['unit_price']) ?></span>
                                </div>
                                <?php if (! $item['is_valid']): ?>
                                    <div class="badge bg-danger mt-1">Stok tersisa <?= (int) $item['stock_available'] ?> botol — sesuaikan jumlah</div>
                                <?php endif; ?>
                            </div>
                            <div class="col-7 col-sm-3">
                                <form action="<?= base_url('cart/update') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="cart_item_id" value="<?= (int) $item['id'] ?>">
                                    <div class="input-group input-group-sm" style="max-width:118px;">
                                        <button type="button" class="btn btn-outline-secondary js-qty-step" data-step="-1">−</button>
                                        <input type="number" name="quantity" value="<?= (int) $item['quantity'] ?>" min="1" max="<?= max(1, (int) $item['stock_available']) ?>" class="form-control text-center tabular-nums px-1" onchange="this.form.submit()">
                                        <button type="button" class="btn btn-outline-secondary js-qty-step" data-step="1">+</button>
                                    </div>
                                </form>
                            </div>
                            <div class="col-5 col-sm-2 text-end">
                                <div class="fw-bold tabular-nums mb-1"><?= format_rupiah($item['line_total']) ?></div>
                                <form action="<?= base_url('cart/remove') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="cart_item_id" value="<?= (int) $item['id'] ?>">
                                    <button type="submit" class="btn btn-link btn-sm text-muted p-0 text-decoration-none"><i class="bi bi-trash3 me-1"></i>Hapus</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Shipping Estimator -->
                <div class="bg-white border rounded-1 p-4">
                    <div class="lp-eyebrow mb-1">Delivery Estimate</div>
                    <h2 class="h5 font-serif mb-3">Estimasi Pengiriman Berasuransi</h2>
                    <form action="<?= base_url('cart/shipping') ?>" method="post" class="row g-2 align-items-end">
                        <?= csrf_field() ?>
                        <div class="col-md-5">
                            <label class="form-label small fw-medium">Provinsi Tujuan</label>
                            <select name="province" class="form-select form-select-sm" required>
                                <option value="">Pilih Provinsi...</option>
                                <?php foreach ($provinces as $prov): ?>
                                    <option value="<?= esc($prov) ?>" <?= $summary['shipping_province'] === $prov ? 'selected' : '' ?>><?= esc($prov) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-medium">Kabupaten / Kota</label>
                            <input type="text" name="city" value="<?= esc($summary['shipping_city']) ?>" class="form-control form-control-sm" placeholder="Contoh: Jakarta Selatan">
                        </div>
                        <div class="col-md-3 d-grid">
                            <button type="submit" class="btn btn-outline-luxury btn-sm py-2">Hitung Ongkir</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Order Summary & Voucher -->
            <div class="col-lg-4">
                <div class="bg-white border rounded-1 p-4 sticky-lg-top" style="top:115px;">
                    <h2 class="h4 font-serif mb-3 pb-3 border-bottom">Ringkasan Belanja</h2>

                    <form action="<?= base_url('cart/coupon') ?>" method="post" class="mb-3">
                        <?= csrf_field() ?>
                        <label class="form-label small fw-semibold text-uppercase" style="font-size:0.72rem;letter-spacing:0.1em;">Kode Voucher</label>
                        <div class="input-group input-group-sm">
                            <input type="text" name="coupon_code" id="cartCouponInput" value="<?= esc($summary['coupon_code'] ?? '') ?>" class="form-control text-uppercase" placeholder="Masukkan kode promo">
                            <button type="submit" class="btn btn-dark px-3">Terapkan</button>
                        </div>
                        <?php if (! empty($summary['coupon_code'])): ?>
                            <div class="d-flex justify-content-between align-items-center mt-2 small text-success">
                                <span><i class="bi bi-check-circle-fill me-1"></i>Voucher <strong><?= esc($summary['coupon_code']) ?></strong> aktif</span>
                                <button type="submit" name="coupon_code" value="" class="btn btn-link btn-sm text-danger p-0">Hapus</button>
                            </div>
                        <?php endif; ?>
                    </form>

                    <?php if (! empty($activeCoupons) && empty($summary['coupon_code'])): ?>
                        <div class="mb-3 p-3 rounded-1 small" style="background:var(--lp-secondary);border:1px solid var(--lp-border);">
                            <div class="lp-eyebrow mb-2" style="font-size:0.63rem;">Voucher Tersedia</div>
                            <?php foreach ($activeCoupons as $cp): ?>
                                <div class="d-flex justify-content-between align-items-center py-1">
                                    <button type="button" class="btn btn-link btn-sm p-0 text-dark fw-bold text-decoration-none" onclick="document.getElementById('cartCouponInput').value='<?= esc($cp['code']) ?>'"><?= esc($cp['code']) ?></button>
                                    <span class="text-muted" style="font-size:0.72rem;">Min. <?= format_rupiah($cp['min_purchase']) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="d-grid gap-2 small border-top pt-3 mb-3 tabular-nums">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Subtotal (<?= (int) $summary['total_qty'] ?> flacon)</span>
                            <span class="fw-semibold"><?= format_rupiah($summary['subtotal']) ?></span>
                        </div>
                        <?php if ($summary['product_discount_total'] > 0): ?>
                            <div class="d-flex justify-content-between text-success">
                                <span>Hemat Promo Produk</span>
                                <span>-<?= format_rupiah($summary['product_discount_total']) ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if ($summary['coupon_discount'] > 0): ?>
                            <div class="d-flex justify-content-between text-success">
                                <span>Potongan Voucher (<?= esc($summary['coupon_code']) ?>)</span>
                                <span>-<?= format_rupiah($summary['coupon_discount']) ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Estimasi Pengiriman</span>
                            <span><?= $summary['shipping_province'] ? ($summary['shipping_cost'] > 0 ? format_rupiah($summary['shipping_cost']) : 'GRATIS') : 'Dihitung di Checkout' ?></span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-4 tabular-nums">
                        <span class="fw-bold text-uppercase small" style="letter-spacing:0.08em;">Total Pembayaran</span>
                        <span class="fs-4 fw-bold"><?= format_rupiah($summary['grand_total']) ?></span>
                    </div>

                    <div class="d-grid gap-2">
                        <?php if ($summary['has_stock_issue']): ?>
                            <button class="btn btn-secondary" disabled>Sesuaikan Stok Terlebih Dahulu</button>
                        <?php else: ?>
                            <a href="<?= base_url('checkout') ?>" class="btn btn-gold py-3">
                                Lanjut ke Checkout <i class="bi bi-arrow-right"></i>
                            </a>
                        <?php endif; ?>
                        <a href="<?= base_url('catalog') ?>" class="btn btn-outline-luxury btn-sm">Lanjutkan Belanja</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
