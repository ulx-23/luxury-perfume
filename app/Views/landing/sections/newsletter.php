<?php
$secKey  = $section['section_key'] ?? 'private_newsletter';
$bgColor = $cfg['bg_color'] ?? '#151515';
$txtCol  = $cfg['text_color'] ?? '#F8F6F2';
$bgImg   = ! empty($cfg['background_image']) ? media_url($cfg['background_image']) : '';
$ovOp    = round(((int) ($cfg['overlay_opacity'] ?? 82)) / 100, 2);
?>
<section class="lp-cms-section <?= esc($visClass) ?>"
         data-builder-section="<?= esc($secKey) ?>"
         style="padding-top:<?= (int) ($cfg['padding_y_desktop'] ?? 56) ?>px;padding-bottom:<?= (int) ($cfg['padding_y_desktop'] ?? 56) ?>px;">
    <div class="container-luxury">
        <div class="p-4 p-lg-5 text-center rounded-1 position-relative overflow-hidden"
             style="background-color:<?= esc($bgColor) ?>;color:<?= esc($txtCol) ?>;border:1px solid rgba(198,163,107,0.35);">
            <?php if ($bgImg !== ''): ?>
                <img src="<?= esc($bgImg) ?>" alt="" class="position-absolute top-0 start-0 w-100 h-100" style="object-fit:cover;opacity:<?= esc((string) (1 - $ovOp)) ?>;" loading="lazy">
            <?php endif; ?>
            <div class="position-relative z-1">
                <?php if (! empty($cfg['eyebrow'])): ?>
                    <div class="lp-eyebrow mb-2"><?= esc($cfg['eyebrow']) ?></div>
                <?php endif; ?>
                <h2 class="h1 font-serif mb-2" style="color:<?= esc($txtCol) ?>;"><?= esc($cfg['heading'] ?? 'Private Circle Newsletter') ?></h2>
                <?php if (! empty($cfg['description'])): ?>
                    <p class="small mx-auto mb-4" style="max-width:540px;color:<?= esc($txtCol) ?>;opacity:0.82;">
                        <?= esc($cfg['description']) ?>
                    </p>
                <?php endif; ?>
                <form action="<?= base_url('newsletter/subscribe') ?>" method="post" class="row g-2 justify-content-center mx-auto" style="max-width:510px;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="custom_success_message" value="<?= esc($cfg['success_message'] ?? '') ?>">
                    <div class="col-sm-8">
                        <input type="email" name="email" required class="form-control" placeholder="<?= esc($cfg['placeholder_text'] ?? 'Alamat email Anda...') ?>">
                    </div>
                    <div class="col-sm-4 d-grid">
                        <button type="submit" class="btn btn-gold"><?= esc($cfg['button_text'] ?? 'Daftar') ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
