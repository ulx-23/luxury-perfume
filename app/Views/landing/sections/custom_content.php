<?php
$secKey    = $section['section_key'] ?? 'custom_editorial';
$bgColor   = $cfg['bg_color'] ?? '#FFFFFF';
$txtCol    = $cfg['text_color'] ?? '#151515';
$align     = $cfg['alignment'] ?? 'left';
$imgPos    = $cfg['image_position'] ?? 'right';
$hasImg    = ! empty($cfg['image']) && $imgPos !== 'none';
$videoUrl  = $cfg['video_url'] ?? '';
$colItems  = $cfg['columns_items'] ?? [];
$colsCount = max(1, min(4, (int) ($cfg['columns'] ?? 3)));
$colGrid   = (int) floor(12 / $colsCount);
?>
<section class="lp-cms-section <?= esc($visClass) ?>"
         data-builder-section="<?= esc($secKey) ?>"
         style="padding-top:<?= (int) ($cfg['padding_y_desktop'] ?? 60) ?>px;padding-bottom:<?= (int) ($cfg['padding_y_desktop'] ?? 60) ?>px;background-color:<?= esc($bgColor) ?>;color:<?= esc($txtCol) ?>;">
    <div class="container-luxury">
        <div class="row g-4 g-lg-5 align-items-center <?= ($hasImg && $imgPos === 'left') ? 'flex-lg-row-reverse' : '' ?>">
            <div class="<?= ($hasImg && in_array($imgPos, ['left', 'right'], true)) ? 'col-lg-6' : 'col-12' ?> <?= $align === 'center' ? 'text-center mx-auto' : '' ?>"
                 style="<?= (! $hasImg && $align === 'center') ? 'max-width:780px;' : '' ?>">
                <?php if (! empty($cfg['eyebrow'])): ?>
                    <div class="lp-eyebrow mb-2"><?= esc($cfg['eyebrow']) ?></div>
                <?php endif; ?>
                <?php if (! empty($cfg['heading'])): ?>
                    <h2 class="h1 font-serif mb-3" style="color:<?= esc($txtCol) ?>;"><?= esc($cfg['heading']) ?></h2>
                <?php endif; ?>
                <?php if (! empty($cfg['rich_text'])): ?>
                    <div class="lp-rich-content mb-4" style="color:<?= esc($txtCol) ?>;opacity:0.88;">
                        <?= $cfg['rich_text'] /* Already strictly sanitized via HtmlSanitizerService */ ?>
                    </div>
                <?php endif; ?>
                <?php if (! empty($cfg['button_text'])): ?>
                    <a href="<?= menu_href($cfg['button_url'] ?? '/catalog') ?>" class="btn btn-outline-luxury">
                        <?= esc($cfg['button_text']) ?> <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                <?php endif; ?>
            </div>

            <?php if ($hasImg): ?>
                <div class="<?= in_array($imgPos, ['left', 'right'], true) ? 'col-lg-6' : 'col-12' ?>">
                    <div class="rounded-1 overflow-hidden border">
                        <img src="<?= media_url($cfg['image']) ?>" alt="<?= esc($cfg['heading'] ?? 'L\'ESSENCE') ?>" class="w-100" style="max-height:440px;object-fit:cover;" loading="lazy">
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($videoUrl !== ''): ?>
            <div class="ratio ratio-16x9 rounded-1 overflow-hidden border mt-4 mx-auto" style="max-width:900px;">
                <iframe src="<?= esc($videoUrl) ?>" title="<?= esc($cfg['heading'] ?? 'L\'ESSENCE Video') ?>" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
        <?php endif; ?>

        <?php if (! empty($colItems)): ?>
            <div class="row g-4 mt-2">
                <?php foreach ($colItems as $ci): ?>
                    <div class="col-md-<?= $colGrid ?>">
                        <div class="p-4 border rounded-1 h-100" style="background:rgba(255,255,255,0.65);">
                            <i class="bi <?= esc($ci['icon'] ?? 'bi-stars') ?> fs-3 d-inline-block mb-2" style="color:var(--lp-accent);"></i>
                            <h3 class="h5 font-serif fw-bold mb-2" style="color:<?= esc($txtCol) ?>;"><?= esc($ci['title'] ?? '') ?></h3>
                            <p class="small mb-0" style="color:<?= esc($txtCol) ?>;opacity:0.78;"><?= esc($ci['text'] ?? '') ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
