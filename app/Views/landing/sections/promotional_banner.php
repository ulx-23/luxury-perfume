<?php
$secKey    = $section['section_key'] ?? 'seasonal_promo';
$deskImg   = media_url($cfg['desktop_image'] ?? 'uploads/banners/promo-1.webp', 'uploads/banners/promo-1.webp');
$mobImg    = ! empty($cfg['mobile_image']) ? media_url($cfg['mobile_image']) : $deskImg;
$layout    = $cfg['layout'] ?? 'boxed_split';
$imgPos    = $cfg['image_position'] ?? 'right';
$bgColor   = $cfg['bg_color'] ?? '#E9E1D5';
$txtCol    = $cfg['text_color'] ?? '#151515';
$ovColor   = $cfg['overlay_color'] ?? '#F8F6F2';
$ovOpacity = round(((int) ($cfg['overlay_opacity'] ?? 85)) / 100, 2);
?>
<section class="lp-cms-section <?= esc($visClass) ?>"
         data-builder-section="<?= esc($secKey) ?>"
         style="padding-top:<?= (int) ($cfg['padding_y_desktop'] ?? 44) ?>px;padding-bottom:<?= (int) ($cfg['padding_y_desktop'] ?? 44) ?>px;">
    <div class="<?= $layout === 'full_bleed' ? 'container-fluid px-0' : 'container-luxury' ?>">
        <?php if ($imgPos === 'background' || $layout === 'full_bleed'): ?>
            <div class="position-relative overflow-hidden <?= $layout === 'full_bleed' ? '' : 'rounded-1 border' ?> p-4 p-md-5 d-flex align-items-center" style="min-height:310px;">
                <picture class="position-absolute top-0 start-0 w-100 h-100">
                    <?php if (! empty($cfg['mobile_image'])): ?>
                        <source media="(max-width: 767px)" srcset="<?= esc($mobImg) ?>">
                    <?php endif; ?>
                    <img src="<?= esc($deskImg) ?>" alt="<?= esc($cfg['heading'] ?? '') ?>" class="w-100 h-100" style="object-fit:cover;" loading="lazy">
                </picture>
                <div class="position-absolute top-0 start-0 w-100 h-100" style="background:<?= esc($ovColor) ?>;opacity:<?= esc((string) $ovOpacity) ?>;"></div>
                <div class="container-luxury position-relative z-1">
                    <div class="col-lg-7">
                        <?php if (! empty($cfg['subtitle'])): ?>
                            <div class="lp-eyebrow mb-2"><?= esc($cfg['subtitle']) ?></div>
                        <?php endif; ?>
                        <h2 class="h2 font-serif mb-2" style="color:<?= esc($txtCol) ?>;"><?= esc($cfg['heading'] ?? '') ?></h2>
                        <?php if (! empty($cfg['description'])): ?>
                            <p class="mb-3" style="color:<?= esc($txtCol) ?>;opacity:0.84;"><?= esc($cfg['description']) ?></p>
                        <?php endif; ?>
                        <div class="d-flex flex-wrap gap-2">
                            <?php if (! empty($cfg['cta_text'])): ?>
                                <a href="<?= menu_href($cfg['cta_url'] ?? '/catalog') ?>" class="btn btn-luxury btn-sm"><?= esc($cfg['cta_text']) ?></a>
                            <?php endif; ?>
                            <?php if (! empty($cfg['secondary_cta_text'])): ?>
                                <a href="<?= menu_href($cfg['secondary_cta_url'] ?? '/catalog') ?>" class="btn btn-outline-luxury btn-sm"><?= esc($cfg['secondary_cta_text']) ?></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="rounded-1 overflow-hidden border" style="background-color:<?= esc($bgColor) ?>;">
                <div class="row g-0 align-items-center <?= $imgPos === 'left' ? 'flex-lg-row-reverse' : '' ?>">
                    <div class="col-lg-6 p-4 p-lg-5">
                        <?php if (! empty($cfg['subtitle'])): ?>
                            <div class="lp-eyebrow mb-2"><?= esc($cfg['subtitle']) ?></div>
                        <?php endif; ?>
                        <h2 class="h2 font-serif mb-3" style="color:<?= esc($txtCol) ?>;"><?= esc($cfg['heading'] ?? '') ?></h2>
                        <?php if (! empty($cfg['description'])): ?>
                            <p class="mb-4" style="color:<?= esc($txtCol) ?>;opacity:0.84;"><?= esc($cfg['description']) ?></p>
                        <?php endif; ?>
                        <div class="d-flex flex-wrap gap-2">
                            <?php if (! empty($cfg['cta_text'])): ?>
                                <a href="<?= menu_href($cfg['cta_url'] ?? '/catalog') ?>" class="btn btn-luxury"><?= esc($cfg['cta_text']) ?></a>
                            <?php endif; ?>
                            <?php if (! empty($cfg['secondary_cta_text'])): ?>
                                <a href="<?= menu_href($cfg['secondary_cta_url'] ?? '/catalog') ?>" class="btn btn-outline-luxury"><?= esc($cfg['secondary_cta_text']) ?></a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <picture>
                            <?php if (! empty($cfg['mobile_image'])): ?>
                                <source media="(max-width: 767px)" srcset="<?= esc($mobImg) ?>">
                            <?php endif; ?>
                            <img src="<?= esc($deskImg) ?>" alt="<?= esc($cfg['heading'] ?? '') ?>" class="w-100" style="min-height:290px;max-height:380px;object-fit:cover;" loading="lazy">
                        </picture>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
