<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="adm-eyebrow">Website Management &bull; Asset Vault</div>
        <h2 class="h4 font-serif fw-bold mb-0">Media Library & WebP Optimizer</h2>
        <p class="text-muted small mb-0">Kelola seluruh gambar landing page, banner, produk, dan logo dengan optimasi WebP otomatis serta proteksi aset aktif.</p>
    </div>
    <a href="<?= base_url('admin/website/builder') ?>" class="btn btn-adm-primary">
        <i class="bi bi-layout-wtf me-1"></i> Buka Landing Page Builder
    </a>
</div>

<!-- Upload Card -->
<div class="adm-card p-4 mb-4">
    <form action="<?= base_url('admin/website/media/upload') ?>" method="post" enctype="multipart/form-data" class="row g-3 align-items-end">
        <?= csrf_field() ?>
        <div class="col-md-5">
            <label class="form-label small fw-semibold">Pilih File Gambar (Bisa Multi-Upload, Maks. 5 MB/file)</label>
            <input type="file" name="files[]" multiple required accept=".jpg,.jpeg,.png,.webp,.gif,.svg" class="form-control form-control-sm">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Folder Tujuan</label>
            <select name="folder" class="form-select form-select-sm">
                <option value="media">media (CMS)</option>
                <option value="banners">banners</option>
                <option value="products">products</option>
                <option value="categories">categories</option>
                <option value="brands">brands</option>
                <option value="logos">logos</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Alt Text Default (Opsional)</label>
            <input type="text" name="alt_text" class="form-control form-control-sm" placeholder="Deskripsi gambar untuk SEO">
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-adm-gold btn-sm py-2">
                <i class="bi bi-cloud-arrow-up me-1"></i> Unggah Sekarang
            </button>
        </div>
        <div class="col-12">
            <div class="form-check form-check-inline small">
                <input class="form-check-input" type="checkbox" name="convert_webp" value="1" id="chkWebp" checked>
                <label class="form-check-label text-muted" for="chkWebp">Konversi otomatis JPG/PNG ke format <strong>.webp</strong> terkompresi</label>
            </div>
        </div>
    </form>
</div>

<!-- Filter & Search Bar -->
<div class="adm-card p-3 mb-4">
    <form method="get" action="<?= base_url('admin/website/media') ?>" class="row g-2 align-items-center">
        <div class="col-md-5">
            <input type="text" name="q" value="<?= esc($q) ?>" class="form-control form-control-sm" placeholder="Cari nama file, alt text, atau path...">
        </div>
        <div class="col-6 col-md-3">
            <select name="folder" class="form-select form-select-sm">
                <option value="">Semua Folder</option>
                <?php foreach (['media', 'banners', 'products', 'categories', 'brands', 'logos'] as $fld): ?>
                    <option value="<?= $fld ?>" <?= $folder === $fld ? 'selected' : '' ?>><?= ucfirst($fld) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <select name="type" class="form-select form-select-sm">
                <option value="">Semua Format</option>
                <?php foreach (['webp', 'jpg', 'png', 'svg'] as $tp): ?>
                    <option value="<?= $tp ?>" <?= $type === $tp ? 'selected' : '' ?>><?= strtoupper($tp) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-adm-primary btn-sm flex-grow-1">Filter</button>
            <a href="<?= base_url('admin/website/media') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </form>
</div>

<!-- Media Grid -->
<div class="row g-3">
    <?php if (empty($items)): ?>
        <div class="col-12">
            <div class="adm-card p-5 text-center text-muted">Belum ada aset gambar yang ditemukan.</div>
        </div>
    <?php endif; ?>

    <?php foreach ($items as $it): ?>
        <?php
        $sizeKb = $it['file_size'] >= 1048576
            ? number_format($it['file_size'] / 1048576, 2) . ' MB'
            : number_format(max(1, $it['file_size']) / 1024, 1) . ' KB';
        $dimStr = ($it['width'] && $it['height']) ? ($it['width'] . ' × ' . $it['height'] . ' px') : strtoupper((string) $it['file_ext']);
        ?>
        <div class="col-6 col-md-4 col-lg-3 col-xl-2">
            <div class="adm-card h-100 d-flex flex-column overflow-hidden">
                <div class="bg-light d-flex align-items-center justify-content-center p-2 position-relative" style="height:145px;">
                    <img src="<?= media_url($it['file_path']) ?>" alt="<?= esc($it['alt_text'] ?? $it['file_name']) ?>" style="max-height:130px;max-width:100%;object-fit:contain;" loading="lazy">
                    <span class="badge bg-dark bg-opacity-75 position-absolute top-0 end-0 m-2" style="font-size:0.62rem;"><?= strtoupper(esc($it['file_ext'])) ?></span>
                </div>
                <div class="p-2 flex-grow-1 d-flex flex-column justify-content-between border-top">
                    <div>
                        <div class="fw-semibold text-truncate" style="font-size:0.76rem;" title="<?= esc($it['file_path']) ?>"><?= esc($it['file_name']) ?></div>
                        <div class="text-muted text-truncate" style="font-size:0.68rem;"><?= esc($dimStr) ?> &bull; <?= esc($sizeKb) ?></div>
                        <div class="text-muted text-truncate mt-1" style="font-size:0.68rem;" title="<?= esc($it['alt_text'] ?? '') ?>">Alt: <?= esc($it['alt_text'] ?: '—') ?></div>
                    </div>
                    <div class="d-flex gap-1 mt-2 pt-2 border-top">
                        <button type="button" class="btn btn-xs btn-outline-secondary btn-sm py-0 px-2 flex-grow-1"
                                data-bs-toggle="modal"
                                data-bs-target="#editMediaModal<?= (int) $it['id'] ?>">
                            <i class="bi bi-pencil"></i> Edit
                        </button>
                        <button type="button" class="btn btn-xs btn-outline-secondary btn-sm py-0 px-2"
                                onclick="navigator.clipboard.writeText('<?= esc($it['file_path'], 'js') ?>');Swal.fire({toast:true,position:'top-end',icon:'success',title:'Path disalin!',showConfirmButton:false,timer:1400});"
                                title="Salin Path">
                            <i class="bi bi-clipboard"></i>
                        </button>
                        <form action="<?= base_url('admin/website/media/delete/' . (int) $it['id']) ?>" method="post" onsubmit="return confirm('Hapus gambar ini dari Media Library?');">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-xs btn-outline-danger btn-sm py-0 px-2" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Media Modal -->
        <div class="modal fade" id="editMediaModal<?= (int) $it['id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form action="<?= base_url('admin/website/media/update/' . (int) $it['id']) ?>" method="post" class="modal-content">
                    <?= csrf_field() ?>
                    <div class="modal-header">
                        <h5 class="modal-title font-serif fw-bold">Detail & Metadata Gambar</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="text-center bg-light rounded p-3 mb-3">
                            <img src="<?= media_url($it['file_path']) ?>" alt="" style="max-height:160px;max-width:100%;object-fit:contain;">
                        </div>
                        <div class="small text-muted mb-3">
                            <div><strong>Path Relatif:</strong> <code><?= esc($it['file_path']) ?></code></div>
                            <div><strong>Dimensi / Ukuran:</strong> <?= esc($dimStr) ?> (<?= esc($sizeKb) ?>)</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama File</label>
                            <input type="text" name="file_name" value="<?= esc($it['file_name']) ?>" class="form-control form-control-sm">
                            <div class="form-text" style="font-size:0.7rem;">Jika file sedang direferensikan section aktif, sistem otomatis menjaga path URL agar tidak rusak.</div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Alt Text (SEO & Aksesibilitas)</label>
                            <input type="text" name="alt_text" value="<?= esc($it['alt_text'] ?? '') ?>" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-adm-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?= $this->endSection() ?>
