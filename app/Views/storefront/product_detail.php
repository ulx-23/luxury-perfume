<?= $this->extend('layouts/storefront') ?>

<?php
$activeVar  = $defaultVariant ?? null;
$initFinal  = $activeVar ? (float) $activeVar['final_price'] : (float) $product['final_price'];
$initOrig   = $activeVar ? (float) $activeVar['price'] : (float) $product['base_price'];
$initDisc   = $activeVar ? (int) $activeVar['discount_percent'] : (int) $product['discount_percent'];
$initStock  = $activeVar ? (int) $activeVar['stock'] : (int) $product['stock'];
$initSku    = $activeVar ? $activeVar['sku'] : $product['sku'];
$initVol    = $activeVar ? (int) $activeVar['volume_ml'] : (int) $product['volume_ml'];
$inWishlist = in_array((int) $product['id'], $userWishlistIds ?? [], true);

$productSchema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'Product',
    'name'        => $product['name'],
    'sku'         => $initSku,
    'description' => strip_tags($product['short_description'] ?: $product['description']),
    'image'       => [media_url($product['main_image'])],
    'brand'       => [
        '@type' => 'Brand',
        'name'  => $product['brand_name'] ?? 'L\'ESSENCE',
    ],
    'offers' => [
        '@type'         => 'Offer',
        'url'           => current_url(),
        'priceCurrency' => 'IDR',
        'price'         => (int) round($initFinal),
        'availability'  => $initStock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
    ],
];
if ((int) $product['rating_count'] > 0) {
    $productSchema['aggregateRating'] = [
        '@type'       => 'AggregateRating',
        'ratingValue' => (float) $product['rating_avg'],
        'reviewCount' => (int) $product['rating_count'],
    ];
}

$breadcrumbSchema = [
    '@context'        => 'https://schema.org',
    '@type'           => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => base_url()],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Katalog Parfum', 'item' => base_url('catalog')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $product['name'], 'item' => current_url()],
    ],
];
?>

<?= $this->section('structured_data') ?>
<script type="application/ld+json"><?= json_encode($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<script type="application/ld+json"><?= json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container-luxury py-4 py-lg-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url() ?>">Beranda</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('catalog') ?>">Katalog Parfum</a></li>
            <?php if (! empty($product['category_name'])): ?>
                <li class="breadcrumb-item"><a href="<?= base_url('catalog?category=' . urlencode($product['category_slug'] ?? '')) ?>"><?= esc($product['category_name']) ?></a></li>
            <?php endif; ?>
            <li class="breadcrumb-item active"><?= esc($product['name']) ?></li>
        </ol>
    </nav>

    <!-- Primary Editorial Product Showcase (Section 6) -->
    <div class="row g-4 g-lg-5 mb-5">
        <!-- Left: Studio Gallery -->
        <div class="col-lg-6">
            <div class="sticky-lg-top" style="top:115px;">
                <div class="bg-white border rounded-1 overflow-hidden mb-3" style="aspect-ratio:4/5;background:#F4F0EA;">
                    <img id="detailMainImage" src="<?= media_url($gallery[0]['image_path'] ?? $product['main_image']) ?>" alt="<?= esc($product['name']) ?>" class="w-100 h-100" style="object-fit:cover;">
                </div>
                <?php if (count($gallery) > 1): ?>
                    <div class="d-flex gap-2 overflow-auto pb-1">
                        <?php foreach ($gallery as $idx => $img): ?>
                            <button type="button" class="btn p-0 border <?= $idx === 0 ? 'border-dark' : '' ?> rounded-1 overflow-hidden js-gallery-thumb" data-src="<?= media_url($img['image_path']) ?>" style="width:78px;height:96px;flex-shrink:0;">
                                <img src="<?= media_url($img['image_path']) ?>" alt="<?= esc($img['alt_text'] ?? $product['name']) ?>" class="w-100 h-100" style="object-fit:cover;">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right: Product Purchase Panel -->
        <div class="col-lg-6">
            <div class="bg-white border rounded-1 p-4 p-lg-5">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <a href="<?= base_url('catalog?brand=' . urlencode($product['brand_slug'] ?? '')) ?>" class="lp-eyebrow">
                        <?= esc($product['brand_name'] ?? 'L\'ESSENCE') ?>
                    </a>
                    <span id="detailStockBadge" class="small fw-semibold <?= $initStock > 0 ? 'text-success' : 'text-danger' ?>">
                        <?php if ($initStock > 0): ?>
                            <i class="bi bi-check2-circle me-1"></i>Stok Tersedia (<?= $initStock ?> flacon)
                        <?php else: ?>
                            <i class="bi bi-x-circle me-1"></i>Stok Habis
                        <?php endif; ?>
                    </span>
                </div>

                <h1 class="display-6 font-serif mb-2"><?= esc($product['name']) ?></h1>

                <div class="d-flex flex-wrap align-items-center gap-2 small text-muted mb-4">
                    <span><?= esc($product['concentration']) ?></span>
                    <span>•</span>
                    <span><?= esc($product['gender']) ?></span>
                    <span>•</span>
                    <span>SKU: <strong class="text-dark" id="detailSku"><?= esc($initSku) ?></strong></span>
                    <?php if ((int) $product['rating_count'] > 0): ?>
                        <span>•</span>
                        <a href="#reviewsSection" class="text-dark fw-semibold">
                            <i class="bi bi-star-fill" style="color:var(--lp-accent);"></i> <?= number_format((float) $product['rating_avg'], 1) ?> (<?= (int) $product['rating_count'] ?> ulasan)
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Price Display -->
                <div class="pb-4 mb-4 border-bottom tabular-nums d-flex align-items-baseline gap-3 flex-wrap">
                    <span id="detailFinalPrice" class="fs-2 fw-bold"><?= format_rupiah($initFinal) ?></span>
                    <span id="detailOrigPrice" class="text-muted text-decoration-line-through fs-5 <?= $initDisc > 0 ? '' : 'd-none' ?>">
                        <?= format_rupiah($initOrig) ?>
                    </span>
                    <span id="detailDiscountBadge" class="badge rounded-1 px-2 py-1 <?= $initDisc > 0 ? '' : 'd-none' ?>" style="background:var(--lp-brown);color:#F8F6F2;">
                        -<?= $initDisc ?>%
                    </span>
                </div>

                <?php if (! empty($product['short_description'])): ?>
                    <p class="text-muted mb-4" style="line-height:1.75;"><?= esc($product['short_description']) ?></p>
                <?php endif; ?>

                <form id="productDetailCartForm" action="<?= base_url('cart/add') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <input type="hidden" id="selectedVariantId" name="variant_id" value="<?= (int) ($activeVar['id'] ?? 0) ?>">

                    <!-- Size Selection -->
                    <?php if (! empty($variants)): ?>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="small fw-semibold text-uppercase" style="font-size:0.74rem;letter-spacing:0.12em;">Pilih Ukuran Flacon</label>
                            </div>
                            <div class="row g-2">
                                <?php foreach ($variants as $v): ?>
                                    <?php $isSelected = $activeVar && (int) $v['id'] === (int) $activeVar['id']; ?>
                                    <div class="col-4">
                                        <div class="lp-variant-btn js-variant-option <?= $isSelected ? 'active' : '' ?>"
                                             data-variant-id="<?= (int) $v['id'] ?>"
                                             data-final-price="<?= (float) $v['final_price'] ?>"
                                             data-orig-price="<?= (float) $v['price'] ?>"
                                             data-discount-pct="<?= (int) $v['discount_percent'] ?>"
                                             data-sku="<?= esc($v['sku']) ?>"
                                             data-volume="<?= (int) $v['volume_ml'] ?>"
                                             data-stock="<?= (int) $v['stock'] ?>">
                                            <div class="fw-bold small"><?= (int) $v['volume_ml'] ?> ml</div>
                                            <div class="text-muted" style="font-size:0.72rem;"><?= (int) $v['stock'] > 0 ? format_rupiah($v['final_price']) : 'Habis' ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Quantity + Add to Cart + Buy Now -->
                    <div class="row g-2 align-items-stretch mb-3">
                        <div class="col-4 col-sm-3">
                            <div class="input-group h-100">
                                <button type="button" class="btn btn-outline-secondary px-2 js-qty-step" data-step="-1" aria-label="Kurangi">−</button>
                                <input type="number" id="detailQuantity" name="quantity" value="1" min="1" max="<?= max(1, $initStock) ?>" class="form-control text-center px-1 tabular-nums">
                                <button type="button" class="btn btn-outline-secondary px-2 js-qty-step" data-step="1" aria-label="Tambah">+</button>
                            </div>
                        </div>
                        <div class="col-8 col-sm-5 d-grid">
                            <button type="submit" id="btnDetailAddCart" class="btn btn-luxury" <?= $initStock <= 0 ? 'disabled' : '' ?>>
                                <i class="bi bi-bag-plus"></i> Tambah ke Tas
                            </button>
                        </div>
                        <div class="col-12 col-sm-4 d-grid">
                            <button type="button" id="btnDetailBuyNow" class="btn btn-gold" <?= $initStock <= 0 ? 'disabled' : '' ?>>
                                Beli Sekarang
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Wishlist & Share -->
                <div class="d-flex gap-3 pb-4 mb-4 border-bottom">
                    <button type="button" class="btn btn-link btn-sm text-decoration-none p-0 text-dark js-toggle-wishlist <?= $inWishlist ? 'active' : '' ?>" data-product-id="<?= (int) $product['id'] ?>">
                        <i class="bi <?= $inWishlist ? 'bi-heart-fill text-danger' : 'bi-heart' ?> me-1"></i> Simpan ke Wishlist
                    </button>
                    <button type="button" id="btnShareProduct" class="btn btn-link btn-sm text-decoration-none p-0 text-dark">
                        <i class="bi bi-share me-1"></i> Bagikan
                    </button>
                </div>

                <!-- Shipping & Boutique Assurance -->
                <div class="small d-grid gap-2 text-muted">
                    <div><i class="bi bi-truck me-2" style="color:var(--lp-accent);"></i>Pengiriman berasuransi ke seluruh Indonesia (Gratis ongkir min. <?= format_rupiah((float) ($siteSettings['free_shipping_min'] ?? 1500000)) ?>).</div>
                    <div><i class="bi bi-cash-coin me-2" style="color:var(--lp-accent);"></i>Tersedia pembayaran instan <strong>Midtrans Snap</strong> & <strong>Cash on Delivery (COD)</strong> wilayah terpilih.</div>
                    <div><i class="bi bi-shield-check me-2" style="color:var(--lp-accent);"></i>100% produk autentik, dikemas eksklusif dengan segel L'ESSENCE.</div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION: FRAGRANCE PROFILE (Section 6) -->
    <section class="mb-5">
        <div class="bg-white border rounded-1 p-4 p-lg-5">
            <div class="text-center mb-4">
                <div class="lp-eyebrow">Olfactory Architecture</div>
                <h2 class="h2 font-serif mt-1">Fragrance Profile</h2>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="lp-pyramid-tier text-center">
                        <div class="lp-eyebrow mb-1" style="font-size:0.66rem;">I. Top Notes</div>
                        <div class="font-serif fs-4 mb-1"><?= esc($product['top_notes'] ?: '-') ?></div>
                        <div class="small text-muted">Kesan pembuka 15 menit pertama</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="lp-pyramid-tier text-center">
                        <div class="lp-eyebrow mb-1" style="font-size:0.66rem;">II. Middle / Heart Notes</div>
                        <div class="font-serif fs-4 mb-1"><?= esc($product['middle_notes'] ?: '-') ?></div>
                        <div class="small text-muted">Inti karakter yang mekar di kulit</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="lp-pyramid-tier text-center">
                        <div class="lp-eyebrow mb-1" style="font-size:0.66rem;">III. Base Notes</div>
                        <div class="font-serif fs-4 mb-1"><?= esc($product['base_notes'] ?: '-') ?></div>
                        <div class="small text-muted">Jejak mendalam yang bertahan lama</div>
                    </div>
                </div>
            </div>

            <div class="row g-3 pt-3 border-top text-center text-md-start small">
                <div class="col-6 col-md-2">
                    <div class="text-muted text-uppercase" style="font-size:0.68rem;letter-spacing:0.1em;">Fragrance Family</div>
                    <div class="fw-semibold mt-1"><?= esc($product['fragrance_family'] ?: ($product['category_name'] ?? 'Luxury Blend')) ?></div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="text-muted text-uppercase" style="font-size:0.68rem;letter-spacing:0.1em;">Concentration</div>
                    <div class="fw-semibold mt-1"><?= esc($product['concentration']) ?></div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="text-muted text-uppercase" style="font-size:0.68rem;letter-spacing:0.1em;">Gender</div>
                    <div class="fw-semibold mt-1"><?= esc($product['gender']) ?></div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="text-muted text-uppercase" style="font-size:0.68rem;letter-spacing:0.1em;">Size</div>
                    <div class="fw-semibold mt-1" id="detailSpecSize"><?= $initVol ?> ml</div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="text-muted text-uppercase" style="font-size:0.68rem;letter-spacing:0.1em;">Character</div>
                    <div class="fw-semibold mt-1"><?= esc($product['scent_character'] ?: '-') ?></div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="text-muted text-uppercase" style="font-size:0.68rem;letter-spacing:0.1em;">Longevity</div>
                    <div class="fw-semibold mt-1"><?= esc($product['longevity_info'] ?: '8 – 12 Jam') ?></div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: PRODUCT DESCRIPTION & PRODUCT INFORMATION -->
    <section class="row g-4 mb-5">
        <div class="col-lg-7">
            <div class="bg-white border rounded-1 p-4 p-lg-5 h-100">
                <div class="lp-eyebrow mb-1">The Narrative</div>
                <h2 class="h3 font-serif mb-3">Product Description</h2>
                <div class="text-muted" style="line-height:1.85;">
                    <?= $product['description'] ?>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="bg-white border rounded-1 p-4 p-lg-5 h-100">
                <div class="lp-eyebrow mb-1">Specifications</div>
                <h2 class="h3 font-serif mb-3">Product Information</h2>
                <table class="table table-sm small mb-0">
                    <tbody>
                        <tr><td class="text-muted py-2">Maison / Brand</td><td class="fw-semibold py-2 text-end"><?= esc($product['brand_name'] ?? 'L\'ESSENCE') ?></td></tr>
                        <tr><td class="text-muted py-2">Negara Asal Brand</td><td class="fw-semibold py-2 text-end"><?= esc($product['brand_origin'] ?? 'Prancis / Internasional') ?></td></tr>
                        <tr><td class="text-muted py-2">Kategori Utama</td><td class="fw-semibold py-2 text-end"><?= esc($product['category_name'] ?? '-') ?></td></tr>
                        <tr><td class="text-muted py-2">Pilihan Ukuran</td><td class="fw-semibold py-2 text-end"><?= ! empty($variants) ? implode(', ', array_map(static fn ($v) => ((int) $v['volume_ml']) . ' ml', $variants)) : ($initVol . ' ml') ?></td></tr>
                        <tr><td class="text-muted py-2">Sillage / Proyeksi</td><td class="fw-semibold py-2 text-end"><?= esc($product['sillage_info'] ?: 'Moderat – Berkelas') ?></td></tr>
                        <tr><td class="text-muted py-2">Penyimpanan Ideal</td><td class="fw-semibold py-2 text-end">Sejuk & Kering (18–22°C)</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- SECTION: CUSTOMER REVIEWS WITH BREAKDOWN & FILTER (Section 6) -->
    <section class="bg-white border rounded-1 p-4 p-lg-5 mb-5" id="reviewsSection">
        <div class="row g-4 align-items-center pb-4 mb-4 border-bottom">
            <div class="col-md-4 text-center text-md-start">
                <div class="lp-eyebrow">Verified Buyers Only</div>
                <h2 class="h3 font-serif mt-1 mb-2">Customer Reviews</h2>
                <div class="d-flex align-items-baseline justify-content-center justify-content-md-start gap-2">
                    <span class="display-5 font-serif fw-bold"><?= number_format((float) $product['rating_avg'], 1) ?></span>
                    <span class="text-muted small">/ 5.0 (<?= (int) $product['rating_count'] ?> ulasan)</span>
                </div>
                <?php if (! empty($eligibleOrderItem)): ?>
                    <a href="<?= base_url('account/reviews') ?>" class="btn btn-gold btn-sm mt-3">Tulis Ulasan Pembelian Anda</a>
                <?php endif; ?>
            </div>

            <div class="col-md-5">
                <?php $totRev = max(1, (int) $product['rating_count']); ?>
                <?php for ($star = 5; $star >= 1; $star--): ?>
                    <?php $cnt = $ratingBreakdown[$star] ?? 0; $pct = round(($cnt / $totRev) * 100); ?>
                    <div class="d-flex align-items-center gap-2 small mb-1">
                        <span class="text-nowrap" style="width:42px;"><?= $star ?> <i class="bi bi-star-fill" style="color:var(--lp-accent);"></i></span>
                        <div class="progress flex-grow-1" style="height:6px;background:#EFECE6;">
                            <div class="progress-bar" style="width:<?= $pct ?>%;background:var(--lp-accent);"></div>
                        </div>
                        <span class="text-muted tabular-nums" style="width:28px;text-align:right;"><?= $cnt ?></span>
                    </div>
                <?php endfor; ?>
            </div>

            <div class="col-md-3">
                <label class="small fw-semibold text-uppercase d-block mb-2" style="font-size:0.72rem;letter-spacing:0.1em;">Filter Ulasan</label>
                <div class="d-flex flex-wrap gap-1">
                    <a href="<?= current_url() ?>#reviewsSection" class="lp-chip <?= $reviewFilter === '' ? 'border-dark fw-bold' : '' ?>">Semua</a>
                    <a href="<?= current_url() ?>?review_filter=with_photo#reviewsSection" class="lp-chip <?= $reviewFilter === 'with_photo' ? 'border-dark fw-bold' : '' ?>">Dengan Foto</a>
                    <?php foreach ([5, 4, 3] as $st): ?>
                        <a href="<?= current_url() ?>?review_filter=<?= $st ?>#reviewsSection" class="lp-chip <?= $reviewFilter === (string) $st ? 'border-dark fw-bold' : '' ?>"><?= $st ?>★</a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <?php if (empty($reviews)): ?>
            <p class="text-muted small mb-0">Belum terdapat ulasan pada filter ini. Ulasan hanya dapat diberikan oleh pelanggan yang telah menyelesaikan pembelian.</p>
        <?php else: ?>
            <div class="d-grid gap-4">
                <?php foreach ($reviews as $rv): ?>
                    <div class="border-bottom pb-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="fw-semibold"><?= esc($rv['full_name']) ?></span>
                                <span class="badge bg-light text-dark border ms-2 fw-normal" style="font-size:0.68rem;"><i class="bi bi-patch-check-fill text-success me-1"></i>Pembelian Terverifikasi</span>
                                <div class="small my-1" style="color:var(--lp-accent);">
                                    <?php for ($i = 1; $i <= 5; $i++): ?><i class="bi <?= $i <= (int) $rv['rating'] ? 'bi-star-fill' : 'bi-star' ?>"></i><?php endfor; ?>
                                    <span class="text-muted ms-2"><?= date('d M Y', strtotime($rv['created_at'])) ?></span>
                                </div>
                            </div>
                            <form action="<?= base_url('account/reviews/report/' . (int) $rv['id']) ?>" method="post" onsubmit="return confirm('Laporkan ulasan ini kepada moderator?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-link btn-sm text-muted p-0" title="Laporkan"><i class="bi bi-flag"></i></button>
                            </form>
                        </div>
                        <?php if (! empty($rv['title'])): ?>
                            <div class="fw-semibold mt-1"><?= esc($rv['title']) ?></div>
                        <?php endif; ?>
                        <p class="small text-muted mb-2 mt-1"><?= nl2br(esc($rv['review_text'])) ?></p>
                        <?php if (! empty($rv['photo_path'])): ?>
                            <img src="<?= media_url($rv['photo_path']) ?>" alt="Foto ulasan pelanggan" class="rounded-1 border mt-1" style="width:88px;height:88px;object-fit:cover;">
                        <?php endif; ?>
                        <?php if (! empty($rv['admin_reply'])): ?>
                            <div class="p-3 rounded-1 mt-2 small" style="background:var(--lp-secondary);border-left:2px solid var(--lp-accent);">
                                <strong>L'ESSENCE Concierge:</strong> <?= esc($rv['admin_reply']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- SECTION: RELATED PRODUCTS -->
    <?php if (! empty($relatedProducts)): ?>
        <section>
            <div class="lp-eyebrow">Complementary Creations</div>
            <h2 class="h2 font-serif mt-1 mb-4">Related Products</h2>
            <div class="row g-3 g-md-4">
                <?php foreach ($relatedProducts as $rp): ?>
                    <div class="col-6 col-md-3">
                        <?= view('partials/product_card', ['p' => $rp, 'userWishlistIds' => $userWishlistIds]) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
