<?php
$secKey  = $section['section_key'] ?? 'brand_intro';
$imgPos  = $cfg['image_position'] ?? 'left';
$align   = $cfg['alignment'] ?? 'left';
$bgColor = $cfg['bg_color'] ?? '#F8F6F2';
$txtCol  = $cfg['text_color'] ?? '#151515';
$pillars = $cfg['pillars'] ?? [];
?>
<div class="<?= esc($visClass) ?>" data-builder-section="<?= esc($secKey) ?>">
    <?php if (! empty($cfg['show_assurance_strip']) && ! empty($pillars)): ?>
        <section class="border-bottom bg-white py-4">
            <div class="container-luxury">
                <div class="row g-3 text-center text-md-start">
                    <?php foreach ($pillars as $pl): ?>
                        <div class="col-6 col-lg-3 d-flex flex-column flex-md-row align-items-center gap-3">
                            <i class="bi <?= esc($pl['icon'] ?? 'bi-patch-check') ?> fs-4" style="color:var(--lp-accent);"></i>
                            <div>
                                <div class="fw-semibold small text-uppercase" style="letter-spacing:0.08em;"><?= esc($pl['title'] ?? '') ?></div>
                                <div class="text-muted" style="font-size:0.78rem;"><?= esc($pl['subtitle'] ?? '') ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="lp-cms-section"
             style="padding-top:<?= (int) ($cfg['padding_y_desktop'] ?? 72) ?>px;padding-bottom:<?= (int) ($cfg['padding_y_desktop'] ?? 72) ?>px;background-color:<?= esc($bgColor) ?>;color:<?= esc($txtCol) ?>;">
        <div class="container-luxury">
            <?php if ($imgPos === 'none' || empty($cfg['image'])): ?>
                <div class="mx-auto <?= $align === 'center' ? 'text-center' : '' ?>" style="max-width:760px;">
                    <?php if (! empty($cfg['small_heading'])): ?>
                        <div class="lp-eyebrow"><?= esc($cfg['small_heading']) ?></div>
                    <?php endif; ?>
                    <h2 class="display-6 font-serif mt-2 mb-3" style="color:<?= esc($txtCol) ?>;"><?= esc($cfg['main_heading'] ?? '') ?></h2>
                    <div class="lp-divider-gold <?= $align === 'center' ? 'mx-auto' : '' ?>"></div>
                    <p class="mb-4" style="line-height:1.82;opacity:0.84;"><?= nl2br(esc($cfg['description'] ?? '')) ?></p>
                    <?php if (! empty($cfg['cta_text'])): ?>
                        <a href="<?= menu_href($cfg['cta_url'] ?? '/catalog') ?>" class="btn btn-outline-luxury">
                            <?= esc($cfg['cta_text']) ?> <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    <?php endif; ?>
                </div>
            <?php elseif ($imgPos === 'top'): ?>
                <div class="mx-auto <?= $align === 'center' ? 'text-center' : '' ?>" style="max-width:920px;">
                    <div class="rounded-1 overflow-hidden border mb-4">
                        <img src="<?= media_url($cfg['image']) ?>" alt="<?= esc($cfg['main_heading'] ?? 'L\'ESSENCE') ?>" class="w-100" style="max-height:420px;object-fit:cover;" loading="lazy">
                    </div>
                    <?php if (! empty($cfg['small_heading'])): ?>
                        <div class="lp-eyebrow"><?= esc($cfg['small_heading']) ?></div>
                    <?php endif; ?>
                    <h2 class="display-6 font-serif mt-2 mb-3" style="color:<?= esc($txtCol) ?>;"><?= esc($cfg['main_heading'] ?? '') ?></h2>
                    <div class="lp-divider-gold <?= $align === 'center' ? 'mx-auto' : '' ?>"></div>
                    <p class="mb-4" style="line-height:1.82;opacity:0.84;"><?= nl2br(esc($cfg['description'] ?? '')) ?></p>
                    <?php if (! empty($cfg['cta_text'])): ?>
                        <a href="<?= menu_href($cfg['cta_url'] ?? '/catalog') ?>" class="btn btn-outline-luxury">
                            <?= esc($cfg['cta_text']) ?> <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="row g-4 g-lg-5 align-items-center <?= $imgPos === 'right' ? 'flex-lg-row-reverse' : '' ?>">
                    <div class="col-lg-6">
                        <div class="rounded-1 overflow-hidden border" style="background:#EFEAE1;">
                            <img src="<?= media_url($cfg['image']) ?>" alt="<?= esc($cfg['main_heading'] ?? 'L\'ESSENCE') ?>" class="w-100" style="aspect-ratio:16/10;object-fit:cover;" loading="lazy">
                        </div>
                    </div>
                    <div class="col-lg-6 <?= $imgPos === 'right' ? 'pe-lg-5' : 'ps-lg-5' ?> <?= $align === 'center' ? 'text-center' : '' ?>">
                        <?php if (! empty($cfg['small_heading'])): ?>
                            <div class="lp-eyebrow"><?= esc($cfg['small_heading']) ?></div>
                        <?php endif; ?>
                        <h2 class="display-6 font-serif mt-2 mb-3" style="color:<?= esc($txtCol) ?>;"><?= esc($cfg['main_heading'] ?? '') ?></h2>
                        <div class="lp-divider-gold <?= $align === 'center' ? 'mx-auto' : '' ?>"></div>
                        <p class="mb-4" style="line-height:1.82;opacity:0.82;"><?= nl2br(esc($cfg['description'] ?? '')) ?></p>
                        <?php if (! empty($cfg['cta_text'])): ?>
                            <a href="<?= menu_href($cfg['cta_url'] ?? '/catalog') ?>" class="btn btn-outline-luxury">
                                <?= esc($cfg['cta_text']) ?> <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>
