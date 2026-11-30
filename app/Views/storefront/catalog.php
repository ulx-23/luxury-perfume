<?= $this->extend('layouts/storefront') ?>

<?= $this->section('structured_data') ?>
<script type="application/ld+json">
<?= json_encode([
    '@context'        => 'https://schema.org',
    '@type'           => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => base_url()],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $catalogTitle, 'item' => current_url()],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
</script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
// Build active filter chips list
$activeChips = [];
if ($filters['q'] !== '')            $activeChips[] = 'Pencarian: "' . $filters['q'] . '"';
if ($filters['notes'] !== '')        $activeChips[] = 'Notes: ' . $filters['notes'];
if ($filters['category'] !== '')     $activeChips[] = 'Kategori: ' . $filters['category'];
foreach ($filters['categories'] as $c) $activeChips[] = 'Kategori: ' . $c;
if ($filters['brand'] !== '')        $activeChips[] = 'Brand: ' . $filters['brand'];
foreach ($filters['brands'] as $b)     $activeChips[] = 'Brand: ' . $b;
if ($filters['gender'] !== '')       $activeChips[] = 'Gender: ' . $filters['gender'];
foreach ($filters['genders'] as $g)    $activeChips[] = 'Gender: ' . $g;
if ($filters['concentration'] !== '') $activeChips[] = $filters['concentration'];
foreach ($filters['concentrations'] as $cc) $activeChips[] = $cc;
if ($filters['volume'] !== '')       $activeChips[] = $filters['volume'] . ' ml';
if ($filters['min_price'] !== '' || $filters['max_price'] !== '') {
    $activeChips[] = 'Harga: ' . ($filters['min_price'] ? format_rupiah($filters['min_price']) : 'Rp 0') . ' – ' . ($filters['max_price'] ? format_rupiah($filters['max_price']) : '∞');
}
if ($filters['rating'] !== '')       $activeChips[] = 'Rating ≥ ' . $filters['rating'] . '★';
if ($filters['availability'] === 'in_stock') $activeChips[] = 'Stok Tersedia';
if ($filters['discounted'] !== '')   $activeChips[] = 'Promo Diskon';
?>

<div class="container-luxury py-4 py-lg-5">
    <!-- 5.1 Catalog Header -->
    <nav aria-label="breadcrumb" class="mb-2">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url() ?>">Beranda</a></li>
            <li class="breadcrumb-item active"><?= esc($catalogTitle) ?></li>
        </ol>
    </nav>

    <div class="row align-items-end justify-content-between g-3 pb-4 mb-4 border-bottom">
        <div class="col-lg-7">
            <div class="lp-eyebrow">L'ESSENCE Catalogue</div>
            <h1 class="display-5 font-serif mt-1 mb-2"><?= esc($catalogTitle) ?></h1>
            <p class="text-muted small mb-0"><?= esc($catalogDesc) ?></p>
        </div>
        <div class="col-lg-5 text-lg-end">
            <span class="small text-muted">Ditemukan <strong class="text-dark tabular-nums"><?= (int) $totalProducts ?></strong> koleksi parfum</span>
        </div>
    </div>

    <div class="row g-4 g-xl-5">
        <!-- 5.2 Desktop Filter Sidebar -->
        <aside class="col-lg-3 d-none d-lg-block">
            <div class="bg-white border rounded-1 p-4">
                <?= view('storefront/_catalog_filter', ['idPrefix' => 'desk']) ?>
            </div>
        </aside>

        <!-- Product Grid Column -->
        <div class="col-lg-9">
            <!-- Mobile Filter Trigger + Sort & Per-Page Toolbar -->
            <div class="bg-white border rounded-1 p-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <button type="button" class="btn btn-outline-luxury btn-sm d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#lpMobileFilterDrawer">
                    <i class="bi bi-sliders me-1"></i> Filter Parfum <?= ! empty($activeChips) ? '(' . count($activeChips) . ')' : '' ?>
                </button>

                <div class="small text-muted d-none d-lg-block">
                    Menampilkan <strong><?= count($products) ?></strong> dari <strong><?= (int) $totalProducts ?></strong> parfum
                </div>

                <form action="<?= base_url('catalog') ?>" method="get" class="d-flex align-items-center gap-2 ms-auto">
                    <?php foreach (['q','notes','category','brand','gender','concentration','volume','min_price','max_price','rating','availability','discounted'] as $sk): ?>
                        <?php if (! empty($filters[$sk])): ?>
                            <input type="hidden" name="<?= esc($sk) ?>" value="<?= esc($filters[$sk]) ?>">
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <?php foreach (['categories','brands','genders','concentrations'] as $arrKey): ?>
                        <?php foreach (($filters[$arrKey] ?? []) as $av): ?>
                            <input type="hidden" name="<?= esc($arrKey) ?>[]" value="<?= esc($av) ?>">
                        <?php endforeach; ?>
                    <?php endforeach; ?>

                    <select name="per_page" class="form-select form-select-sm w-auto" onchange="this.form.submit()" aria-label="Jumlah per halaman">
                        <?php foreach ([9, 12, 24] as $pp): ?>
                            <option value="<?= $pp ?>" <?= (int) $filters['per_page'] === $pp ? 'selected' : '' ?>><?= $pp ?> / hal</option>
                        <?php endforeach; ?>
                    </select>

                    <select name="sort" class="form-select form-select-sm w-auto" onchange="this.form.submit()" aria-label="Urutkan">
                        <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Urutkan: Terbaru</option>
                        <option value="bestseller" <?= $filters['sort'] === 'bestseller' ? 'selected' : '' ?>>Terlaris</option>
                        <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Harga Terendah</option>
                        <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
                        <option value="rating" <?= $filters['sort'] === 'rating' ? 'selected' : '' ?>>Rating Tertinggi</option>
                    </select>
                </form>
            </div>

            <!-- Active Filter Chips -->
            <?php if (! empty($activeChips)): ?>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
                    <span class="small text-muted">Filter Aktif:</span>
                    <?php foreach ($activeChips as $chip): ?>
                        <span class="lp-chip"><?= esc($chip) ?></span>
                    <?php endforeach; ?>
                    <a href="<?= base_url('catalog') ?>" class="small text-danger fw-semibold ms-1">Hapus Semua</a>
                </div>
            <?php endif; ?>

            <!-- Product Cards Grid -->
            <?php if (empty($products)): ?>
                <div class="bg-white border rounded-1 p-5 text-center">
                    <i class="bi bi-search display-5 text-muted mb-3 d-block"></i>
                    <h2 class="h3 font-serif">Tidak Ada Parfum yang Sesuai</h2>
                    <p class="text-muted small mb-4">Coba kurangi beberapa kriteria filter atau cari dengan kata kunci notes lain.</p>
                    <a href="<?= base_url('catalog') ?>" class="btn btn-luxury">Reset Seluruh Filter</a>
                </div>
            <?php else: ?>
                <div class="row g-3 g-md-4">
                    <?php foreach ($products as $p): ?>
                        <div class="col-6 col-md-4">
                            <?= view('partials/product_card', ['p' => $p, 'userWishlistIds' => $userWishlistIds]) ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- 5.4 Pagination -->
                <div class="mt-5 pt-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
                    <div class="small text-muted">
                        Menampilkan <?= count($products) ?> dari total <?= (int) $totalProducts ?> parfum kurasi
                    </div>
                    <div>
                        <?= $pager->links('catalog', 'luxury_pager') ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Mobile Filter Offcanvas Drawer (Section 5.2 & 11) -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="lpMobileFilterDrawer" aria-labelledby="lpMobileFilterLabel">
    <div class="offcanvas-header border-bottom">
        <h2 class="h5 font-serif fw-bold mb-0" id="lpMobileFilterLabel">Filter Koleksi Parfum</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body">
        <?= view('storefront/_catalog_filter', ['idPrefix' => 'mob']) ?>
    </div>
</div>

<?= $this->endSection() ?>
