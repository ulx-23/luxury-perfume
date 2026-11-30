<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php $p = $product ?? []; ?>
<script>window.LP_CSRF_HASH = '<?= csrf_hash() ?>';</script>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <div class="adm-eyebrow">Fragrance Vault &bull; <?= ! empty($p['id']) ? 'Edit Parfum' : 'Tambah Parfum Baru' ?></div>
        <h2 class="h5 font-serif fw-bold mb-0"><?= ! empty($p['id']) ? esc($p['name']) : 'Formulir Produk Parfum & Multi-Ukuran' ?></h2>
    </div>
    <div class="d-flex gap-2">
        <?php if (! empty($p['id'])): ?>
            <a href="<?= base_url('admin/products/show/' . (int) $p['id']) ?>" class="btn btn-sm btn-outline-dark">
                <i class="bi bi-eye me-1"></i> Lihat Detail
            </a>
        <?php endif; ?>
        <a href="<?= base_url('admin/products') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>
</div>

<form action="<?= base_url('admin/products/save') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) ($p['id'] ?? 0) ?>">

    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Core Info -->
            <div class="adm-card p-4 mb-4">
                <h2 class="h6 font-serif fw-bold mb-3 pb-2 border-bottom">Informasi Utama Parfum</h2>
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Nama Parfum *</label>
                        <input type="text" name="name" value="<?= esc($p['name'] ?? '') ?>" required class="form-control form-control-sm">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">SKU Induk *</label>
                        <input type="text" name="sku" value="<?= esc($p['sku'] ?? '') ?>" required class="form-control form-control-sm text-uppercase" placeholder="MLR-OUD-001">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Slug URL (Kosongkan untuk otomatis)</label>
                        <input type="text" name="slug" value="<?= esc($p['slug'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Konsentrasi</label>
                        <select name="concentration" class="form-select form-select-sm">
                            <?php foreach (['Extrait de Parfum', 'Eau de Parfum', 'Eau de Toilette', 'Eau de Cologne'] as $c): ?>
                                <option value="<?= $c ?>" <?= ($p['concentration'] ?? 'Eau de Parfum') === $c ? 'selected' : '' ?>><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Gender</label>
                        <select name="gender" class="form-select form-select-sm">
                            <?php foreach (['Unisex', 'Pria', 'Wanita'] as $g): ?>
                                <option value="<?= $g ?>" <?= ($p['gender'] ?? 'Unisex') === $g ? 'selected' : '' ?>><?= $g ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Deskripsi Singkat</label>
                        <input type="text" name="short_description" value="<?= esc($p['short_description'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Deskripsi Lengkap (Mendukung HTML Paragraf)</label>
                        <textarea name="description" rows="4" class="form-control form-control-sm"><?= esc($p['description'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Olfactory Notes -->
            <div class="adm-card p-4 mb-4">
                <h2 class="h6 font-serif fw-bold mb-3 pb-2 border-bottom">Piramida Aroma & Ketahanan</h2>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Top Notes</label>
                        <input type="text" name="top_notes" value="<?= esc($p['top_notes'] ?? '') ?>" class="form-control form-control-sm" placeholder="Bergamot, Saffron...">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Middle Notes</label>
                        <input type="text" name="middle_notes" value="<?= esc($p['middle_notes'] ?? '') ?>" class="form-control form-control-sm" placeholder="Damask Rose, Jasmine...">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Base Notes</label>
                        <input type="text" name="base_notes" value="<?= esc($p['base_notes'] ?? '') ?>" class="form-control form-control-sm" placeholder="Oud, Amber, Sandalwood...">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Fragrance Family</label>
                        <input type="text" name="fragrance_family" value="<?= esc($p['fragrance_family'] ?? '') ?>" class="form-control form-control-sm" placeholder="Oriental Oud, Floral Rose...">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Karakter Aroma</label>
                        <input type="text" name="scent_character" value="<?= esc($p['scent_character'] ?? '') ?>" class="form-control form-control-sm" placeholder="Woody, Spicy, Floral">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Ketahanan Aroma</label>
                        <input type="text" name="longevity_info" value="<?= esc($p['longevity_info'] ?? '8 – 12 Jam') ?>" class="form-control form-control-sm">
                    </div>
                </div>
            </div>

            <!-- Multi-Size Variants Editor -->
            <div class="adm-card p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h2 class="h6 font-serif fw-bold mb-0">Variasi Ukuran Botol, Harga & Stok (30ml / 50ml / 100ml)</h2>
                    <button type="button" id="btnAddVariantRow" class="btn btn-sm btn-adm-primary py-1 px-2">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Ukuran
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm align-middle small" id="variantTable">
                        <thead>
                            <tr>
                                <th>Def</th>
                                <th>Nama Variasi</th>
                                <th>SKU Variasi</th>
                                <th>ml</th>
                                <th>Harga (Rp)</th>
                                <th>Harga Diskon</th>
                                <th>Stok</th>
                                <th>Berat(g)</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $rowsToRender = ! empty($variants) ? $variants : [
                                ['id' => 0, 'variant_name' => '50 ml', 'sku' => '', 'volume_ml' => 50, 'price' => 950000, 'discount_price' => '', 'stock' => 15, 'weight_grams' => 270, 'is_default' => 0],
                                ['id' => 0, 'variant_name' => '100 ml', 'sku' => '', 'volume_ml' => 100, 'price' => 1500000, 'discount_price' => '', 'stock' => 20, 'weight_grams' => 410, 'is_default' => 1],
                            ];
                            ?>
                            <?php foreach ($rowsToRender as $idx => $vr): ?>
                                <tr>
                                    <td><input type="radio" name="var_default_index" value="<?= $idx ?>" <?= (int) ($vr['is_default'] ?? 0) === 1 ? 'checked' : '' ?>></td>
                                    <td>
                                        <input type="hidden" name="var_id[]" value="<?= (int) ($vr['id'] ?? 0) ?>">
                                        <input type="text" name="var_name[]" value="<?= esc($vr['variant_name']) ?>" class="form-control form-control-sm" required>
                                    </td>
                                    <td><input type="text" name="var_sku[]" value="<?= esc($vr['sku']) ?>" class="form-control form-control-sm text-uppercase" placeholder="AUTO"></td>
                                    <td><input type="number" name="var_volume[]" value="<?= (int) $vr['volume_ml'] ?>" class="form-control form-control-sm" style="width:68px;"></td>
                                    <td><input type="number" name="var_price[]" value="<?= (float) $vr['price'] ?>" class="form-control form-control-sm"></td>
                                    <td><input type="number" name="var_discount[]" value="<?= esc($vr['discount_price'] ?? '') ?>" class="form-control form-control-sm" placeholder="Opsional"></td>
                                    <td><input type="number" name="var_stock[]" value="<?= (int) $vr['stock'] ?>" min="0" class="form-control form-control-sm" style="width:68px;"></td>
                                    <td><input type="number" name="var_weight[]" value="<?= (int) $vr['weight_grams'] ?>" class="form-control form-control-sm" style="width:68px;"></td>
                                    <td><button type="button" class="btn btn-sm btn-link text-danger p-0 js-remove-var" title="Hapus variasi"><i class="bi bi-x-circle"></i></button></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Sidebar: Brand, Categories, Pricing, Media Library + Upload, Status -->
        <div class="col-lg-4">
            <div class="adm-card p-4 mb-4">
                <h2 class="h6 font-serif fw-bold mb-3 pb-2 border-bottom">Klasifikasi & Harga Etalase</h2>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Merek / Brand</label>
                    <select name="brand_id" class="form-select form-select-sm">
                        <option value="">-- Pilih Merek --</option>
                        <?php foreach ($brands as $br): ?>
                            <option value="<?= (int) $br['id'] ?>" <?= (int) ($p['brand_id'] ?? 0) === (int) $br['id'] ? 'selected' : '' ?>><?= esc($br['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kategori Utama</label>
                    <select name="category_id" class="form-select form-select-sm">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int) $cat['id'] ?>" <?= (int) ($p['category_id'] ?? 0) === (int) $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kategori Tambahan</label>
                    <div class="border rounded p-2 bg-light" style="max-height:135px;overflow-y:auto;">
                        <?php foreach ($categories as $cat): ?>
                            <div class="form-check small">
                                <input class="form-check-input" type="checkbox" name="extra_categories[]" value="<?= (int) $cat['id'] ?>" id="ec<?= (int) $cat['id'] ?>" <?= in_array((int) $cat['id'], $selectedCats ?? [], true) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="ec<?= (int) $cat['id'] ?>"><?= esc($cat['name']) ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Harga Etalase (Rp) *</label>
                        <input type="number" name="base_price" value="<?= esc($p['base_price'] ?? 1500000) ?>" required class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Harga Diskon (Rp)</label>
                        <input type="number" name="discount_price" value="<?= esc($p['discount_price'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                </div>
            </div>

            <div class="adm-card p-4 mb-4">
                <h2 class="h6 font-serif fw-bold mb-3 pb-2 border-bottom">Foto Produk & Media Library</h2>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Foto Utama (4:5 Studio)</label>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <img id="prevProdMain" src="<?= media_url($p['main_image'] ?? 'uploads/products/oud-velours.webp') ?>" alt="" class="rounded border" style="width:52px;height:65px;object-fit:cover;">
                        <div class="flex-grow-1">
                            <div class="input-group input-group-sm mb-1">
                                <input type="text" name="main_image_path" id="inpProdMain" value="<?= esc($p['main_image'] ?? '') ?>" class="form-control" placeholder="Pilih dari Media Library...">
                                <button type="button" class="btn btn-outline-dark" data-media-target="#inpProdMain" data-media-preview="#prevProdMain" title="Pilih dari Media Library"><i class="bi bi-images"></i></button>
                            </div>
                            <input type="file" name="main_image" accept="image/*" class="form-control form-control-sm">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Foto Hover Close-Up (Opsional)</label>
                    <div class="input-group input-group-sm mb-1">
                        <input type="text" name="hover_image_path" id="inpProdHover" value="<?= esc($p['hover_image'] ?? '') ?>" class="form-control" placeholder="Path gambar hover...">
                        <button type="button" class="btn btn-outline-dark" data-media-target="#inpProdHover" title="Pilih dari Media Library"><i class="bi bi-images"></i></button>
                    </div>
                    <input type="file" name="hover_image" accept="image/*" class="form-control form-control-sm">
                </div>

                <div class="mb-2">
                    <label class="form-label small fw-semibold">Upload Galeri Tambahan</label>
                    <input type="file" name="gallery_images[]" multiple accept="image/*" class="form-control form-control-sm">
                </div>

                <?php if (! empty($gallery)): ?>
                    <div class="small fw-semibold mt-3 mb-2">Galeri Tersimpan</div>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($gallery as $gi): ?>
                            <div class="position-relative border rounded p-1 bg-light">
                                <img src="<?= media_url($gi['image_path']) ?>" alt="" style="width:48px;height:60px;object-fit:cover;">
                                <button type="button" class="btn btn-danger btn-sm p-0 position-absolute top-0 end-0 rounded-circle js-del-gallery-img"
                                        data-img-id="<?= (int) $gi['id'] ?>"
                                        style="width:18px;height:18px;line-height:1;font-size:0.65rem;"
                                        title="Hapus foto ini">&times;</button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="adm-card p-4 mb-4">
                <h2 class="h6 font-serif fw-bold mb-3 pb-2 border-bottom">Status & Penempatan</h2>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="swActive" <?= (int) ($p['is_active'] ?? 1) === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label small fw-semibold" for="swActive">Produk Aktif Tampil di Katalog</label>
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="swFeat" <?= (int) ($p['is_featured'] ?? 0) === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="swFeat">Parfum Unggulan (Signature)</label>
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="is_recommended" value="1" id="swRec" <?= (int) ($p['is_recommended'] ?? 0) === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="swRec">Rekomendasi Kurator</label>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="is_flash_sale" value="1" id="swFlash" <?= (int) ($p['is_flash_sale'] ?? 0) === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="swFlash">Label Flash Sale</label>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-adm-gold py-2"><i class="bi bi-check2-circle me-1"></i> Simpan Produk & Variasi</button>
                    <a href="<?= base_url('admin/products') ?>" class="btn btn-outline-secondary btn-sm">Batal</a>
                </div>
            </div>
        </div>
    </div>
</form>

<form action="" method="post" id="delGalleryImgForm" class="d-none">
    <?= csrf_field() ?>
</form>

<?= view('admin/website/_media_picker_modal') ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('btnAddVariantRow')?.addEventListener('click', () => {
    const tbody = document.querySelector('#variantTable tbody');
    const idx = tbody.querySelectorAll('tr').length;
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="radio" name="var_default_index" value="${idx}"></td>
        <td><input type="hidden" name="var_id[]" value="0"><input type="text" name="var_name[]" value="30 ml" class="form-control form-control-sm" required></td>
        <td><input type="text" name="var_sku[]" class="form-control form-control-sm text-uppercase" placeholder="AUTO"></td>
        <td><input type="number" name="var_volume[]" value="30" class="form-control form-control-sm" style="width:68px;"></td>
        <td><input type="number" name="var_price[]" value="750000" class="form-control form-control-sm"></td>
        <td><input type="number" name="var_discount[]" class="form-control form-control-sm" placeholder="Opsional"></td>
        <td><input type="number" name="var_stock[]" value="10" min="0" class="form-control form-control-sm" style="width:68px;"></td>
        <td><input type="number" name="var_weight[]" value="180" class="form-control form-control-sm" style="width:68px;"></td>
        <td><button type="button" class="btn btn-sm btn-link text-danger p-0 js-remove-var"><i class="bi bi-x-circle"></i></button></td>
    `;
    tbody.appendChild(tr);
});

document.addEventListener('click', (e) => {
    const btn = e.target.closest('.js-remove-var');
    if (btn) {
        const tbody = document.querySelector('#variantTable tbody');
        if (tbody.querySelectorAll('tr').length > 1) {
            btn.closest('tr').remove();
        }
    }

    const delGal = e.target.closest('.js-del-gallery-img');
    if (delGal && confirm('Hapus foto galeri ini?')) {
        const gForm = document.getElementById('delGalleryImgForm');
        gForm.action = '<?= rtrim(base_url(), '/') ?>/admin/products/image/delete/' + delGal.getAttribute('data-img-id');
        gForm.submit();
    }
});
</script>
<?= $this->endSection() ?>
