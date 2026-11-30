<?php if (empty($summary['items'])): ?>
    <div class="p-5 text-center my-auto">
        <i class="bi bi-bag display-5 text-muted mb-3 d-block"></i>
        <div class="font-serif fs-4 mb-2">Tas Belanja Kosong</div>
        <p class="small text-muted mb-4">Temukan aroma signature yang mencerminkan karakter Anda.</p>
        <a href="<?= base_url('catalog') ?>" class="btn btn-luxury btn-sm">Jelajahi Koleksi</a>
    </div>
<?php else: ?>
    <div class="p-3 flex-grow-1 overflow-auto">
        <?php foreach ($summary['items'] as $it): ?>
            <div class="d-flex gap-3 py-3 border-bottom align-items-center">
                <img src="<?= media_url($it['image']) ?>" alt="<?= esc($it['product_name']) ?>" class="rounded-1 border" style="width:58px;height:72px;object-fit:cover;">
                <div class="flex-grow-1 overflow-hidden">
                    <div class="text-muted text-uppercase" style="font-size:0.65rem;letter-spacing:0.12em;"><?= esc($it['brand_name'] ?? '') ?></div>
                    <a href="<?= base_url('product/' . esc($it['product_slug'])) ?>" class="font-serif fw-bold d-block text-truncate" style="font-size:1.05rem;"><?= esc($it['product_name']) ?></a>
                    <div class="small text-muted"><?= esc($it['variant_name']) ?> × <?= (int) $it['quantity'] ?></div>
                    <div class="small fw-semibold tabular-nums mt-1"><?= format_rupiah($it['line_total']) ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="p-4 border-top bg-light">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="text-uppercase small fw-semibold" style="letter-spacing:0.1em;">Subtotal</span>
            <span class="fs-5 fw-bold tabular-nums"><?= format_rupiah($summary['subtotal']) ?></span>
        </div>
        <div class="d-grid gap-2">
            <a href="<?= base_url('checkout') ?>" class="btn btn-gold">Lanjut ke Checkout</a>
            <a href="<?= base_url('cart') ?>" class="btn btn-outline-luxury">Lihat Tas Belanja</a>
        </div>
    </div>
<?php endif; ?>
