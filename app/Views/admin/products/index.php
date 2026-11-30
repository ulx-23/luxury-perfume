<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<!-- Search, Multi-Filter & Create Toolbar -->
<div class="adm-card p-3 mb-3">
    <form action="<?= base_url('admin/products') ?>" method="get" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Pencarian</label>
            <input type="text" name="q" value="<?= esc($filters['q']) ?>" class="form-control form-control-sm" placeholder="SKU, nama parfum, brand...">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Kategori</label>
            <select name="category_id" class="form-select form-select-sm">
                <option value="">Semua Kategori</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= $filters['category_id'] === (string) $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Merek</label>
            <select name="brand_id" class="form-select form-select-sm">
                <option value="">Semua Merek</option>
                <?php foreach ($brands as $br): ?>
                    <option value="<?= (int) $br['id'] ?>" <?= $filters['brand_id'] === (string) $br['id'] ? 'selected' : '' ?>><?= esc($br['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Status & Stok</label>
            <select name="stock" class="form-select form-select-sm">
                <option value="">Semua Stok</option>
                <option value="low" <?= $filters['stock'] === 'low' ? 'selected' : '' ?>>Stok Menipis</option>
                <option value="out" <?= $filters['stock'] === 'out' ? 'selected' : '' ?>>Stok Habis</option>
            </select>
        </div>
        <div class="col-6 col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-adm-primary px-3">Filter</button>
            <a href="<?= base_url('admin/products') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
            <a href="<?= base_url('admin/products/create') ?>" class="btn btn-sm btn-adm-gold ms-auto text-nowrap">
                <i class="bi bi-plus-lg me-1"></i>Tambah Parfum
            </a>
        </div>
    </form>
</div>

<!-- Bulk Actions + Product CRUD Table -->
<div class="adm-card p-3">
    <form action="<?= base_url('admin/products/bulk') ?>" method="post" id="bulkProductForm">
        <?= csrf_field() ?>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
            <div class="d-flex align-items-center gap-2">
                <select name="bulk_action" class="form-select form-select-sm w-auto" required>
                    <option value="">Pilih Bulk Action...</option>
                    <option value="activate">Aktifkan Produk Terpilih</option>
                    <option value="deactivate">Nonaktifkan Produk Terpilih</option>
                    <option value="feature">Tandai Signature Collection</option>
                    <option value="unfeature">Hapus Tanda Signature</option>
                    <option value="delete">Hapus Produk Terpilih</option>
                </select>
                <button type="submit" class="btn btn-sm btn-outline-dark" onclick="return confirm('Jalankan aksi massal pada produk terpilih?');">Terapkan</button>
            </div>
            <span class="small text-muted">Menampilkan <?= count($products) ?> produk</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead>
                    <tr>
                        <th style="width:32px;"><input type="checkbox" class="form-check-input" id="chkAllProducts"></th>
                        <th>Flacon</th>
                        <th>SKU & Nama Parfum</th>
                        <th>Maison / Kategori</th>
                        <th>Konsentrasi & Ukuran</th>
                        <th class="text-end">Harga Etalase</th>
                        <th class="text-center">Total Stok</th>
                        <th>Status</th>
                        <th class="text-end">Aksi CRUD</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                Tidak ada produk parfum yang cocok dengan filter pencarian.
                                <div class="mt-2"><a href="<?= base_url('admin/products/create') ?>" class="btn btn-sm btn-adm-gold"><i class="bi bi-plus-lg me-1"></i>Tambah Produk Baru</a></div>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td><input type="checkbox" class="form-check-input js-prod-chk" name="product_ids[]" value="<?= (int) $p['id'] ?>"></td>
                            <td>
                                <a href="<?= base_url('admin/products/show/' . (int) $p['id']) ?>">
                                    <img src="<?= media_url($p['main_image']) ?>" alt="<?= esc($p['name']) ?>" class="rounded-1 border" style="width:44px;height:55px;object-fit:cover;">
                                </a>
                            </td>
                            <td>
                                <a href="<?= base_url('admin/products/show/' . (int) $p['id']) ?>" class="fw-bold text-dark text-decoration-none d-block">
                                    <?= esc($p['name']) ?>
                                </a>
                                <code><?= esc($p['sku']) ?></code>
                                <?php if ((int) $p['is_featured'] === 1): ?>
                                    <span class="badge bg-warning text-dark ms-1">Signature</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-medium"><?= esc($p['brand_name'] ?? '-') ?></div>
                                <span class="text-muted"><?= esc($p['category_name'] ?? '-') ?></span>
                            </td>
                            <td>
                                <div><?= esc($p['concentration']) ?> &bull; <span class="text-muted"><?= esc($p['gender']) ?></span></div>
                                <span class="badge bg-light text-dark border mt-1" style="font-size:0.68rem;">
                                    <?= (int) ($p['variants_count'] ?? 1) ?> Variasi Botol
                                </span>
                            </td>
                            <td class="text-end">
                                <?php if ($p['discount_price']): ?>
                                    <div class="text-decoration-line-through text-muted" style="font-size:0.72rem;"><?= format_rupiah($p['base_price']) ?></div>
                                    <div class="fw-bold text-danger"><?= format_rupiah($p['discount_price']) ?></div>
                                <?php else: ?>
                                    <div class="fw-bold"><?= format_rupiah($p['base_price']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-center fw-bold <?= (int) $p['stock'] <= 0 ? 'text-danger' : '' ?>">
                                <?= (int) $p['stock'] ?>
                            </td>
                            <td>
                                <?= (int) $p['is_active'] === 1
                                    ? '<span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>'
                                    : '<span class="badge bg-secondary-subtle text-secondary border">Nonaktif</span>' ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="btn-group btn-group-sm" role="group" aria-label="Aksi Produk">
                                    <a href="<?= base_url('admin/products/show/' . (int) $p['id']) ?>" class="btn btn-outline-secondary" title="Lihat Detail & Variasi">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <a href="<?= base_url('admin/products/edit/' . (int) $p['id']) ?>" class="btn btn-outline-dark" title="Edit Parfum">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <button type="button" class="btn btn-outline-secondary js-dup-product"
                                            data-id="<?= (int) $p['id'] ?>"
                                            data-name="<?= esc($p['name']) ?>"
                                            title="Duplikat Parfum">
                                        <i class="bi bi-copy"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger js-del-product"
                                            data-id="<?= (int) $p['id'] ?>"
                                            data-name="<?= esc($p['name']) ?>"
                                            title="Hapus Parfum">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </form>

    <!-- Standalone Action Form (Prevents Nested Form HTML Issues) -->
    <form action="" method="post" id="singleProductActionForm" class="d-none">
        <?= csrf_field() ?>
    </form>

    <div class="mt-3">
        <?= $pager->links('admin_products', 'luxury_pager') ?>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('chkAllProducts')?.addEventListener('change', function () {
    document.querySelectorAll('.js-prod-chk').forEach(cb => { cb.checked = this.checked; });
});

const singleForm = document.getElementById('singleProductActionForm');
const baseUrl = '<?= rtrim(base_url(), '/') ?>/';

document.querySelectorAll('.js-del-product').forEach(btn => {
    btn.addEventListener('click', function () {
        const id = this.getAttribute('data-id');
        const name = this.getAttribute('data-name');
        Swal.fire({
            icon: 'warning',
            title: 'Hapus Produk Parfum?',
            html: 'Anda yakin ingin menghapus <strong>' + name + '</strong> beserta variasi ukurannya?<br><span class="small text-muted">Riwayat transaksi masa lalu tetap tersimpan aman.</span>',
            showCancelButton: true,
            confirmButtonColor: '#B42318',
            confirmButtonText: 'Ya, Hapus Permanen',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed && singleForm) {
                singleForm.action = baseUrl + 'admin/products/delete/' + id;
                singleForm.submit();
            }
        });
    });
});

document.querySelectorAll('.js-dup-product').forEach(btn => {
    btn.addEventListener('click', function () {
        const id = this.getAttribute('data-id');
        const name = this.getAttribute('data-name');
        Swal.fire({
            icon: 'question',
            title: 'Duplikasi Produk?',
            text: 'Buat salinan parfum "' + name + '" beserta variasi ukurannya sebagai Draft baru?',
            showCancelButton: true,
            confirmButtonColor: '#151515',
            confirmButtonText: 'Duplikat Sekarang',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed && singleForm) {
                singleForm.action = baseUrl + 'admin/products/duplicate/' + id;
                singleForm.submit();
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
