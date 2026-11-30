<?php
$testimonials = $data['testimonials'] ?? [];
if (empty($testimonials) && empty($isPreviewMode)) {
    return;
}
$secKey  = $section['section_key'] ?? 'client_testimonials';
$bgColor = $cfg['bg_color'] ?? '#F8F6F2';
$txtCol  = $cfg['text_color'] ?? '#151515';
$layout  = $cfg['layout'] ?? 'grid_3';
$colCls  = $layout === 'grid_2' ? 'col-md-6' : ($layout === 'editorial_highlight' ? 'col-lg-8 mx-auto' : 'col-md-4');
?>
<section class="lp-cms-section <?= esc($visClass) ?>"
         data-builder-section="<?= esc($secKey) ?>"
         style="padding-top:<?= (int) ($cfg['padding_y_desktop'] ?? 64) ?>px;padding-bottom:<?= (int) ($cfg['padding_y_desktop'] ?? 64) ?>px;background-color:<?= esc($bgColor) ?>;color:<?= esc($txtCol) ?>;">
    <div class="container-luxury">
        <div class="text-center mb-5">
            <?php if (! empty($cfg['subtitle'])): ?>
                <div class="lp-eyebrow"><?= esc($cfg['subtitle']) ?></div>
            <?php endif; ?>
            <h2 class="h1 font-serif mt-1 mb-0" style="color:<?= esc($txtCol) ?>;"><?= esc($cfg['title'] ?? 'Kesan Pelanggan') ?></h2>
        </div>

        <div class="row g-4">
            <?php foreach ($testimonials as $t): ?>
                <div class="<?= $colCls ?>">
                    <div class="bg-white border rounded-1 p-4 p-lg-5 h-100 d-flex flex-column">
                        <?php if (! empty($cfg['show_rating'])): ?>
                            <div class="mb-3" style="color:var(--lp-accent);font-size:0.82rem;">
                                <?php for ($i = 1; $i <= (int) ($t['rating'] ?? 5); $i++): ?><i class="bi bi-star-fill me-1"></i><?php endfor; ?>
                            </div>
                        <?php endif; ?>
                        <p class="font-serif fs-5 fst-italic flex-grow-1 mb-4" style="color:#151515;line-height:1.56;">
                            “<?= esc($t['quote']) ?>”
                        </p>
                        <div class="pt-3 border-top d-flex align-items-center gap-3">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold font-serif flex-shrink-0"
                                 style="width:38px;height:38px;background:#151515;color:#C6A36B;">
                                <?= esc(mb_strtoupper(mb_substr((string) $t['customer_name'], 0, 1))) ?>
                            </div>
                            <div>
                                <div class="fw-semibold small text-uppercase text-dark" style="letter-spacing:0.08em;"><?= esc($t['customer_name']) ?></div>
                                <div class="text-muted" style="font-size:0.76rem;"><?= esc($t['customer_title'] ?? '') ?></div>
                                <?php if (! empty($cfg['show_product']) && ! empty($t['product_name'])): ?>
                                    <div class="small mt-1" style="color:var(--lp-accent);font-size:0.74rem;"><?= esc($t['product_name']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
