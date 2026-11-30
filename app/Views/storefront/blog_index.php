<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <div class="text-center mb-5">
        <div class="lp-eyebrow">Edukasi & Gaya Hidup</div>
        <h1 class="font-serif fw-bold">Jurnal Haute Parfumerie</h1>
        <p class="text-muted mx-auto" style="max-width:560px;">Artikel seputar seni olfaktori, panduan memilih konsentrasi parfum, dan perawatan koleksi botol Anda.</p>
    </div>

    <div class="row g-4">
        <?php foreach ($articles as $art): ?>
            <div class="col-md-4">
                <article class="bg-white border rounded-4 overflow-hidden h-100 shadow-sm d-flex flex-column">
                    <?php if (! empty($art['featured_image'])): ?>
                        <img src="<?= media_url($art['featured_image']) ?>" alt="<?= esc($art['title']) ?>" style="height:190px;object-fit:cover;">
                    <?php endif; ?>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="small text-muted mb-2"><?= date('d M Y', strtotime($art['published_at'] ?? $art['created_at'])) ?> • <?= esc($art['author_name'] ?? 'Kurator') ?></div>
                        <h2 class="h5 font-serif fw-bold mb-2"><a href="<?= base_url('blog/' . esc($art['slug'])) ?>"><?= esc($art['title']) ?></a></h2>
                        <p class="small text-muted flex-grow-1"><?= esc(character_limiter(strip_tags($art['excerpt'] ?: $art['content']), 140)) ?></p>
                        <a href="<?= base_url('blog/' . esc($art['slug'])) ?>" class="btn btn-sm btn-outline-luxury align-self-start mt-2">Baca Artikel</a>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="mt-4">
        <?= $pager->links('blog', 'luxury_pager') ?>
    </div>
</div>

<?= $this->endSection() ?>
