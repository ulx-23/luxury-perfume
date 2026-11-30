<?php
$activeVar = $defaultVariant ?? null;
$initPrice = $activeVar ? (float) $activeVar['final_price'] : (float) $product['final_price'];
$initSku   = $activeVar ? $activeVar['sku'] : $product['sku'];
$initStock = $activeVar ? (int) $activeVar['stock'] : (int) $product['stock'];
?>
<div class="row g-4 align-items-center js-qv-root">
    <div class="col-md-5">
        <div class="rounded-1 overflow-hidden border" style="background:#F4F0EA;aspect-ratio:4/5;">
            <img src="<?= media_url($product['main_image']) ?>" alt="<?= esc($product['name']) ?>" class="w-100 h-100" style="object-fit:cover;">
        </div>
    </div>
    <div class="col-md-7">
        <div class="lp-eyebrow mb-1"><?= esc($product['brand_name'] ?? 'L\'ESSENCE') ?></div>
        <h2 class="h3 font-serif fw-bold mb-1"><?= esc($product['name']) ?></h2>
        <div class="small text-muted mb-3">
            <?= esc($product['concentration']) ?> • <?= esc($product['gender']) ?> • SKU: <span class="js-qv-sku"><?= esc($initSku) ?></span>
        </div>

        <div class="fs-3 fw-bold tabular-nums mb-3 js-qv-price"><?= format_rupiah($initPrice) ?></div>

        <p class="small text-muted mb-3"><?= esc($product['short_description']) ?></p>

        <?php if (! empty($product['top_notes'])): ?>
            <div class="p-3 rounded-1 mb-3 small" style="background:var(--lp-secondary);border:1px solid var(--lp-border);">
                <div><strong>Top:</strong> <?= esc($product['top_notes']) ?></div>
                <div><strong>Heart:</strong> <?= esc($product['middle_notes']) ?></div>
                <div><strong>Base:</strong> <?= esc($product['base_notes']) ?></div>
            </div>
        <?php endif; ?>

        <?php if (! empty($variants)): ?>
            <div class="mb-3">
                <div class="small fw-semibold text-uppercase mb-2" style="font-size:0.72rem;letter-spacing:0.1em;">Pilih Ukuran</div>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($variants as $v): ?>
                        <?php $sel = $activeVar && (int) $v['id'] === (int) $activeVar['id']; ?>
                        <button type="button" class="lp-variant-btn py-2 px-3 js-qv-variant <?= $sel ? 'active' : '' ?>"
                                data-variant-id="<?= (int) $v['id'] ?>"
                                data-final-price="<?= (float) $v['final_price'] ?>"
                                data-sku="<?= esc($v['sku']) ?>"
                                data-stock="<?= (int) $v['stock'] ?>">
                            <div class="small fw-bold"><?= (int) $v['volume_ml'] ?> ml</div>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="d-flex gap-2 mt-4">
            <button type="button" class="btn btn-luxury flex-grow-1 js-add-to-cart"
                    data-product-id="<?= (int) $product['id'] ?>"
                    data-variant-id="<?= (int) ($activeVar['id'] ?? 0) ?>"
                    <?= $initStock <= 0 ? 'disabled' : '' ?>>
                <?= $initStock > 0 ? '<i class="bi bi-bag-plus me-1"></i> Tambah ke Keranjang' : 'Stok Habis' ?>
            </button>
            <a href="<?= base_url('product/' . esc($product['slug'])) ?>" class="btn btn-outline-luxury">Detail Penuh</a>
        </div>
    </div>
</div>
