<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="container-luxury py-5">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= base_url() ?>">Beranda</a></li>
            <li class="breadcrumb-item active">Maison & Brand</li>
        </ol>
    </nav>

    <div class="row align-items-end justify-content-between g-3 pb-4 mb-4 border-bottom">
        <div class="col-lg-7">
            <div class="lp-eyebrow">Maisons de Parfum</div>
            <h1 class="display-5 font-serif mt-1 mb-2">Direktori Rumah Parfum Resmi</h1>
            <p class="text-muted mb-0">Kurasi rumah parfum haute couture Prancis, Timur Tengah, Italia, hingga perfumer artisan Nusantara.</p>
        </div>
        <div class="col-lg-5">
            <form action="<?= base_url('brands') ?>" method="get" class="d-flex gap-2">
                <input type="text" name="q" value="<?= esc($q) ?>" class="form-control form-control-sm" placeholder="Cari nama merek...">
                <select name="country" class="form-select form-select-sm" style="max-width:165px;" onchange="this.form.submit()">
                    <option value="">Semua Negara</option>
                    <?php foreach ($countries as $cn): ?>
                        <option value="<?= esc($cn) ?>" <?= $selectedCountry === $cn ? 'selected' : '' ?>><?= esc($cn) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-luxury btn-sm px-3">Cari</button>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <?php foreach ($brands as $br): ?>
            <div class="col-md-6 col-lg-4">
                <div class="bg-white border rounded-1 p-4 h-100 d-flex flex-column">
                    <div class="mb-3 border-bottom pb-3 text-center">
                        <img src="<?= media_url($br['logo'], 'uploads/brands/maison-royale.svg') ?>" alt="<?= esc($br['name']) ?>" style="max-height:76px;width:auto;">
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h2 class="h4 font-serif mb-0"><?= esc($br['name']) ?></h2>
                        <span class="badge bg-light text-dark border fw-normal"><?= (int) $br['product_count'] ?> Parfum</span>
                    </div>
                    <?php if (! empty($br['country_origin'])): ?>
                        <div class="lp-eyebrow mb-2" style="font-size:0.65rem;"><?= esc($br['country_origin']) ?></div>
                    <?php endif; ?>
                    <p class="small text-muted flex-grow-1 mb-4"><?= esc($br['description']) ?></p>
                    <a href="<?= base_url('catalog?brand=' . urlencode($br['slug'])) ?>" class="btn btn-outline-luxury btn-sm w-100">
                        Lihat Koleksi <?= esc($br['name']) ?>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?= $this->endSection() ?>
