<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-3"><?= view('customer/_sidebar') ?></div>
        <div class="col-lg-9">
            <div class="bg-white border rounded-4 p-4 shadow-sm">
                <h1 class="h4 font-serif fw-bold mb-3 pb-2 border-bottom">Wishlist Parfum Saya</h1>
                <?php if (empty($products)): ?>
                    <p class="text-muted small mb-0">Belum ada parfum di dalam daftar keinginan Anda. <a href="<?= base_url('catalog') ?>" class="fw-semibold">Jelajahi katalog</a>.</p>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach ($products as $p): ?>
                            <div class="col-6 col-md-4">
                                <?= view('partials/product_card', ['p' => $p, 'userWishlistIds' => $userWishlistIds]) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
