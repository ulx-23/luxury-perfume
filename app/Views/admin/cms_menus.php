<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$menuNameMap = [];
foreach ($menus as $m) {
    $menuNameMap[(int) $m['id']] = $m['title'];
}
?>

<div class="row g-4 mb-4">
    <!-- Navigation Menu Form (With Submenu & Quick Destination Selector) -->
    <div class="col-lg-4">
        <div class="adm-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <div>
                    <div class="adm-eyebrow">Section 6.2 &bull; Menu Builder</div>
                    <h2 class="h6 font-serif fw-bold mb-0">Tambah / Edit Menu Navigasi</h2>
                </div>
                <button type="button" class="btn btn-xs btn-outline-secondary btn-sm py-0 px-2" onclick="resetMenuForm()">Reset</button>
            </div>

            <form action="<?= base_url('admin/menus/save') ?>" method="post" class="d-grid gap-2">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="mn_id" value="0">

                <div>
                    <label class="form-label small fw-semibold mb-1">Posisi Menu</label>
                    <select name="location" id="mn_loc" class="form-select form-select-sm">
                        <option value="header">Header Navigasi Utama</option>
                        <option value="footer_shop">Footer - Kolom Koleksi</option>
                        <option value="footer_info">Footer - Kolom Informasi</option>
                    </select>
                </div>

                <div>
                    <label class="form-label small fw-semibold mb-1">Induk Menu (Opsional — Untuk Submenu)</label>
                    <select name="parent_id" id="mn_parent" class="form-select form-select-sm">
                        <option value="0">— Menu Tingkat Utama (Tanpa Induk) —</option>
                        <?php foreach ($menus as $pm): ?>
                            <?php if (empty($pm['parent_id']) && ($pm['location'] ?? '') === 'header'): ?>
                                <option value="<?= (int) $pm['id'] ?>"><?= esc($pm['title']) ?></option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="form-label small fw-semibold mb-1">Pilih Cepat Tujuan (Kategori / Brand / Produk / Artikel / Halaman)</label>
                    <select id="mn_quick_dest" class="form-select form-select-sm">
                        <option value="">— Pilih cepat untuk mengisi URL otomatis —</option>
                        <optgroup label="Halaman Utama">
                            <option value="/|Beranda">Beranda (/)</option>
                            <option value="/catalog|Katalog Parfum">Katalog Semua Parfum (/catalog)</option>
                            <option value="/brands|Brand">Direktori Brand (/brands)</option>
                            <option value="/blog|Jurnal Aroma">Jurnal Aroma (/blog)</option>
                            <option value="/track-order|Lacak Pesanan">Lacak Pesanan (/track-order)</option>
                        </optgroup>
                        <optgroup label="Kategori Parfum">
                            <?php foreach (($categories ?? []) as $c): ?>
                                <option value="/catalog?category=<?= esc($c['slug']) ?>|<?= esc($c['name']) ?>">Kategori: <?= esc($c['name']) ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                        <optgroup label="Maison & Brand">
                            <?php foreach (($brands ?? []) as $b): ?>
                                <option value="/catalog?brand=<?= esc($b['slug']) ?>|<?= esc($b['name']) ?>">Brand: <?= esc($b['name']) ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                        <optgroup label="Produk Parfum">
                            <?php foreach (($products ?? []) as $p): ?>
                                <option value="/product/<?= esc($p['slug']) ?>|<?= esc($p['name']) ?>">Parfum: <?= esc($p['name']) ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                        <optgroup label="Halaman CMS & Jurnal">
                            <?php foreach (($cmsPages ?? []) as $pg): ?>
                                <?php $pUrl = $pg['page_type'] === 'article' ? ('/blog/' . $pg['slug']) : ('/page/' . $pg['slug']); ?>
                                <option value="<?= esc($pUrl) ?>|<?= esc($pg['title']) ?>"><?= strtoupper(esc($pg['page_type'])) ?>: <?= esc($pg['title']) ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                    </select>
                </div>

                <div>
                    <label class="form-label small fw-semibold mb-1">Label Menu *</label>
                    <input type="text" name="title" id="mn_title" required class="form-control form-control-sm">
                </div>

                <div>
                    <label class="form-label small fw-semibold mb-1">Tautan URL *</label>
                    <input type="text" name="url" id="mn_url" required class="form-control form-control-sm" placeholder="/catalog?gender=Pria">
                </div>

                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">Urutan</label>
                        <input type="number" name="sort_order" id="mn_sort" value="1" class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">Target Link</label>
                        <select name="target" id="mn_target" class="form-select form-select-sm">
                            <option value="_self">Tab Sama (_self)</option>
                            <option value="_blank">Tab Baru (_blank)</option>
                        </select>
                    </div>
                </div>

                <div class="form-check form-switch mt-1">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="mn_active" checked>
                    <label class="form-check-label small fw-semibold" for="mn_active">Menu Aktif</label>
                </div>

                <button type="submit" class="btn btn-adm-gold btn-sm py-2 mt-1">Simpan Menu Navigasi</button>
            </form>
        </div>
    </div>

    <!-- Navigation Menus List -->
    <div class="col-lg-8">
        <div class="adm-card p-3 h-100">
            <h2 class="h6 font-serif fw-bold mb-3">Daftar Menu & Submenu Navigasi</h2>
            <div class="table-responsive" style="max-height:430px;overflow-y:auto;">
                <table class="table table-sm table-hover align-middle small mb-0">
                    <thead>
                        <tr><th>Lokasi</th><th>Urutan</th><th>Label / Submenu</th><th>Tautan</th><th>Status</th><th class="text-end">Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($menus as $m): ?>
                            <tr>
                                <td><span class="badge bg-light text-dark border"><?= esc($m['location']) ?></span></td>
                                <td><?= (int) $m['sort_order'] ?></td>
                                <td class="fw-semibold">
                                    <?php if (! empty($m['parent_id']) && isset($menuNameMap[(int) $m['parent_id']])): ?>
                                        <span class="text-muted fw-normal"><?= esc($menuNameMap[(int) $m['parent_id']]) ?> &rarr; </span>
                                    <?php endif; ?>
                                    <?= esc($m['title']) ?>
                                </td>
                                <td><code><?= esc($m['url']) ?></code></td>
                                <td>
                                    <span class="badge <?= (int) $m['is_active'] === 1 ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?> border">
                                        <?= (int) $m['is_active'] === 1 ? 'Aktif' : 'Off' ?>
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-dark py-0 px-2 js-edit-mn" data-item="<?= esc(json_encode($m), 'attr') ?>">Edit</button>
                                    <form action="<?= base_url('admin/menus/delete/' . (int) $m['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus menu ini?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2"><i class="bi bi-trash"></i></button>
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

<!-- Homepage Testimonials & Newsletter Subscribers -->
<div class="row g-4">
    <div class="col-lg-7">
        <div class="adm-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <h2 class="h6 font-serif fw-bold mb-0">Testimoni Pelanggan (Terkoneksi ke Landing Page Builder)</h2>
                <button type="button" class="btn btn-xs btn-outline-secondary btn-sm py-0 px-2" onclick="resetTestiForm()">Baru</button>
            </div>
            <form action="<?= base_url('admin/testimonials/save') ?>" method="post" class="row g-2 mb-3 pb-3 border-bottom">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="ts_id" value="0">
                <div class="col-md-4"><input type="text" name="customer_name" id="ts_name" required class="form-control form-control-sm" placeholder="Nama Pelanggan"></div>
                <div class="col-md-4"><input type="text" name="customer_title" id="ts_title" class="form-control form-control-sm" placeholder="Kota / Profesi"></div>
                <div class="col-md-4"><input type="text" name="product_name" id="ts_prod" class="form-control form-control-sm" placeholder="Parfum yang dibeli"></div>
                <div class="col-md-7"><input type="text" name="quote" id="ts_quote" required class="form-control form-control-sm" placeholder="Kutipan testimoni..."></div>
                <div class="col-md-2">
                    <select name="rating" id="ts_rating" class="form-select form-select-sm">
                        <?php for ($r = 5; $r >= 1; $r--): ?><option value="<?= $r ?>"><?= $r ?> ★</option><?php endfor; ?>
                    </select>
                </div>
                <input type="hidden" name="sort_order" id="ts_sort" value="1">
                <input type="hidden" name="is_active" id="ts_active" value="1">
                <div class="col-md-3 d-grid"><button type="submit" class="btn btn-sm btn-adm-primary">Simpan Testimoni</button></div>
            </form>

            <?php foreach ($testimonials as $t): ?>
                <div class="d-flex justify-content-between align-items-start border-bottom py-2 small gap-2">
                    <div>
                        <strong><?= esc($t['customer_name']) ?></strong> (<?= esc($t['customer_title']) ?>) &bull; <span style="color:#C6A36B;"><?= (int) $t['rating'] ?>★</span><br>
                        <span class="text-muted">“<?= esc($t['quote']) ?>”</span>
                    </div>
                    <div class="d-flex gap-1 flex-shrink-0">
                        <button type="button" class="btn btn-sm btn-outline-dark py-0 px-2" onclick='fillTestiForm(<?= json_encode($t, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Edit</button>
                        <form action="<?= base_url('admin/testimonials/delete/' . (int) $t['id']) ?>" method="post" onsubmit="return confirm('Hapus testimoni ini?');">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="adm-card p-4">
            <h2 class="h6 font-serif fw-bold mb-3 pb-2 border-bottom">Pelanggan Newsletter Terdaftar (<?= count($subscribers) ?>)</h2>
            <ul class="list-group list-group-flush small">
                <?php foreach ($subscribers as $sub): ?>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span><?= esc($sub['email']) ?></span>
                        <span class="text-muted"><?= date('d M Y', strtotime($sub['subscribed_at'])) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.getElementById('mn_quick_dest')?.addEventListener('change', function () {
    if (!this.value) return;
    const [url, label] = this.value.split('|');
    document.getElementById('mn_url').value = url || '';
    const titleIn = document.getElementById('mn_title');
    if (titleIn && !titleIn.value.trim()) {
        titleIn.value = label || '';
    }
});

document.querySelectorAll('.js-edit-mn').forEach(btn => {
    btn.addEventListener('click', () => {
        const m = JSON.parse(btn.dataset.item);
        document.getElementById('mn_id').value = m.id;
        document.getElementById('mn_loc').value = m.location;
        document.getElementById('mn_parent').value = m.parent_id || 0;
        document.getElementById('mn_title').value = m.title;
        document.getElementById('mn_url').value = m.url;
        document.getElementById('mn_sort').value = m.sort_order;
        document.getElementById('mn_target').value = m.target;
        document.getElementById('mn_active').checked = parseInt(m.is_active, 10) === 1;
    });
});

function resetMenuForm() {
    document.getElementById('mn_id').value = 0;
    document.getElementById('mn_loc').value = 'header';
    document.getElementById('mn_parent').value = 0;
    document.getElementById('mn_title').value = '';
    document.getElementById('mn_url').value = '';
    document.getElementById('mn_sort').value = 1;
    document.getElementById('mn_target').value = '_self';
    document.getElementById('mn_active').checked = true;
}

function fillTestiForm(t) {
    document.getElementById('ts_id').value = t.id || 0;
    document.getElementById('ts_name').value = t.customer_name || '';
    document.getElementById('ts_title').value = t.customer_title || '';
    document.getElementById('ts_prod').value = t.product_name || '';
    document.getElementById('ts_quote').value = t.quote || '';
    document.getElementById('ts_rating').value = t.rating || 5;
    document.getElementById('ts_sort').value = t.sort_order || 1;
}
function resetTestiForm() {
    fillTestiForm({ id: 0, rating: 5, sort_order: 1 });
}
</script>
<?= $this->endSection() ?>
