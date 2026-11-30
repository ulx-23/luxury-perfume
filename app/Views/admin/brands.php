<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="bg-white border rounded-3 p-4">
            <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">Tambah / Edit Merek Parfum</h2>
            <form action="<?= base_url('admin/brands/save') ?>" method="post" enctype="multipart/form-data" class="d-grid gap-2">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="br_id" value="0">
                <div>
                    <label class="form-label small fw-semibold mb-1">Nama Merek *</label>
                    <input type="text" name="name" id="br_name" required class="form-control form-control-sm">
                </div>
                <div class="row g-2">
                    <div class="col-7">
                        <label class="form-label small fw-semibold mb-1">Negara Asal</label>
                        <input type="text" name="country_origin" id="br_country" class="form-control form-control-sm" placeholder="Prancis / Indonesia">
                    </div>
                    <div class="col-5">
                        <label class="form-label small fw-semibold mb-1">Urutan</label>
                        <input type="number" name="sort_order" id="br_sort" value="1" class="form-control form-control-sm">
                    </div>
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Deskripsi Merek</label>
                    <textarea name="description" id="br_desc" rows="2" class="form-control form-control-sm"></textarea>
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Upload Logo Merek</label>
                    <input type="file" name="logo" accept="image/*" class="form-control form-control-sm">
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="br_feat" checked>
                    <label class="form-check-label small" for="br_feat">Tampilkan di Brand Pilihan Homepage</label>
                </div>
                <div class="form-check form-switch mb-1">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="br_active" checked>
                    <label class="form-check-label small" for="br_active">Merek Aktif</label>
                </div>
                <button type="submit" class="btn btn-dark btn-sm py-2">Simpan Merek</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="bg-white border rounded-3 p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr><th>Logo</th><th>Merek & Asal</th><th>Featured</th><th>Status</th><th class="text-end">Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($brands as $b): ?>
                            <tr>
                                <td><img src="<?= media_url($b['logo']) ?>" alt="" class="rounded border" style="width:64px;height:34px;object-fit:cover;"></td>
                                <td><strong><?= esc($b['name']) ?></strong><br><span class="text-muted"><?= esc($b['country_origin'] ?? '') ?></span></td>
                                <td><?= (int) $b['is_featured'] === 1 ? '<span class="badge bg-warning text-dark">Pilihan</span>' : '-' ?></td>
                                <td><?= (int) $b['is_active'] === 1 ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' ?></td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-dark py-0 px-2 js-edit-br" data-item="<?= esc(json_encode($b), 'attr') ?>">Edit</button>
                                    <form action="<?= base_url('admin/brands/delete/' . (int) $b['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus merek ini?');">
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
document.querySelectorAll('.js-edit-br').forEach(btn => {
    btn.addEventListener('click', () => {
        const b = JSON.parse(btn.dataset.item);
        document.getElementById('br_id').value = b.id;
        document.getElementById('br_name').value = b.name;
        document.getElementById('br_country').value = b.country_origin || '';
        document.getElementById('br_sort').value = b.sort_order;
        document.getElementById('br_desc').value = b.description || '';
        document.getElementById('br_feat').checked = parseInt(b.is_featured, 10) === 1;
        document.getElementById('br_active').checked = parseInt(b.is_active, 10) === 1;
    });
});
</script>
<?= $this->endSection() ?>
