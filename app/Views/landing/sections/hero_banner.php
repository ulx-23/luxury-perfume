<?php
$secKey     = $section['section_key'] ?? 'hero_main';
$layout     = $cfg['layout'] ?? 'editorial';
$heightMap  = ['compact' => '430px', 'medium' => '560px', 'large' => '680px', 'fullscreen' => '82vh'];
$minHeight  = $heightMap[$cfg['section_height'] ?? 'medium'] ?? '560px';
$deskImg    = media_url($cfg['desktop_image'] ?? 'uploads/banners/hero-1.webp', 'uploads/banners/hero-1.webp');
$mobImg     = ! empty($cfg['mobile_image']) ? media_url($cfg['mobile_image']) : $deskImg;
$prodImg    = ! empty($cfg['product_image']) ? media_url($cfg['product_image']) : '';
$txtColor   = $cfg['text_color'] ?? '#F8F6F2';
$bgColor    = $cfg['bg_color'] ?? '#151515';
$ovColor    = $cfg['overlay_color'] ?? '#151515';
$ovOpacity  = round(((int) ($cfg['overlay_opacity'] ?? 68)) / 100, 2);
$align      = $cfg['text_alignment'] ?? 'left';
$mobAlign   = $cfg['mobile_alignment'] ?? 'left';
$animClass  = ($cfg['animation_style'] ?? 'fade_up') === 'fade_up' ? 'lp-anim-fade' : '';
$widthCol   = match ($cfg['content_width'] ?? 'standard') {
    'narrow' => 'col-lg-5',
    'wide'   => 'col-lg-8',
    default  => 'col-lg-6',
};
$alignWrap  = $align === 'center' ? 'justify-content-center text-center' : ($align === 'right' ? 'justify-content-end text-md-end' : 'justify-content-start text-md-start');
$mobTextCls = $mobAlign === 'center' ? 'text-center' : 'text-start';
$extraSlides = $data['extra_slides'] ?? [];
$carouselId  = 'heroCar_' . preg_replace('/[^a-zA-Z0-9]/', '', $secKey);
?>
<section class="lp-cms-section <?= esc($visClass) ?>"
         data-builder-section="<?= esc($secKey) ?>"
         style="--sec-py-d:<?= (int) ($cfg['padding_y_desktop'] ?? 0) ?>px;--sec-py-m:<?= (int) ($cfg['padding_y_mobile'] ?? 0) ?>px;background-color:<?= esc($bgColor) ?>;">

    <?php if (in_array($layout, ['split_right', 'split_left'], true)): ?>
        <div class="container-luxury py-4 py-lg-5">
            <div class="row g-4 g-lg-5 align-items-center <?= $layout === 'split_left' ? 'flex-lg-row-reverse' : '' ?>" style="min-height:<?= esc($minHeight) ?>;">
                <div class="col-lg-6 <?= $mobTextCls ?> text-lg-<?= esc($align) ?> <?= $animClass ?>">
                    <?php if (! empty($cfg['subtitle'])): ?>
                        <div class="lp-eyebrow mb-3"><?= esc($cfg['subtitle']) ?></div>
                    <?php endif; ?>
                    <h1 class="display-4 font-serif fw-semibold mb-3" style="color:<?= esc($txtColor) ?>;">
                        <?= esc($cfg['heading'] ?? '') ?>
                    </h1>
                    <?php if (! empty($cfg['description'])): ?>
                        <p class="mb-4" style="color:<?= esc($txtColor) ?>;opacity:0.84;font-size:1.02rem;">
                            <?= esc($cfg['description']) ?>
                        </p>
                    <?php endif; ?>
                    <div class="d-flex flex-wrap gap-2 <?= $align === 'center' ? 'justify-content-center' : '' ?>">
                        <?php if (! empty($cfg['cta_text'])): ?>
                            <a href="<?= menu_href($cfg['cta_url'] ?? '/catalog') ?>" class="btn btn-gold"><?= esc($cfg['cta_text']) ?></a>
                        <?php endif; ?>
                        <?php if (! empty($cfg['secondary_cta_text'])): ?>
                            <a href="<?= menu_href($cfg['secondary_cta_url'] ?? '/catalog') ?>" class="btn btn-outline-ivory"><?= esc($cfg['secondary_cta_text']) ?></a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="rounded-1 overflow-hidden position-relative shadow-lg">
                        <picture>
                            <?php if (! empty($cfg['mobile_image'])): ?>
                                <source media="(max-width: 767px)" srcset="<?= esc($mobImg) ?>">
                            <?php endif; ?>
                            <img src="<?= esc($prodImg ?: $deskImg) ?>" alt="<?= esc($cfg['heading'] ?? 'L\'ESSENCE') ?>" class="w-100" style="max-height:580px;object-fit:cover;">
                        </picture>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div id="<?= esc($carouselId) ?>" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6500">
            <?php if (! empty($extraSlides)): ?>
                <div class="carousel-indicators mb-3">
                    <button type="button" data-bs-target="#<?= esc($carouselId) ?>" data-bs-slide-to="0" class="active" aria-label="Slide 1"></button>
                    <?php foreach ($extraSlides as $sIdx => $es): ?>
                        <button type="button" data-bs-target="#<?= esc($carouselId) ?>" data-bs-slide-to="<?= $sIdx + 1 ?>" aria-label="Slide <?= $sIdx + 2 ?>"></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="carousel-inner">
                <!-- Primary CMS-Configured Hero Slide -->
                <div class="carousel-item active">
                    <div class="position-relative d-flex align-items-center overflow-hidden" style="min-height:<?= esc($minHeight) ?>;">
                        <picture class="position-absolute top-0 start-0 w-100 h-100">
                            <?php if (! empty($cfg['mobile_image'])): ?>
                                <source media="(max-width: 767px)" srcset="<?= esc($mobImg) ?>">
                            <?php endif; ?>
                            <img src="<?= esc($deskImg) ?>" alt="<?= esc($cfg['heading'] ?? 'L\'ESSENCE') ?>" class="w-100 h-100" style="object-fit:cover;object-position:<?= esc($cfg['image_position'] ?? 'center') ?>;">
                        </picture>
                        <div class="position-absolute top-0 start-0 w-100 h-100" style="background:<?= esc($ovColor) ?>;opacity:<?= esc((string) $ovOpacity) ?>;"></div>

                        <div class="container-luxury position-relative z-1 py-5">
                            <div class="row <?= $layout === 'centered' ? 'justify-content-center text-center' : $alignWrap ?>">
                                <div class="<?= $layout === 'centered' ? 'col-lg-8' : $widthCol ?> <?= $mobTextCls ?> <?= $layout === 'centered' ? 'text-md-center' : '' ?>">
                                    <?php if (! empty($cfg['subtitle'])): ?>
                                        <div class="lp-eyebrow mb-3"><?= esc($cfg['subtitle']) ?></div>
                                    <?php endif; ?>
                                    <h1 class="display-4 font-serif fw-semibold mb-3" style="color:<?= esc($txtColor) ?>;">
                                        <?= esc($cfg['heading'] ?? '') ?>
                                    </h1>
                                    <?php if (! empty($cfg['description'])): ?>
                                        <p class="mb-4 <?= $layout === 'centered' ? 'mx-auto' : '' ?>" style="max-width:600px;font-size:1.03rem;color:<?= esc($txtColor) ?>;opacity:0.88;">
                                            <?= esc($cfg['description']) ?>
                                        </p>
                                    <?php endif; ?>
                                    <div class="d-flex flex-wrap gap-2 pt-1 <?= ($layout === 'centered' || $align === 'center') ? 'justify-content-center' : '' ?>">
                                        <?php if (! empty($cfg['cta_text'])): ?>
                                            <a href="<?= menu_href($cfg['cta_url'] ?? '/catalog') ?>" class="btn btn-gold">
                                                <?= esc($cfg['cta_text']) ?>
                                            </a>
                                        <?php endif; ?>
                                        <?php if (! empty($cfg['secondary_cta_text'])): ?>
                                            <a href="<?= menu_href($cfg['secondary_cta_url'] ?? '/catalog') ?>" class="btn btn-outline-ivory">
                                                <?= esc($cfg['secondary_cta_text']) ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Optional Synced Slides from Hero & Banner Module -->
                <?php foreach ($extraSlides as $es): ?>
                    <div class="carousel-item">
                        <div class="position-relative d-flex align-items-center overflow-hidden" style="min-height:<?= esc($minHeight) ?>;">
                            <img src="<?= media_url($es['image_path']) ?>" alt="<?= esc($es['title']) ?>" class="position-absolute top-0 start-0 w-100 h-100" style="object-fit:cover;" loading="lazy">
                            <div class="position-absolute top-0 start-0 w-100 h-100" style="background:linear-gradient(90deg, rgba(248,246,242,0.92) 0%, rgba(248,246,242,0.72) 52%, rgba(248,246,242,0.12) 100%);"></div>
                            <div class="container-luxury position-relative z-1 py-5">
                                <div class="col-lg-6">
                                    <?php if (! empty($es['subtitle'])): ?>
                                        <div class="lp-eyebrow mb-3"><?= esc($es['subtitle']) ?></div>
                                    <?php endif; ?>
                                    <h2 class="display-4 font-serif fw-semibold mb-3" style="color:#151515;"><?= esc($es['title']) ?></h2>
                                    <?php if (! empty($es['description'])): ?>
                                        <p class="mb-4" style="color:#5C5852;font-size:1.02rem;"><?= esc($es['description']) ?></p>
                                    <?php endif; ?>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="<?= menu_href($es['button_url'] ?: '/catalog') ?>" class="btn btn-luxury"><?= esc($es['button_text'] ?: 'Jelajahi Koleksi') ?></a>
                                        <?php if (! empty($es['secondary_button_text'])): ?>
                                            <a href="<?= menu_href($es['secondary_button_url'] ?: '/catalog') ?>" class="btn btn-outline-luxury"><?= esc($es['secondary_button_text']) ?></a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</section>
