<?php
/** @var array $p */
$inWishlist = in_array((int) $p['id'], $userWishlistIds ?? [], true);
$outOfStock = (int) ($p['stock'] ?? 0) <= 0;
$hasHover   = ! empty($p['hover_image']);
?>
<article class="lp-product-card">
    <div class="lp-product-stage">
        <!-- Restrained Single Badge Rule (Section 5.3) -->
        <?php if ($outOfStock): ?>
            <span class="lp-card-badge badge-out">Habis</span>
        <?php elseif (! empty($p['has_discount'])): ?>
            <span class="lp-card-badge badge-sale">-<?= (int) $p['discount_percent'] ?>%</span>
        <?php elseif ((int) ($p['sold_count'] ?? 0) >= 3 || ! empty($p['is_featured'])): ?>
            <span class="lp-card-badge badge-bestseller">Signature</span>
        <?php endif; ?>

        <!-- Wishlist Button -->
        <button type="button" class="lp-wishlist-btn js-toggle-wishlist <?= $inWishlist ? 'active' : '' ?>" data-product-id="<?= (int) $p['id'] ?>" title="Simpan ke Wishlist" aria-label="Wishlist">
            <i class="bi <?= $inWishlist ? 'bi-heart-fill text-danger' : 'bi-heart' ?>"></i>
        </button>

        <!-- Studio Product Image + Smooth Hover Image Transition -->
        <a href="<?= base_url('product/' . esc($p['slug'])) ?>" class="d-block w-100 h-100">
            <img src="<?= media_url($p['main_image']) ?>" alt="<?= esc($p['name']) ?>" loading="lazy" class="img-primary <?= $hasHover ? 'has-hover' : '' ?>">
            <?php if ($hasHover): ?>
                <img src="<?= media_url($p['hover_image']) ?>" alt="<?= esc($p['name']) ?> detail" loading="lazy" class="img-hover">
            <?php endif; ?>
        </a>

        <!-- Desktop Hover Reveal Actions -->
        <div class="lp-card-actions d-none d-lg-flex">
            <button type="button" class="btn btn-light border rounded-1 py-2 px-3 js-quick-view" data-product-id="<?= (int) $p['id'] ?>" title="Quick View">
                <i class="bi bi-eye"></i>
            </button>
            <?php if ($outOfStock): ?>
                <a href="<?= base_url('product/' . esc($p['slug'])) ?>" class="btn btn-luxury flex-grow-1 py-2" style="font-size:0.71rem;">Lihat Detail</a>
            <?php else: ?>
                <button type="button" class="btn btn-luxury flex-grow-1 py-2 js-add-to-cart" data-product-id="<?= (int) $p['id'] ?>" style="font-size:0.71rem;">
                    <i class="bi bi-bag-plus"></i> Tambah
                </button>
            <?php endif; ?>
        </div>
    </div>

    <div class="lp-card-body">
        <div class="lp-card-brand"><?= esc($p['brand_name'] ?? 'L\'ESSENCE') ?></div>
        <h3 class="lp-card-title">
            <a href="<?= base_url('product/' . esc($p['slug'])) ?>"><?= esc($p['name']) ?></a>
        </h3>
        <div class="lp-card-meta">
            <?= esc($p['concentration'] ?? 'Eau de Parfum') ?> • <?= esc($p['gender'] ?? 'Unisex') ?>
        </div>

        <?php if ((float) ($p['rating_avg'] ?? 0) > 0): ?>
            <div class="small mb-2 lp-card-rating-wrap" style="font-size:0.75rem;color:var(--lp-accent);">
                <i class="bi bi-star-fill"></i>
                <span class="text-dark fw-medium"><?= number_format((float) $p['rating_avg'], 1) ?></span>
                <span class="text-muted">(<?= (int) $p['rating_count'] ?>)</span>
            </div>
        <?php endif; ?>

        <div class="mt-auto pt-2 tabular-nums lp-card-price-wrap">
            <?php if (! empty($p['has_discount'])): ?>
                <span class="text-muted text-decoration-line-through me-1 lp-card-orig-price" style="font-size:0.78rem;">
                    <?= format_rupiah($p['base_price']) ?>
                </span>
            <?php endif; ?>
            <span class="fw-semibold" style="font-size:0.95rem;color:var(--lp-primary);">
                <?= format_rupiah($p['final_price'] ?? $p['base_price']) ?>
            </span>
        </div>
    </div>

    <!-- Comfortable Touch Actions on Mobile/Tablet (< 992px) -->
    <div class="lp-card-actions d-flex d-lg-none">
        <button type="button" class="btn btn-outline-secondary btn-sm rounded-1 px-2 js-quick-view" data-product-id="<?= (int) $p['id'] ?>" aria-label="Quick View">
            <i class="bi bi-eye"></i>
        </button>
        <?php if ($outOfStock): ?>
            <a href="<?= base_url('product/' . esc($p['slug'])) ?>" class="btn btn-outline-luxury btn-sm flex-grow-1 py-2" style="font-size:0.7rem;">Habis</a>
        <?php else: ?>
            <button type="button" class="btn btn-luxury btn-sm flex-grow-1 py-2 js-add-to-cart" data-product-id="<?= (int) $p['id'] ?>" style="font-size:0.7rem;">
                + Keranjang
            </button>
        <?php endif; ?>
    </div>
</article>
