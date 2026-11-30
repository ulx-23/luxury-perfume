<?php
$products = $data['products'] ?? [];
if (empty($products) && empty($isPreviewMode)) {
    return;
}
$secKey  = $section['section_key'] ?? 'product_collection';
$dCols   = max(2, min(4, (int) ($cfg['columns_desktop'] ?? 4)));
$tCols   = max(2, min(3, (int) ($cfg['columns_tablet'] ?? 2)));
$mCols   = max(1, min(2, (int) ($cfg['columns_mobile'] ?? 2)));
$lgGrid  = (int) floor(12 / $dCols);
$mdGrid  = (int) floor(12 / $tCols);
$xsGrid  = (int) floor(12 / $mCols);
$bgColor = $cfg['bg_color'] ?? '#F8F6F2';
$txtCol  = $cfg['text_color'] ?? '#151515';
?>
<section class="lp-cms-section <?= esc($visClass) ?>"
         data-builder-section="<?= esc($secKey) ?>"
         style="padding-top:<?= (int) ($cfg['padding_y_desktop'] ?? 52) ?>px;padding-bottom:<?= (int) ($cfg['padding_y_desktop'] ?? 52) ?>px;background-color:<?= esc($bgColor) ?>;color:<?= esc($txtCol) ?>;">
    <div class="container-luxury">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
            <div>
                <?php if (! empty($cfg['subtitle'])): ?>
                    <div class="lp-eyebrow"><?= esc($cfg['subtitle']) ?></div>
                <?php endif; ?>
                <h2 class="h1 font-serif mb-0 mt-1" style="color:<?= esc($txtCol) ?>;"><?= esc($cfg['title'] ?? 'Koleksi Parfum') ?></h2>
                <?php if (! empty($cfg['description'])): ?>
                    <p class="small text-muted mt-1 mb-0"><?= esc($cfg['description']) ?></p>
                <?php endif; ?>
            </div>
            <?php if (! empty($cfg['cta_text'])): ?>
                <a href="<?= menu_href($cfg['cta_url'] ?? '/catalog') ?>" class="small text-uppercase fw-semibold" style="letter-spacing:0.12em;color:<?= esc($txtCol) ?>;">
                    <?= esc($cfg['cta_text']) ?> <i class="bi bi-arrow-right"></i>
                </a>
            <?php endif; ?>
        </div>

        <?php if (empty($products)): ?>
            <div class="p-4 border rounded bg-white text-center text-muted small">
                Belum ada produk aktif pada sumber koleksi ini. Sesuaikan sumber produk di panel kanan Page Builder.
            </div>
        <?php else: ?>
            <div class="row g-3 g-md-4 lp-prod-sec-wrap
                <?= empty($cfg['show_price']) ? 'lp-hide-price' : '' ?>
                <?= empty($cfg['show_rating']) ? 'lp-hide-rating' : '' ?>
                <?= empty($cfg['show_discount']) ? 'lp-hide-discount' : '' ?>
                <?= empty($cfg['show_wishlist']) ? 'lp-hide-wishlist' : '' ?>
                <?= empty($cfg['show_add_to_cart']) ? 'lp-hide-cart' : '' ?>">
                <?php foreach ($products as $p): ?>
                    <div class="col-<?= $xsGrid ?> col-md-<?= $mdGrid ?> col-lg-<?= $lgGrid ?>">
                        <?= view('partials/product_card', [
                            'p'               => $p,
                            'userWishlistIds' => $userWishlistIds ?? [],
                            'cardOptions'     => $cfg,
                        ]) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
