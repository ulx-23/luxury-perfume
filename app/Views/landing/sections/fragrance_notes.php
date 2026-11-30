<?php
$notes      = $cfg['notes'] ?? [];
$linkedMap  = $data['linked_products'] ?? [];
if (empty($notes) && empty($isPreviewMode)) {
    return;
}
$secKey    = $section['section_key'] ?? 'fragrance_guide';
$bgColor   = $cfg['bg_color'] ?? '#151515';
$txtCol    = $cfg['text_color'] ?? '#F8F6F2';
$cardStyle = $cfg['card_style'] ?? 'luxury_tile';
$dCols     = max(2, min(6, (int) ($cfg['columns_desktop'] ?? 5)));
?>
<section class="lp-cms-section <?= esc($visClass) ?>"
         data-builder-section="<?= esc($secKey) ?>"
         style="padding-top:<?= (int) ($cfg['padding_y_desktop'] ?? 68) ?>px;padding-bottom:<?= (int) ($cfg['padding_y_desktop'] ?? 68) ?>px;background-color:<?= esc($bgColor) ?>;color:<?= esc($txtCol) ?>;">
    <div class="container-luxury">
        <div class="text-center mx-auto mb-5" style="max-width:680px;">
            <?php if (! empty($cfg['subtitle'])): ?>
                <div class="lp-eyebrow"><?= esc($cfg['subtitle']) ?></div>
            <?php endif; ?>
            <h2 class="h1 font-serif mt-1 mb-2" style="color:<?= esc($txtCol) ?>;"><?= esc($cfg['title'] ?? 'Karakter Aroma Parfum') ?></h2>
            <?php if (! empty($cfg['description'])): ?>
                <p class="small mb-0" style="color:<?= esc($txtCol) ?>;opacity:0.78;"><?= esc($cfg['description']) ?></p>
            <?php endif; ?>
        </div>

        <div class="row g-3 g-lg-4 justify-content-center">
            <?php foreach ($notes as $nt): ?>
                <?php
                $pid        = (int) ($nt['product_id'] ?? 0);
                $linkedProd = $pid > 0 && isset($linkedMap[$pid]) ? $linkedMap[$pid] : null;
                $noteHref   = base_url('catalog?notes=' . urlencode($nt['query'] ?? $nt['name']));
                $colCls     = $dCols === 5 ? 'col-6 col-md-4 col-lg' : ('col-6 col-md-4 col-lg-' . max(2, (int) floor(12 / $dCols)));
                ?>
                <div class="<?= $colCls ?>">
                    <div class="h-100 d-flex flex-column p-3 rounded-1"
                         style="background:rgba(255,255,255,0.04);border:1px solid rgba(198,163,107,0.28);transition:transform .22s ease;">
                        <a href="<?= esc($noteHref) ?>" class="d-block text-decoration-none mb-3 overflow-hidden <?= $cardStyle === 'minimal_circle' ? 'rounded-circle mx-auto' : ($cardStyle === 'arch_editorial' ? 'rounded-top-pill' : 'rounded-1') ?>"
                           style="<?= $cardStyle === 'minimal_circle' ? 'width:128px;height:128px;' : 'aspect-ratio:4/4;' ?>background:#F8F6F2;">
                            <img src="<?= media_url($nt['image'] ?? 'uploads/products/oud-velours.webp') ?>"
                                 alt="<?= esc($nt['name']) ?>"
                                 class="w-100 h-100"
                                 style="object-fit:cover;"
                                 loading="lazy">
                        </a>
                        <div class="text-center flex-grow-1 d-flex flex-column">
                            <?php if (! empty($nt['family'])): ?>
                                <div class="lp-eyebrow mb-1" style="font-size:0.6rem;"><?= esc($nt['family']) ?></div>
                            <?php endif; ?>
                            <h3 class="h4 font-serif mb-2" style="color:<?= esc($txtCol) ?>;">
                                <a href="<?= esc($noteHref) ?>" style="color:inherit;text-decoration:none;"><?= esc($nt['name']) ?></a>
                            </h3>
                            <p class="small flex-grow-1 mb-3" style="font-size:0.78rem;color:<?= esc($txtCol) ?>;opacity:0.75;">
                                <?= esc($nt['description'] ?? '') ?>
                            </p>
                            <?php if ($linkedProd): ?>
                                <a href="<?= base_url('product/' . esc($linkedProd['slug'])) ?>" class="small text-decoration-none pt-2 border-top" style="border-color:rgba(198,163,107,0.2) !important;color:var(--lp-accent);font-size:0.73rem;">
                                    Signature: <?= esc($linkedProd['name']) ?> &rarr;
                                </a>
                            <?php else: ?>
                                <a href="<?= esc($noteHref) ?>" class="small text-uppercase fw-semibold text-decoration-none" style="color:var(--lp-accent);font-size:0.68rem;letter-spacing:0.12em;">
                                    Jelajahi Aroma &rarr;
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
