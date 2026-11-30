<?php
$brands = $data['brands'] ?? [];
if (empty($brands) && empty($isPreviewMode)) {
    return;
}
$secKey  = $section['section_key'] ?? 'maison_brands';
$dCols   = max(2, min(6, (int) ($cfg['columns_desktop'] ?? 4)));
$mCols   = max(1, min(3, (int) ($cfg['columns_mobile'] ?? 2)));
$lgGrid  = (int) floor(12 / $dCols);
$xsGrid  = (int) floor(12 / $mCols);
$bgColor = $cfg['bg_color'] ?? '#FFFFFF';
$txtCol  = $cfg['text_color'] ?? '#151515';
$layout  = $cfg['layout'] ?? 'grid_cards';
?>
<section class="lp-cms-section border-top border-bottom <?= esc($visClass) ?>"
         data-builder-section="<?= esc($secKey) ?>"
         style="padding-top:<?= (int) ($cfg['padding_y_desktop'] ?? 64) ?>px;padding-bottom:<?= (int) ($cfg['padding_y_desktop'] ?? 64) ?>px;background-color:<?= esc($bgColor) ?>;color:<?= esc($txtCol) ?>;">
    <div class="container-luxury">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
            <div>
                <?php if (! empty($cfg['subtitle'])): ?>
                    <div class="lp-eyebrow"><?= esc($cfg['subtitle']) ?></div>
                <?php endif; ?>
                <h2 class="h1 font-serif mb-0 mt-1" style="color:<?= esc($txtCol) ?>;"><?= esc($cfg['title'] ?? 'Maison & Brand') ?></h2>
            </div>
            <?php if (! empty($cfg['cta_text'])): ?>
                <a href="<?= menu_href($cfg['cta_url'] ?? '/brands') ?>" class="small text-uppercase fw-semibold" style="letter-spacing:0.12em;color:<?= esc($txtCol) ?>;">
                    <?= esc($cfg['cta_text']) ?> <i class="bi bi-arrow-right"></i>
                </a>
            <?php endif; ?>
        </div>

        <div class="row g-3 align-items-stretch">
            <?php foreach ($brands as $br): ?>
                <div class="col-<?= $xsGrid ?> col-md-4 col-lg-<?= $lgGrid ?>">
                    <a href="<?= base_url('catalog?brand=' . urlencode($br['slug'])) ?>"
                       class="d-flex flex-column justify-content-center align-items-center text-decoration-none h-100 p-3 <?= $layout === 'minimal_strip' ? '' : 'border rounded-1 bg-white' ?>">
                        <?php if (! empty($cfg['show_logo'])): ?>
                            <img src="<?= media_url($br['logo'], 'uploads/brands/maison-royale.svg') ?>" alt="<?= esc($br['name']) ?>" class="img-fluid mb-2" style="max-height:66px;object-fit:contain;" loading="lazy">
                        <?php else: ?>
                            <div class="font-serif fs-5 fw-bold text-dark"><?= esc($br['name']) ?></div>
                        <?php endif; ?>
                        <?php if (! empty($cfg['show_origin']) && ! empty($br['country_origin'])): ?>
                            <span class="text-muted text-uppercase" style="font-size:0.66rem;letter-spacing:0.14em;"><?= esc($br['country_origin']) ?></span>
                        <?php endif; ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
