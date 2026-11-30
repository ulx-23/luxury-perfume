<?php
$selCats   = array_values(array_unique(array_filter(array_merge([$filters['category'] ?? ''], $filters['categories'] ?? []))));
$selBrands = array_values(array_unique(array_filter(array_merge([$filters['brand'] ?? ''], $filters['brands'] ?? []))));
$selGender = array_values(array_unique(array_filter(array_merge([$filters['gender'] ?? ''], $filters['genders'] ?? []))));
$selConc   = array_values(array_unique(array_filter(array_merge([$filters['concentration'] ?? ''], $filters['concentrations'] ?? []))));
$prefix    = $idPrefix ?? 'desk';
?>
<form action="<?= base_url('catalog') ?>" method="get">
    <input type="hidden" name="sort" value="<?= esc($filters['sort']) ?>">
    <input type="hidden" name="per_page" value="<?= (int) $filters['per_page'] ?>">

    <!-- Keyword -->
    <div class="lp-filter-group">
        <div class="lp-filter-title">Pencarian Kata Kunci</div>
        <input type="text" name="q" value="<?= esc($filters['q']) ?>" class="form-control form-control-sm" placeholder="Nama parfum atau SKU...">
    </div>

    <!-- Notes / Aroma -->
    <div class="lp-filter-group">
        <div class="lp-filter-title">Notes / Karakter Aroma</div>
        <input type="text" name="notes" value="<?= esc($filters['notes']) ?>" class="form-control form-control-sm mb-2" placeholder="Contoh: Oud, Rose, Vanilla...">
        <div class="d-flex flex-wrap gap-1">
            <?php foreach (array_slice($popularNotes, 0, 6) as $pn): ?>
                <a href="<?= base_url('catalog?notes=' . urlencode($pn)) ?>" class="lp-chip <?= strcasecmp($filters['notes'], $pn) === 0 ? 'border-dark fw-semibold' : '' ?>" style="font-size:0.71rem;padding:0.18rem 0.55rem;">
                    <?= esc($pn) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Categories (Multi-select Checkboxes) -->
    <div class="lp-filter-group">
        <div class="lp-filter-title">Kategori</div>
        <div style="max-height:175px;overflow-y:auto;" class="pe-1">
            <?php foreach ($categories as $cat): ?>
                <div class="form-check mb-1">
                    <input class="form-check-input" type="checkbox" name="categories[]" value="<?= esc($cat['slug']) ?>" id="<?= $prefix ?>_cat_<?= (int) $cat['id'] ?>" <?= in_array($cat['slug'], $selCats, true) ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="<?= $prefix ?>_cat_<?= (int) $cat['id'] ?>">
                        <?= esc($cat['name']) ?>
                    </label>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Brands (Multi-select Checkboxes) -->
    <div class="lp-filter-group">
        <div class="lp-filter-title">Maison / Brand</div>
        <div style="max-height:165px;overflow-y:auto;" class="pe-1">
            <?php foreach ($brands as $br): ?>
                <div class="form-check mb-1">
                    <input class="form-check-input" type="checkbox" name="brands[]" value="<?= esc($br['slug']) ?>" id="<?= $prefix ?>_br_<?= (int) $br['id'] ?>" <?= in_array($br['slug'], $selBrands, true) ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="<?= $prefix ?>_br_<?= (int) $br['id'] ?>">
                        <?= esc($br['name']) ?>
                    </label>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Gender -->
    <div class="lp-filter-group">
        <div class="lp-filter-title">Gender</div>
        <?php foreach ($genders as $g): ?>
            <div class="form-check mb-1">
                <input class="form-check-input" type="checkbox" name="genders[]" value="<?= esc($g) ?>" id="<?= $prefix ?>_gen_<?= esc($g) ?>" <?= in_array($g, $selGender, true) ? 'checked' : '' ?>>
                <label class="form-check-label small" for="<?= $prefix ?>_gen_<?= esc($g) ?>"><?= esc($g) ?></label>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Concentration -->
    <div class="lp-filter-group">
        <div class="lp-filter-title">Konsentrasi Parfum</div>
        <?php foreach ($concentrations as $conc): ?>
            <div class="form-check mb-1">
                <input class="form-check-input" type="checkbox" name="concentrations[]" value="<?= esc($conc) ?>" id="<?= $prefix ?>_conc_<?= md5($conc) ?>" <?= in_array($conc, $selConc, true) ? 'checked' : '' ?>>
                <label class="form-check-label small" for="<?= $prefix ?>_conc_<?= md5($conc) ?>"><?= esc($conc) ?></label>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Bottle Volume -->
    <div class="lp-filter-group">
        <div class="lp-filter-title">Ukuran Botol</div>
        <select name="volume" class="form-select form-select-sm">
            <option value="">Semua Ukuran (ml)</option>
            <?php foreach ($volumes as $vol): ?>
                <option value="<?= (int) $vol ?>" <?= (string) $filters['volume'] === (string) $vol ? 'selected' : '' ?>><?= (int) $vol ?> ml</option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Price Range Slider + Inputs -->
    <div class="lp-filter-group">
        <div class="lp-filter-title">Rentang Harga (IDR)</div>
        <input type="range" class="form-range mb-2" min="200000" max="3500000" step="50000"
               value="<?= (int) ($filters['max_price'] ?: 3500000) ?>"
               oninput="this.nextElementSibling.querySelector('.js-max-price-input').value = this.value">
        <div class="row g-2">
            <div class="col-6">
                <input type="number" name="min_price" value="<?= esc($filters['min_price']) ?>" class="form-control form-control-sm" placeholder="Min (Rp)">
            </div>
            <div class="col-6">
                <input type="number" name="max_price" value="<?= esc($filters['max_price']) ?>" class="form-control form-control-sm js-max-price-input" placeholder="Maks (Rp)">
            </div>
        </div>
    </div>

    <!-- Availability & Minimum Rating -->
    <div class="lp-filter-group border-bottom-0 pb-2">
        <div class="lp-filter-title">Ketersediaan & Rating</div>
        <select name="availability" class="form-select form-select-sm mb-2">
            <option value="">Tersedia & Habis</option>
            <option value="in_stock" <?= $filters['availability'] === 'in_stock' ? 'selected' : '' ?>>Hanya Stok Tersedia</option>
            <option value="out_of_stock" <?= $filters['availability'] === 'out_of_stock' ? 'selected' : '' ?>>Stok Habis</option>
        </select>
        <select name="rating" class="form-select form-select-sm">
            <option value="">Semua Rating</option>
            <option value="4" <?= $filters['rating'] === '4' ? 'selected' : '' ?>>★★★★☆ (4.0 ke atas)</option>
            <option value="3" <?= $filters['rating'] === '3' ? 'selected' : '' ?>>★★★☆☆ (3.0 ke atas)</option>
        </select>
    </div>

    <div class="d-grid gap-2 mt-3">
        <button type="submit" class="btn btn-luxury btn-sm py-2">Terapkan Filter</button>
        <a href="<?= base_url('catalog') ?>" class="btn btn-outline-luxury btn-sm py-2">Reset Filter</a>
    </div>
</form>
