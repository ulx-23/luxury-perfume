<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="container py-5" style="max-width: 860px;">
    <a href="<?= base_url('blog') ?>" class="small text-muted d-inline-block mb-3"><i class="bi bi-arrow-left me-1"></i>Kembali ke Jurnal Aroma</a>
    <article class="bg-white border rounded-4 p-4 p-lg-5 shadow-sm mb-4">
        <div class="lp-eyebrow mb-2"><?= date('d F Y', strtotime($article['published_at'] ?? $article['created_at'])) ?> • <?= esc($article['author_name'] ?? 'Kurator') ?></div>
        <h1 class="font-serif fw-bold mb-4"><?= esc($article['title']) ?></h1>
        <div class="lh-lg text-secondary-emphasis">
            <?= $article['content'] ?>
        </div>
    </article>

    <?php if (! empty($otherArticles)): ?>
        <h3 class="h5 font-serif fw-bold mb-3">Artikel Lainnya</h3>
        <div class="row g-3">
            <?php foreach ($otherArticles as $oa): ?>
                <div class="col-md-4">
                    <a href="<?= base_url('blog/' . esc($oa['slug'])) ?>" class="d-block bg-white border rounded-3 p-3 h-100 shadow-sm">
                        <div class="fw-bold font-serif"><?= esc($oa['title']) ?></div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
