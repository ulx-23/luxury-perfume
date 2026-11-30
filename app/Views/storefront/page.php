<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="container py-5" style="max-width: 900px;">
    <div class="bg-white border rounded-4 p-4 p-lg-5 shadow-sm">
        <div class="lp-eyebrow mb-1"><?= $page['page_type'] === 'promo' ? 'Penawaran Spesial' : 'Informasi Resmi' ?></div>
        <h1 class="font-serif fw-bold mb-3 pb-3 border-bottom"><?= esc($page['title']) ?></h1>
        <div class="lh-lg text-secondary-emphasis">
            <?= $page['content'] ?>
        </div>

        <?php if (! empty($activeCoupons)): ?>
            <hr class="my-4">
            <h3 class="h5 font-serif fw-bold mb-3">Kode Voucher Aktif</h3>
            <div class="row g-3">
                <?php foreach ($activeCoupons as $cp): ?>
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 bg-light h-100">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-dark px-3 py-2 fs-6"><?= esc($cp['code']) ?></span>
                                <span class="small text-muted">Min. <?= format_rupiah($cp['min_purchase']) ?></span>
                            </div>
                            <div class="fw-bold mt-2"><?= esc($cp['name']) ?></div>
                            <div class="small text-muted mt-1"><?= esc($cp['description']) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
