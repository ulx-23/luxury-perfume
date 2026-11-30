<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="bg-white border rounded-3 p-4">
            <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">Tambah / Edit Banner</h2>
            <form action="<?= base_url('admin/banners/save') ?>" method="post" enctype="multipart/form-data" class="d-grid gap-2">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="bn_id" value="0">
                <div>
                    <label class="form-label small fw-semibold mb-1">Posisi Banner</label>
                    <select name="position" id="bn_pos" class="form-select form-select-sm">
                        <option value="hero">Banner Utama (Hero Slider)</option>
                        <option value="promo">Banner Promosi Tengah</option>
                    </select>
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Judul Utama *</label>
                    <input type="text" name="title" id="bn_title" required class="form-control form-control-sm">
                </div>
                <div class="row g-2">
                    <div class="col-7">
                        <label class="form-label small fw-semibold mb-1">Subjudul</label>
                        <input type="text" name="subtitle" id="bn_sub" class="form-control form-control-sm">
                    </div>
                    <div class="col-5">
                        <label class="form-label small fw-semibold mb-1">Label Badge</label>
                        <input type="text" name="badge_text" id="bn_badge" class="form-control form-control-sm">
                    </div>
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Deskripsi</label>
                    <textarea name="description" id="bn_desc" rows="2" class="form-control form-control-sm"></textarea>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">Teks Tombol</label>
                        <input type="text" name="button_text" id="bn_btn" value="Belanja Sekarang" class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">URL Tombol</label>
                        <input type="text" name="button_url" id="bn_url" value="/catalog" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-8">
                        <label class="form-label small fw-semibold mb-1">Upload Gambar Banner</label>
                        <input type="file" name="image_path" accept="image/*" class="form-control form-control-sm">
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-semibold mb-1">Urutan</label>
                        <input type="number" name="sort_order" id="bn_sort" value="1" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="bn_active" checked>
                    <label class="form-check-label small" for="bn_active">Banner Aktif</label>
                </div>
                <button type="submit" class="btn btn-dark btn-sm py-2">Simpan Banner</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="bg-white border rounded-3 p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr><th>Preview</th><th>Posisi</th><th>Judul & Tautan</th><th>Status</th><th class="text-end">Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($banners as $b): ?>
                            <tr>
                                <td><img src="<?= media_url($b['image_path']) ?>" alt="" class="rounded border" style="width:92px;height:44px;object-fit:cover;"></td>
                                <td><span class="badge bg-dark"><?= strtoupper(esc($b['position'])) ?></span></td>
                                <td><strong><?= esc($b['title']) ?></strong><br><span class="text-muted"><?= esc($b['button_url']) ?></span></td>
                                <td><?= (int) $b['is_active'] === 1 ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' ?></td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-dark py-0 px-2 js-edit-bn" data-item="<?= esc(json_encode($b), 'attr') ?>">Edit</button>
                                    <form action="<?= base_url('admin/banners/delete/' . (int) $b['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus banner ini?');">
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
document.querySelectorAll('.js-edit-bn').forEach(btn => {
    btn.addEventListener('click', () => {
        const b = JSON.parse(btn.dataset.item);
        document.getElementById('bn_id').value = b.id;
        document.getElementById('bn_pos').value = b.position;
        document.getElementById('bn_title').value = b.title;
        document.getElementById('bn_sub').value = b.subtitle || '';
        document.getElementById('bn_badge').value = b.badge_text || '';
        document.getElementById('bn_desc').value = b.description || '';
        document.getElementById('bn_btn').value = b.button_text || '';
        document.getElementById('bn_url').value = b.button_url || '';
        document.getElementById('bn_sort').value = b.sort_order;
        document.getElementById('bn_active').checked = parseInt(b.is_active, 10) === 1;
    });
});
</script>
<?= $this->endSection() ?>
