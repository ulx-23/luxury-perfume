<?php
$articles = $data['articles'] ?? [];
if (empty($articles) && empty($isPreviewMode)) {
    return;
}
$secKey  = $section['section_key'] ?? 'fragrance_journal';
$bgColor = $cfg['bg_color'] ?? '#F8F6F2';
$txtCol  = $cfg['text_color'] ?? '#151515';
$layout  = $cfg['layout'] ?? 'grid_4';
$colCls  = $layout === 'grid_3' ? 'col-md-6 col-lg-4' : 'col-md-6 col-lg-3';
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
                <h2 class="h1 font-serif mb-0 mt-1" style="color:<?= esc($txtCol) ?>;"><?= esc($cfg['title'] ?? 'Jurnal Aroma') ?></h2>
            </div>
            <?php if (! empty($cfg['cta_text'])): ?>
                <a href="<?= menu_href($cfg['cta_url'] ?? '/blog') ?>" class="small text-uppercase fw-semibold" style="letter-spacing:0.12em;color:<?= esc($txtCol) ?>;">
                    <?= esc($cfg['cta_text']) ?> <i class="bi bi-arrow-right"></i>
                </a>
            <?php endif; ?>
        </div>

        <div class="row g-4">
            <?php foreach ($articles as $art): ?>
                <div class="<?= $colCls ?>">
                    <article class="bg-white border rounded-1 overflow-hidden h-100 d-flex flex-column">
                        <?php if (! empty($art['featured_image'])): ?>
                            <a href="<?= base_url('blog/' . esc($art['slug'])) ?>" class="d-block overflow-hidden" style="aspect-ratio:16/10;">
                                <img src="<?= media_url($art['featured_image']) ?>" alt="<?= esc($art['title']) ?>" class="w-100 h-100" style="object-fit:cover;" loading="lazy">
                            </a>
                        <?php endif; ?>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="lp-eyebrow mb-2" style="font-size:0.64rem;"><?= date('d M Y', strtotime($art['published_at'] ?? $art['created_at'])) ?></div>
                            <h3 class="h5 font-serif mb-2">
                                <a href="<?= base_url('blog/' . esc($art['slug'])) ?>" class="text-dark text-decoration-none"><?= esc($art['title']) ?></a>
                            </h3>
                            <p class="small text-muted flex-grow-1 mb-3"><?= esc(character_limiter(strip_tags($art['excerpt'] ?: $art['content']), 105)) ?></p>
                            <a href="<?= base_url('blog/' . esc($art['slug'])) ?>" class="small text-uppercase fw-semibold text-decoration-none" style="font-size:0.72rem;letter-spacing:0.12em;color:var(--lp-accent);">
                                Baca Jurnal <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
