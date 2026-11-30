<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<script>window.LP_CSRF_HASH = '<?= csrf_hash() ?>';</script>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="adm-eyebrow">Website Management &bull; Search Engine Visibility</div>
        <h2 class="h4 font-serif fw-bold mb-0">SEO, Open Graph & Structured Data</h2>
        <p class="text-muted small mb-0">Kelola meta title, meta description, kata kunci, gambar Open Graph sosial media, robots directive, dan schema JSON-LD.</p>
    </div>
    <a href="<?= base_url('sitemap.xml') ?>" target="_blank" class="btn btn-sm btn-outline-dark">
        <i class="bi bi-diagram-3 me-1"></i> Lihat Sitemap XML
    </a>
</div>

<form action="<?= base_url('admin/website/seo') ?>" method="post">
    <?= csrf_field() ?>
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="adm-card p-4">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Default Homepage Meta Title</label>
                    <input type="text" name="seo_default_title" id="seoTitleIn" value="<?= esc($settings['seo_default_title'] ?? 'L\'ESSENCE — Haute Parfumerie | Butik Parfum Mewah Resmi') ?>" class="form-control form-control-sm">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Default Meta Description</label>
                    <textarea name="seo_default_description" id="seoDescIn" rows="3" class="form-control form-control-sm"><?= esc($settings['seo_default_description'] ?? '') ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Meta Keywords (pisahkan dengan koma)</label>
                    <input type="text" name="seo_keywords" value="<?= esc($settings['seo_keywords'] ?? '') ?>" class="form-control form-control-sm">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Default Open Graph Image (Share WhatsApp / Sosial Media)</label>
                    <?php $ogImg = $settings['seo_og_image'] ?? 'uploads/banners/hero-1.webp'; ?>
                    <div class="input-group input-group-sm">
                        <input type="text" name="seo_og_image" id="seoOgIn" value="<?= esc($ogImg) ?>" class="form-control">
                        <button type="button" class="btn btn-outline-dark" data-media-target="#seoOgIn" data-media-preview="#seoOgPrev"><i class="bi bi-images me-1"></i>Pilih Media</button>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Robots Meta Directive</label>
                        <select name="seo_robots" class="form-select form-select-sm">
                            <?php foreach (['index, follow', 'noindex, follow', 'noindex, nofollow'] as $rb): ?>
                                <option value="<?= $rb ?>" <?= ($settings['seo_robots'] ?? 'index, follow') === $rb ? 'selected' : '' ?>><?= $rb ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-6 d-flex align-items-end">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="seo_enable_schema" value="1" id="chkSchema" <?= ($settings['seo_enable_schema'] ?? '1') === '1' ? 'checked' : '' ?>>
                            <label class="form-check-label small fw-semibold" for="chkSchema">Aktifkan Schema JSON-LD</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Live SERP & Open Graph Preview -->
        <div class="col-lg-5">
            <div class="adm-card p-4 mb-3">
                <div class="adm-eyebrow mb-2">Pratinjau Hasil Pencarian Google</div>
                <div class="p-3 border rounded bg-white">
                    <div class="small text-success text-truncate"><?= esc(base_url()) ?></div>
                    <div class="fw-semibold" id="serpTitlePrev" style="color:#1a0dab;font-size:1.02rem;"><?= esc($settings['seo_default_title'] ?? 'L\'ESSENCE — Haute Parfumerie') ?></div>
                    <div class="small text-muted mt-1" id="serpDescPrev"><?= esc($settings['seo_default_description'] ?? '') ?></div>
                </div>
            </div>
            <div class="adm-card p-4">
                <div class="adm-eyebrow mb-2">Pratinjau Kartu Open Graph</div>
                <div class="border rounded overflow-hidden bg-light">
                    <img id="seoOgPrev" src="<?= media_url($ogImg, 'uploads/banners/hero-1.webp') ?>" alt="OG Preview" class="w-100" style="height:155px;object-fit:cover;">
                    <div class="p-2 bg-white border-top">
                        <div class="fw-semibold small text-truncate" id="ogTitlePrev"><?= esc($settings['seo_default_title'] ?? 'L\'ESSENCE') ?></div>
                        <div class="text-muted text-truncate" style="font-size:0.72rem;"><?= esc(parse_url(base_url(), PHP_URL_HOST) ?: 'localhost') ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="adm-card p-3 mt-4 text-end">
        <button type="submit" class="btn btn-adm-gold px-4">
            <i class="bi bi-check2-circle me-1"></i> Simpan Pengaturan SEO
        </button>
    </div>
</form>

<?= view('admin/website/_media_picker_modal') ?>

<script>
document.getElementById('seoTitleIn')?.addEventListener('input', function () {
    document.getElementById('serpTitlePrev').textContent = this.value;
    document.getElementById('ogTitlePrev').textContent = this.value;
});
document.getElementById('seoDescIn')?.addEventListener('input', function () {
    document.getElementById('serpDescPrev').textContent = this.value;
});
</script>
<?= $this->endSection() ?>
