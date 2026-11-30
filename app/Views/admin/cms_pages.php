<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="bg-white border rounded-3 p-4">
            <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">Tambah / Edit Halaman CMS & Artikel Jurnal</h2>
            <form action="<?= base_url('admin/pages/save') ?>" method="post" enctype="multipart/form-data" class="d-grid gap-2">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="pg_id" value="0">
                <div class="row g-2">
                    <div class="col-5">
                        <label class="form-label small fw-semibold mb-1">Tipe Konten</label>
                        <select name="page_type" id="pg_type" class="form-select form-select-sm">
                            <option value="page">Halaman Statis</option>
                            <option value="article">Artikel Blog / Jurnal</option>
                            <option value="promo">Halaman Promosi</option>
                        </select>
                    </div>
                    <div class="col-7">
                        <label class="form-label small fw-semibold mb-1">Slug URL (Opsional)</label>
                        <input type="text" name="slug" id="pg_slug" class="form-control form-control-sm" placeholder="tentang-kami">
                    </div>
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Judul Halaman / Artikel *</label>
                    <input type="text" name="title" id="pg_title" required class="form-control form-control-sm">
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Ringkasan (Excerpt)</label>
                    <input type="text" name="excerpt" id="pg_excerpt" class="form-control form-control-sm">
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Isi Konten (Mendukung HTML)</label>
                    <textarea name="content" id="pg_content" rows="6" required class="form-control form-control-sm"></textarea>
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Gambar Utama (Opsional)</label>
                    <input type="file" name="featured_image" accept="image/*" class="form-control form-control-sm">
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_published" value="1" id="pg_pub" checked>
                    <label class="form-check-label small" for="pg_pub">Publikasikan di Website</label>
                </div>
                <button type="submit" class="btn btn-dark btn-sm py-2">Simpan Konten</button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="bg-white border rounded-3 p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr><th>Tipe</th><th>Judul & Tautan Publik</th><th>Status</th><th class="text-end">Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pages as $pg): ?>
                            <?php $pubUrl = $pg['page_type'] === 'article' ? ('blog/' . $pg['slug']) : ('page/' . $pg['slug']); ?>
                            <tr>
                                <td><span class="badge bg-dark"><?= strtoupper(esc($pg['page_type'])) ?></span></td>
                                <td>
                                    <strong><?= esc($pg['title']) ?></strong><br>
                                    <a href="<?= base_url($pubUrl) ?>" target="_blank" class="text-muted"><code>/<?= esc($pubUrl) ?></code></a>
                                </td>
                                <td><?= (int) $pg['is_published'] === 1 ? '<span class="badge bg-success">Tayang</span>' : '<span class="badge bg-secondary">Draft</span>' ?></td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-dark py-0 px-2 js-edit-pg" data-item="<?= esc(json_encode($pg), 'attr') ?>">Edit</button>
                                    <form action="<?= base_url('admin/pages/delete/' . (int) $pg['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus halaman ini?');">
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
document.querySelectorAll('.js-edit-pg').forEach(btn => {
    btn.addEventListener('click', () => {
        const p = JSON.parse(btn.dataset.item);
        document.getElementById('pg_id').value = p.id;
        document.getElementById('pg_type').value = p.page_type;
        document.getElementById('pg_slug').value = p.slug;
        document.getElementById('pg_title').value = p.title;
        document.getElementById('pg_excerpt').value = p.excerpt || '';
        document.getElementById('pg_content').value = p.content || '';
        document.getElementById('pg_pub').checked = parseInt(p.is_published, 10) === 1;
    });
});
</script>
<?= $this->endSection() ?>
