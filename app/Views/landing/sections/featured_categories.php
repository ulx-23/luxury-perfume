<?php
$cats = $data['categories'] ?? [];
if (empty($cats) && empty($isPreviewMode)) {
    return;
}
$secKey    = $section['section_key'] ?? 'featured_categories';
$dCols     = max(2, min(6, (int) ($cfg['columns_desktop'] ?? 6)));
$tCols     = max(2, min(4, (int) ($cfg['columns_tablet'] ?? 3)));
$mCols     = max(1, min(2, (int) ($cfg['columns_mobile'] ?? 2)));
$lgGrid    = (int) floor(12 / $dCols);
$mdGrid    = (int) floor(12 / $tCols);
$xsGrid    = (int) floor(12 / $mCols);
$ratioCss  = match ($cfg['image_ratio'] ?? '3:4') {
    '1:1'   => '1/1',
    '4:5'   => '4/5',
    '16:10' => '16/10',
    default => '3/4',
};
$cardStyle = $cfg['card_style'] ?? 'overlay_luxury';
$bgColor   = $cfg['bg_color'] ?? '#F8F6F2';
$txtCol    = $cfg['text_color'] ?? '#151515';
?>
<section class="lp-cms-section <?= esc($visClass) ?>"
         data-builder-section="<?= esc($secKey) ?>"
         style="padding-top:<?= (int) ($cfg['padding_y_desktop'] ?? 56) ?>px;padding-bottom:<?= (int) ($cfg['padding_y_desktop'] ?? 56) ?>px;background-color:<?= esc($bgColor) ?>;color:<?= esc($txtCol) ?>;">
    <div class="container-luxury">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
            <div>
                <?php if (! empty($cfg['subtitle'])): ?>
                    <div class="lp-eyebrow"><?= esc($cfg['subtitle']) ?></div>
                <?php endif; ?>
                <h2 class="h1 font-serif mb-0 mt-1" style="color:<?= esc($txtCol) ?>;"><?= esc($cfg['title'] ?? 'Koleksi Kategori') ?></h2>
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

        <div class="row g-3">
            <?php foreach ($cats as $cat): ?>
                <div class="col-<?= $xsGrid ?> col-md-<?= $mdGrid ?> col-lg-<?= $lgGrid ?>">
                    <?php if ($cardStyle === 'minimal_below'): ?>
                        <a href="<?= base_url('catalog?category=' . urlencode($cat['slug'])) ?>" class="d-block text-decoration-none">
                            <div class="overflow-hidden rounded-1 border mb-2">
                                <img src="<?= media_url($cat['image'], 'uploads/categories/unisex.webp') ?>" alt="<?= esc($cat['name']) ?>" class="w-100" style="aspect-ratio:<?= $ratioCss ?>;object-fit:cover;" loading="lazy">
                            </div>
                            <h3 class="h6 font-serif fw-bold mb-0" style="color:<?= esc($txtCol) ?>;"><?= esc($cat['name']) ?></h3>
                        </a>
                    <?php elseif ($cardStyle === 'bordered_editorial'): ?>
                        <a href="<?= base_url('catalog?category=' . urlencode($cat['slug'])) ?>" class="d-block bg-white border p-2 rounded-1 text-decoration-none h-100">
                            <img src="<?= media_url($cat['image'], 'uploads/categories/unisex.webp') ?>" alt="<?= esc($cat['name']) ?>" class="w-100 rounded-1 mb-2" style="aspect-ratio:<?= $ratioCss ?>;object-fit:cover;" loading="lazy">
                            <div class="px-1 pb-1 d-flex justify-content-between align-items-center">
                                <span class="font-serif fw-semibold text-dark"><?= esc($cat['name']) ?></span>
                                <i class="bi bi-arrow-up-right small text-muted"></i>
                            </div>
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('catalog?category=' . urlencode($cat['slug'])) ?>" class="lp-cat-card" style="aspect-ratio:<?= $ratioCss ?>;">
                            <img src="<?= media_url($cat['image'], 'uploads/categories/unisex.webp') ?>" alt="<?= esc($cat['name']) ?>" loading="lazy">
                            <div class="lp-cat-overlay">
                                <h3 class="h5 font-serif text-white mb-0"><?= esc($cat['name']) ?></h3>
                                <span class="small text-uppercase mt-1" style="font-size:0.65rem;letter-spacing:0.14em;color:#E9E1D5;">Explore</span>
                            </div>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
