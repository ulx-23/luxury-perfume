<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="bg-white border rounded-3 p-4">
            <h2 class="h6 fw-bold mb-3 pb-2 border-bottom" id="catFormTitle">Tambah / Edit Kategori</h2>
            <form action="<?= base_url('admin/categories/save') ?>" method="post" enctype="multipart/form-data" class="d-grid gap-2">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="cat_id" value="0">
                <div>
                    <label class="form-label small fw-semibold mb-1">Nama Kategori *</label>
                    <input type="text" name="name" id="cat_name" required class="form-control form-control-sm">
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Slug (Opsional)</label>
                    <input type="text" name="slug" id="cat_slug" class="form-control form-control-sm">
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">Diskon Kategori (%)</label>
                        <input type="number" step="0.5" min="0" max="90" name="discount_percent" id="cat_disc" value="0" class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">Urutan Tampil</label>
                        <input type="number" name="sort_order" id="cat_sort" value="1" class="form-control form-control-sm">
                    </div>
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Deskripsi</label>
                    <textarea name="description" id="cat_desc" rows="2" class="form-control form-control-sm"></textarea>
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Gambar Kategori</label>
                    <input type="file" name="image" accept="image/*" class="form-control form-control-sm">
                </div>
                <div class="form-check form-switch my-1">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="cat_active" checked>
                    <label class="form-check-label small" for="cat_active">Kategori Aktif</label>
                </div>
                <button type="submit" class="btn btn-dark btn-sm py-2">Simpan Kategori</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="bg-white border rounded-3 p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr><th>Urutan</th><th>Gambar</th><th>Nama Kategori</th><th>Diskon</th><th>Status</th><th class="text-end">Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $c): ?>
                            <tr>
                                <td><?= (int) $c['sort_order'] ?></td>
                                <td><img src="<?= media_url($c['image']) ?>" alt="" class="rounded border" style="width:46px;height:36px;object-fit:cover;"></td>
                                <td><strong><?= esc($c['name']) ?></strong><br><code><?= esc($c['slug']) ?></code></td>
                                <td><?= (float) $c['discount_percent'] > 0 ? ((float) $c['discount_percent'] . '%') : '-' ?></td>
                                <td><?= (int) $c['is_active'] === 1 ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' ?></td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-dark py-0 px-2 js-edit-cat" data-item="<?= esc(json_encode($c), 'attr') ?>">Edit</button>
                                    <form action="<?= base_url('admin/categories/delete/' . (int) $c['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus kategori ini?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.querySelectorAll('.js-edit-cat').forEach(btn => {
    btn.addEventListener('click', () => {
        const c = JSON.parse(btn.dataset.item);
        document.getElementById('cat_id').value = c.id;
        document.getElementById('cat_name').value = c.name;
        document.getElementById('cat_slug').value = c.slug;
        document.getElementById('cat_disc').value = c.discount_percent;
        document.getElementById('cat_sort').value = c.sort_order;
        document.getElementById('cat_desc').value = c.description || '';
        document.getElementById('cat_active').checked = parseInt(c.is_active, 10) === 1;
    });
});
</script>
<?= $this->endSection() ?>
