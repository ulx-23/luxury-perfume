<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="adm-eyebrow">Fragrance Vault &bull; Product Specification</div>
        <h2 class="h4 font-serif fw-bold mb-0"><?= esc($product['name']) ?></h2>
        <div class="small text-muted mt-1">
            SKU: <code><?= esc($product['sku']) ?></code> &bull;
            Slug: <code>/product/<?= esc($product['slug']) ?></code> &bull;
            <?= (int) $product['is_active'] === 1
                ? '<span class="badge bg-success-subtle text-success border">Aktif di Etalase</span>'
                : '<span class="badge bg-secondary-subtle text-secondary border">Nonaktif (Draft)</span>' ?>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('admin/products') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <?php if ((int) $product['is_active'] === 1): ?>
            <a href="<?= base_url('product/' . esc($product['slug'])) ?>" target="_blank" class="btn btn-sm btn-outline-dark">
                <i class="bi bi-box-arrow-up-right me-1"></i> Lihat di Butik
            </a>
        <?php endif; ?>
        <form action="<?= base_url('admin/products/duplicate/' . (int) $product['id']) ?>" method="post" class="m-0">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-sm btn-outline-dark">
                <i class="bi bi-copy me-1"></i> Duplikat
            </button>
        </form>
        <a href="<?= base_url('admin/products/edit/' . (int) $product['id']) ?>" class="btn btn-sm btn-adm-gold">
            <i class="bi bi-pencil-square me-1"></i> Edit Produk & Variasi
        </a>
        <form action="<?= base_url('admin/products/delete/' . (int) $product['id']) ?>" method="post" class="m-0" onsubmit="return confirm('Hapus produk parfum ini secara permanen?');">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-trash me-1"></i> Hapus
            </button>
        </form>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Studio Visuals & Description -->
    <div class="col-lg-4">
        <div class="adm-card p-4 mb-4">
            <div class="adm-eyebrow mb-2">Studio Photography</div>
            <div class="row g-2 mb-3">
                <div class="col-6">
                    <div class="border rounded p-1 bg-light text-center">
                        <img src="<?= media_url($product['main_image']) ?>" alt="Main" class="img-fluid rounded" style="aspect-ratio:4/5;object-fit:cover;">
                        <div class="text-muted mt-1" style="font-size:0.68rem;">Foto Utama</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="border rounded p-1 bg-light text-center">
                        <?php if (! empty($product['hover_image'])): ?>
                            <img src="<?= media_url($product['hover_image']) ?>" alt="Hover" class="img-fluid rounded" style="aspect-ratio:4/5;object-fit:cover;">
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-center text-muted small" style="aspect-ratio:4/5;">Tidak ada</div>
                        <?php endif; ?>
                        <div class="text-muted mt-1" style="font-size:0.68rem;">Foto Hover</div>
                    </div>
                </div>
            </div>

            <?php if (! empty($gallery)): ?>
                <div class="small fw-semibold mb-2">Galeri Tambahan (<?= count($gallery) ?>)</div>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($gallery as $g): ?>
                        <img src="<?= media_url($g['image_path']) ?>" alt="" class="rounded border" style="width:58px;height:72px;object-fit:cover;">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="adm-card p-4">
            <div class="adm-eyebrow mb-2">Klasifikasi & Statistik</div>
            <table class="table table-sm small mb-0">
                <tr><td class="text-muted">Maison / Brand</td><td class="fw-semibold text-end"><?= esc($product['brand_name'] ?? '-') ?></td></tr>
                <tr><td class="text-muted">Kategori Utama</td><td class="fw-semibold text-end"><?= esc($product['category_name'] ?? '-') ?></td></tr>
                <tr><td class="text-muted">Konsentrasi</td><td class="fw-semibold text-end"><?= esc($product['concentration']) ?></td></tr>
                <tr><td class="text-muted">Gender</td><td class="fw-semibold text-end"><?= esc($product['gender']) ?></td></tr>
                <tr><td class="text-muted">Harga Etalase</td><td class="fw-bold text-end"><?= format_rupiah($product['base_price']) ?></td></tr>
                <?php if (! empty($product['discount_price'])): ?>
                    <tr><td class="text-muted">Harga Diskon</td><td class="fw-bold text-danger text-end"><?= format_rupiah($product['discount_price']) ?></td></tr>
                <?php endif; ?>
                <tr><td class="text-muted">Total Stok Botol</td><td class="fw-bold text-end"><?= (int) $product['stock'] ?> unit</td></tr>
                <tr><td class="text-muted">Terjual</td><td class="fw-semibold text-end"><?= (int) $product['sold_count'] ?> unit</td></tr>
                <tr><td class="text-muted">Rating Rata-rata</td><td class="fw-semibold text-end"><?= number_format((float) $product['rating_avg'], 1) ?> ★ (<?= (int) $product['rating_count'] ?> ulasan)</td></tr>
            </table>
        </div>
    </div>

    <!-- Right Column: Olfactory Notes, Multi-Size Variants & Stock Log -->
    <div class="col-lg-8">
        <div class="adm-card p-4 mb-4">
            <div class="adm-eyebrow mb-1">Olfactory Architecture</div>
            <h3 class="h5 font-serif fw-bold mb-3">Profil Aroma & Deskripsi</h3>
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <div class="p-3 rounded border bg-light h-100">
                        <div class="adm-eyebrow">Top Notes</div>
                        <div class="fw-semibold small"><?= esc($product['top_notes'] ?: '-') ?></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded border bg-light h-100">
                        <div class="adm-eyebrow">Middle Notes</div>
                        <div class="fw-semibold small"><?= esc($product['middle_notes'] ?: '-') ?></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded border bg-light h-100">
                        <div class="adm-eyebrow">Base Notes</div>
                        <div class="fw-semibold small"><?= esc($product['base_notes'] ?: '-') ?></div>
                    </div>
                </div>
            </div>
            <div class="row g-2 small text-muted mb-3">
                <div class="col-sm-4"><strong>Family:</strong> <?= esc($product['fragrance_family'] ?: '-') ?></div>
                <div class="col-sm-4"><strong>Karakter:</strong> <?= esc($product['scent_character'] ?: '-') ?></div>
                <div class="col-sm-4"><strong>Ketahanan:</strong> <?= esc($product['longevity_info'] ?: '-') ?></div>
            </div>
            <?php if (! empty($product['short_description'])): ?>
                <p class="fw-medium small mb-2"><?= esc($product['short_description']) ?></p>
            <?php endif; ?>
            <div class="small text-muted"><?= $product['description'] ?></div>
        </div>

        <!-- Multi-Size Variants Table -->
        <div class="adm-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <div class="adm-eyebrow mb-0">Bottle Sizes & Pricing</div>
                    <h3 class="h6 font-serif fw-bold mb-0">Daftar Variasi Ukuran Botol</h3>
                </div>
                <a href="<?= base_url('admin/inventory') ?>" class="btn btn-xs btn-outline-dark btn-sm py-0 px-2">Kelola Mutasi Stok</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle small mb-0">
                    <thead>
                        <tr>
                            <th>Ukuran</th>
                            <th>SKU Variasi</th>
                            <th class="text-end">Harga Normal</th>
                            <th class="text-end">Harga Diskon</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Reservasi</th>
                            <th class="text-end">Berat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($variants as $v): ?>
                            <tr>
                                <td class="fw-semibold">
                                    <?= esc($v['variant_name']) ?>
                                    <?php if ((int) $v['is_default'] === 1): ?>
                                        <span class="badge bg-dark ms-1" style="font-size:0.62rem;">Default</span>
                                    <?php endif; ?>
                                </td>
                                <td><code><?= esc($v['sku']) ?></code></td>
                                <td class="text-end"><?= format_rupiah($v['price']) ?></td>
                                <td class="text-end text-danger"><?= $v['discount_price'] ? format_rupiah($v['discount_price']) : '—' ?></td>
                                <td class="text-center fw-bold <?= (int) $v['stock'] <= 0 ? 'text-danger' : '' ?>"><?= (int) $v['stock'] ?></td>
                                <td class="text-center text-muted"><?= (int) ($v['reserved_stock'] ?? 0) ?></td>
                                <td class="text-end"><?= (int) $v['weight_grams'] ?> g</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Stock Movements -->
        <div class="adm-card p-4">
            <div class="adm-eyebrow mb-1">Inventory Audit</div>
            <h3 class="h6 font-serif fw-bold mb-3">Riwayat Mutasi Stok Terbaru</h3>
            <?php if (empty($movements)): ?>
                <div class="text-muted small">Belum ada riwayat mutasi stok tercatat untuk produk ini.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm align-middle small mb-0">
                        <thead>
                            <tr><th>Waktu</th><th>Variasi</th><th>Tipe</th><th class="text-center">Qty</th><th>Catatan</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($movements as $mv): ?>
                                <tr>
                                    <td class="text-muted"><?= esc($mv['created_at']) ?></td>
                                    <td><?= esc($mv['variant_name'] ?? '-') ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= esc($mv['movement_type']) ?></span></td>
                                    <td class="text-center fw-bold"><?= (int) $mv['quantity'] > 0 ? '+' . (int) $mv['quantity'] : (int) $mv['quantity'] ?></td>
                                    <td class="text-muted"><?= esc($mv['notes'] ?? $mv['reference_code'] ?? '') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
