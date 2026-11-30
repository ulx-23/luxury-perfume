<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<!-- 4.1 HERO EDITORIAL SECTION -->
<?php if (! empty($heroBanners)): ?>
<section class="mb-2">
    <div id="lpHeroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6500">
        <?php if (count($heroBanners) > 1): ?>
            <div class="carousel-indicators mb-3">
                <?php foreach ($heroBanners as $idx => $b): ?>
                    <button type="button" data-bs-target="#lpHeroCarousel" data-bs-slide-to="<?= $idx ?>" class="<?= $idx === 0 ? 'active' : '' ?>" aria-label="Slide <?= $idx + 1 ?>"></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="carousel-inner">
            <?php foreach ($heroBanners as $idx => $b): ?>
                <?php
                $isDarkSlide = ($idx === 0 || str_contains((string) $b['image_path'], 'hero-1'));
                $themeClass  = $isDarkSlide ? 'theme-dark text-white' : 'theme-light';
                ?>
                <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                    <div class="lp-hero-frame <?= $themeClass ?>" style="background-image: url('<?= media_url($b['image_path']) ?>');">
                        <div class="lp-hero-scrim"></div>
                        <div class="container-luxury position-relative z-1 py-5">
                            <div class="col-lg-6 col-xl-5">
                                <?php if (! empty($b['subtitle'])): ?>
                                    <div class="lp-eyebrow mb-3"><?= esc($b['subtitle']) ?></div>
                                <?php endif; ?>
                                <h1 class="display-4 font-serif fw-semibold mb-3" style="<?= $isDarkSlide ? 'color:#F8F6F2;' : 'color:#151515;' ?>">
                                    <?= esc($b['title']) ?>
                                </h1>
                                <?php if (! empty($b['description'])): ?>
                                    <p class="mb-4" style="font-size:1.02rem;<?= $isDarkSlide ? 'color:#D8D2C7;' : 'color:#5C5852;' ?>">
                                        <?= esc($b['description']) ?>
                                    </p>
                                <?php endif; ?>
                                <div class="d-flex flex-wrap gap-2 pt-1">
                                    <a href="<?= menu_href($b['button_url'] ?: '/catalog') ?>" class="btn <?= $isDarkSlide ? 'btn-gold' : 'btn-luxury' ?>">
                                        <?= esc($b['button_text'] ?: 'Jelajahi Koleksi') ?>
                                    </a>
                                    <?php if (! empty($b['secondary_button_text'])): ?>
                                        <a href="<?= menu_href($b['secondary_button_url'] ?: '/catalog?category=parfum-premium') ?>" class="btn <?= $isDarkSlide ? 'btn-outline-ivory' : 'btn-outline-luxury' ?>">
                                            <?= esc($b['secondary_button_text']) ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Maison Assurance Strip -->
<section class="border-bottom bg-white py-4">
    <div class="container-luxury">
        <div class="row g-3 text-center text-md-start">
            <div class="col-6 col-lg-3 d-flex flex-column flex-md-row align-items-center gap-3">
                <i class="bi bi-patch-check fs-4" style="color:var(--lp-accent);"></i>
                <div>
                    <div class="fw-semibold small text-uppercase" style="letter-spacing:0.08em;">100% Authentic</div>
                    <div class="text-muted" style="font-size:0.78rem;">Batch resmi & garansi keaslian</div>
                </div>
            </div>
            <div class="col-6 col-lg-3 d-flex flex-column flex-md-row align-items-center gap-3">
                <i class="bi bi-snow2 fs-4" style="color:var(--lp-accent);"></i>
                <div>
                    <div class="fw-semibold small text-uppercase" style="letter-spacing:0.08em;">18°C Cold Vault</div>
                    <div class="text-muted" style="font-size:0.78rem;">Penyimpanan suhu terkontrol</div>
                </div>
            </div>
            <div class="col-6 col-lg-3 d-flex flex-column flex-md-row align-items-center gap-3">
                <i class="bi bi-gift fs-4" style="color:var(--lp-accent);"></i>
                <div>
                    <div class="fw-semibold small text-uppercase" style="letter-spacing:0.08em;">Atelier Packaging</div>
                    <div class="text-muted" style="font-size:0.78rem;">Kotak linen & perlindungan berlapis</div>
                </div>
            </div>
            <div class="col-6 col-lg-3 d-flex flex-column flex-md-row align-items-center gap-3">
                <i class="bi bi-shield-lock fs-4" style="color:var(--lp-accent);"></i>
                <div>
                    <div class="fw-semibold small text-uppercase" style="letter-spacing:0.08em;">Midtrans & COD</div>
                    <div class="text-muted" style="font-size:0.78rem;">Transaksi aman & berasuransi</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$colClass = ((int) ($siteSettings['products_per_row'] ?? 4) === 3)
    ? 'col-6 col-md-4'
    : 'col-6 col-md-4 col-lg-3';
?>

<!-- DYNAMICALLY CONFIGURED HOMEPAGE SECTIONS -->
<?php foreach ($sectionsConfig as $sec): ?>
    <?php if (empty($sec['enabled'])) continue; ?>
    <?php $key = $sec['key']; $label = $sec['label'] ?? ucfirst($key); ?>

    <?php if ($key === 'brand_intro'): ?>
        <!-- 4.2 Brand Introduction -->
        <section class="lp-section">
            <div class="container-luxury">
                <div class="row g-4 g-lg-5 align-items-center">
                    <div class="col-lg-6">
                        <div class="rounded-1 overflow-hidden border" style="background:#EFEAE1;">
                            <img src="<?= media_url($siteSettings['brand_intro_image'] ?? 'uploads/banners/brand-story.webp') ?>" alt="<?= esc($siteSettings['brand_intro_title'] ?? 'L\'ESSENCE') ?>" class="w-100" style="aspect-ratio:16/10;object-fit:cover;" loading="lazy">
                        </div>
                    </div>
                    <div class="col-lg-6 ps-lg-5">
                        <div class="lp-eyebrow"><?= esc($siteSettings['brand_intro_eyebrow'] ?? 'L\'ESSENCE — HAUTE PARFUMERIE') ?></div>
                        <h2 class="display-6 font-serif mt-2 mb-3"><?= esc($siteSettings['brand_intro_title'] ?? 'Discover Your Signature Scent') ?></h2>
                        <div class="lp-divider-gold"></div>
                        <p class="text-muted mb-4" style="line-height:1.8;">
                            <?= esc($siteSettings['brand_intro_body'] ?? '') ?>
                        </p>
                        <a href="<?= menu_href($siteSettings['brand_intro_cta_url'] ?? '/catalog') ?>" class="btn btn-outline-luxury">
                            <?= esc($siteSettings['brand_intro_cta_text'] ?? 'Eksplorasi Koleksi') ?> <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

    <?php elseif ($key === 'categories' && ! empty($sectionData['categories'])): ?>
        <!-- 4.3 Featured Categories -->
        <section class="lp-section pt-2">
            <div class="container-luxury">
                <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
                    <div>
                        <div class="lp-eyebrow">Olfactory Wardrobe</div>
                        <h2 class="h1 font-serif mb-0 mt-1"><?= esc($label) ?></h2>
                    </div>
                    <a href="<?= base_url('catalog') ?>" class="small text-uppercase fw-semibold" style="letter-spacing:0.12em;">Lihat Seluruh Koleksi <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="row g-3">
                    <?php foreach ($sectionData['categories'] as $cat): ?>
                        <div class="col-6 col-md-4 col-lg-2">
                            <a href="<?= base_url('catalog?category=' . urlencode($cat['slug'])) ?>" class="lp-cat-card">
                                <img src="<?= media_url($cat['image'], 'uploads/categories/unisex.webp') ?>" alt="<?= esc($cat['name']) ?>" loading="lazy">
                                <div class="lp-cat-overlay">
                                    <h3 class="h5 font-serif text-white mb-0"><?= esc($cat['name']) ?></h3>
                                    <span class="small text-uppercase mt-1" style="font-size:0.65rem;letter-spacing:0.14em;color:#E9E1D5;">Explore</span>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

    <?php elseif (in_array($key, ['featured', 'bestsellers', 'newest', 'recommended', 'discounted'], true) && ! empty($sectionData[$key])): ?>
        <!-- 4.4 Featured Product Collections -->
        <?php
        $metaMap = [
            'featured'    => ['Maison Curations',  'catalog'],
            'bestsellers' => ['Most Coveted',      'catalog?sort=bestseller'],
            'newest'      => ['Recent Creations',  'catalog?sort=newest'],
            'recommended' => ['Perfumer\'s Pick',  'catalog'],
            'discounted'  => ['Privilège Offers',  'catalog?discounted=1'],
        ];
        [$eyebrow, $moreLink] = $metaMap[$key] ?? ['Collection', 'catalog'];
        ?>
        <section class="lp-section py-4">
            <div class="container-luxury">
                <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
                    <div>
                        <div class="lp-eyebrow"><?= esc($eyebrow) ?></div>
                        <h2 class="h1 font-serif mb-0 mt-1"><?= esc($label) ?></h2>
                    </div>
                    <a href="<?= base_url($moreLink) ?>" class="small text-uppercase fw-semibold" style="letter-spacing:0.12em;">Lihat Semua <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="row g-3 g-md-4">
                    <?php foreach ($sectionData[$key] as $p): ?>
                        <div class="<?= $colClass ?>">
                            <?= view('partials/product_card', ['p' => $p, 'userWishlistIds' => $userWishlistIds]) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- 4.6 Promotional Banner -->
        <?php if ($key === 'bestsellers' && ! empty($promoBanners)): ?>
            <section class="py-4">
                <div class="container-luxury">
                    <div class="row g-4">
                        <?php foreach (array_slice($promoBanners, 0, 2) as $pb): ?>
                            <div class="col-lg-6">
                                <div class="rounded-1 overflow-hidden border position-relative p-4 p-md-5 d-flex align-items-center" style="min-height:270px;background:url('<?= media_url($pb['image_path']) ?>') center right/cover;">
                                    <div style="position:absolute;inset:0;background:linear-gradient(90deg, rgba(248,246,242,0.96) 0%, rgba(248,246,242,0.86) 56%, rgba(248,246,242,0.12) 100%);"></div>
                                    <div class="position-relative z-1 col-sm-8">
                                        <div class="lp-eyebrow mb-2"><?= esc($pb['subtitle']) ?></div>
                                        <h3 class="h3 font-serif mb-2"><?= esc($pb['title']) ?></h3>
                                        <p class="small text-muted mb-3"><?= esc($pb['description']) ?></p>
                                        <a href="<?= menu_href($pb['button_url'] ?: '/catalog') ?>" class="btn btn-luxury btn-sm">
                                            <?= esc($pb['button_text'] ?: 'Selengkapnya') ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>

    <?php elseif ($key === 'brands' && ! empty($sectionData['brands'])): ?>
        <!-- 4.5 Brand Collection -->
        <section class="lp-section bg-white border-top border-bottom">
            <div class="container-luxury">
                <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
                    <div>
                        <div class="lp-eyebrow">Maisons de Parfum</div>
                        <h2 class="h1 font-serif mb-0 mt-1"><?= esc($label) ?></h2>
                    </div>
                    <a href="<?= base_url('brands') ?>" class="small text-uppercase fw-semibold" style="letter-spacing:0.12em;">Direktori Brand <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="row g-3">
                    <?php foreach ($sectionData['brands'] as $br): ?>
                        <div class="col-6 col-md-3">
                            <a href="<?= base_url('catalog?brand=' . urlencode($br['slug'])) ?>" class="d-block border rounded-1 p-2 text-center bg-white h-100">
                                <img src="<?= media_url($br['logo'], 'uploads/brands/maison-royale.svg') ?>" alt="<?= esc($br['name']) ?>" class="img-fluid" loading="lazy">
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

    <?php elseif ($key === 'testimonials' && ! empty($sectionData['testimonials'])): ?>
        <!-- 4.8 Minimalist Client Testimonials -->
        <section class="lp-section">
            <div class="container-luxury">
                <div class="text-center mb-5">
                    <div class="lp-eyebrow">Verified Impressions</div>
                    <h2 class="h1 font-serif mt-1"><?= esc($label) ?></h2>
                </div>
                <div class="row g-4">
                    <?php foreach ($sectionData['testimonials'] as $t): ?>
                        <div class="col-md-4">
                            <div class="bg-white border rounded-1 p-4 p-lg-5 h-100 d-flex flex-column">
                                <div class="mb-3" style="color:var(--lp-accent);font-size:0.82rem;">
                                    <?php for ($i = 1; $i <= (int) $t['rating']; $i++): ?><i class="bi bi-star-fill me-1"></i><?php endfor; ?>
                                </div>
                                <p class="font-serif fs-5 fst-italic flex-grow-1 mb-4" style="color:var(--lp-primary);line-height:1.55;">
                                    “<?= esc($t['quote']) ?>”
                                </p>
                                <div class="pt-3 border-top">
                                    <div class="fw-semibold small text-uppercase" style="letter-spacing:0.08em;"><?= esc($t['customer_name']) ?></div>
                                    <div class="text-muted" style="font-size:0.77rem;"><?= esc($t['customer_title'] ?? '') ?></div>
                                    <?php if (! empty($t['product_name'])): ?>
                                        <div class="small mt-1" style="color:var(--lp-accent);font-size:0.75rem;"><?= esc($t['product_name']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

    <?php elseif ($key === 'newsletter'): ?>
        <!-- 4.9 Private Journal Newsletter -->
        <section class="py-5">
            <div class="container-luxury">
                <div class="p-4 p-lg-5 text-center rounded-1" style="background:var(--lp-primary);color:#F8F6F2;border:1px solid rgba(198,163,107,0.35);">
                    <div class="lp-eyebrow mb-2">L'ESSENCE Private Circle</div>
                    <h2 class="h1 font-serif text-white mb-2">Undangan Koleksi Terbatas & Jurnal Olfaktori</h2>
                    <p class="small mx-auto mb-4" style="max-width:540px;color:#C4BEB4;">
                        Berlangganan untuk menerima kurasi rilis terbaru, panduan memilih konsentrasi parfum, dan hak akses voucher eksklusif anggota.
                    </p>
                    <form action="<?= base_url('newsletter/subscribe') ?>" method="post" class="row g-2 justify-content-center mx-auto" style="max-width:500px;">
                        <?= csrf_field() ?>
                        <div class="col-sm-8">
                            <input type="email" name="email" required class="form-control" placeholder="Alamat email Anda...">
                        </div>
                        <div class="col-sm-4 d-grid">
                            <button type="submit" class="btn btn-gold">Daftar</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    <?php endif; ?>
<?php endforeach; ?>

<!-- 4.7 EDITORIAL / FRAGRANCE JOURNAL -->
<?php if (! empty($latestArticles)): ?>
<section class="lp-section pt-3">
    <div class="container-luxury">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
            <div>
                <div class="lp-eyebrow">Editorial & Olfactory Guide</div>
                <h2 class="h1 font-serif mb-0 mt-1">Jurnal Aroma L'ESSENCE</h2>
            </div>
            <a href="<?= base_url('blog') ?>" class="small text-uppercase fw-semibold" style="letter-spacing:0.12em;">Semua Artikel <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            <?php foreach ($latestArticles as $art): ?>
                <div class="col-md-6 col-lg-3">
                    <article class="bg-white border rounded-1 overflow-hidden h-100 d-flex flex-column">
                        <?php if (! empty($art['featured_image'])): ?>
                            <a href="<?= base_url('blog/' . esc($art['slug'])) ?>" class="d-block overflow-hidden" style="aspect-ratio:16/10;">
                                <img src="<?= media_url($art['featured_image']) ?>" alt="<?= esc($art['title']) ?>" class="w-100 h-100" style="object-fit:cover;" loading="lazy">
                            </a>
                        <?php endif; ?>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="lp-eyebrow mb-2" style="font-size:0.64rem;"><?= date('d M Y', strtotime($art['published_at'] ?? $art['created_at'])) ?></div>
                            <h3 class="h5 font-serif mb-2">
                                <a href="<?= base_url('blog/' . esc($art['slug'])) ?>"><?= esc($art['title']) ?></a>
                            </h3>
                            <p class="small text-muted flex-grow-1 mb-3"><?= esc(character_limiter(strip_tags($art['excerpt'] ?: $art['content']), 105)) ?></p>
                            <a href="<?= base_url('blog/' . esc($art['slug'])) ?>" class="small text-uppercase fw-semibold" style="font-size:0.72rem;letter-spacing:0.12em;color:var(--lp-accent);">
                                Baca Jurnal <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?= $this->endSection() ?>
