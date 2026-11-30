<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php $s = $settings ?? []; ?>

<form action="<?= base_url('admin/settings/general') ?>" method="post" enctype="multipart/form-data" id="settingsForm">
    <?= csrf_field() ?>
    <div class="row g-4">
        <!-- Left Column: Brand Identity, Announcement Bar, Brand Intro, SEO -->
        <div class="col-lg-6">
            <div class="adm-card p-4 mb-4">
                <h2 class="h5 font-serif fw-bold mb-3 pb-2 border-bottom">1. Brand Identity & Boutique Contact</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Brand</label>
                        <input type="text" name="store_name" id="pv_store_name" value="<?= esc($s['store_name'] ?? 'L\'ESSENCE') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tagline</label>
                        <input type="text" name="store_tagline" value="<?= esc($s['store_tagline'] ?? 'HAUTE PARFUMERIE') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Deskripsi Brand</label>
                        <textarea name="store_description" rows="2" class="form-control form-control-sm"><?= esc($s['store_description'] ?? '') ?></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Alamat Butik</label>
                        <textarea name="store_address" rows="2" class="form-control form-control-sm"><?= esc($s['store_address'] ?? '') ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Email Concierge</label>
                        <input type="email" name="store_email" value="<?= esc($s['store_email'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Telepon</label>
                        <input type="text" name="store_phone" value="<?= esc($s['store_phone'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">WhatsApp (628...)</label>
                        <input type="text" name="store_whatsapp" value="<?= esc($s['store_whatsapp'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="whatsapp_enabled" value="1" id="waEn" <?= ($s['whatsapp_enabled'] ?? '1') === '1' ? 'checked' : '' ?>>
                            <label class="form-check-label small fw-semibold" for="waEn">Tombol WhatsApp Aktif</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Instagram URL</label>
                        <input type="text" name="social_instagram" value="<?= esc($s['social_instagram'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">TikTok URL</label>
                        <input type="text" name="social_tiktok" value="<?= esc($s['social_tiktok'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                </div>
            </div>

            <!-- Dynamic Announcement Bar (Section 3.1) -->
            <div class="adm-card p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h2 class="h5 font-serif fw-bold mb-0">2. Dynamic Announcement Bar</h2>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="announcement_enabled" value="1" id="annEn" <?= ($s['announcement_enabled'] ?? '1') === '1' ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-semibold" for="annEn">Aktif</label>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Pesan Promo / Voucher / Campaign</label>
                        <input type="text" name="announcement_bar" id="pv_announcement_bar" value="<?= esc($s['announcement_bar'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Warna Latar</label>
                        <input type="color" name="announcement_bg_color" value="<?= esc($s['announcement_bg_color'] ?? '#151515') ?>" class="form-control form-control-color w-100">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Warna Teks</label>
                        <input type="color" name="announcement_text_color" value="<?= esc($s['announcement_text_color'] ?? '#F8F6F2') ?>" class="form-control form-control-color w-100">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Link Tujuan</label>
                        <input type="text" name="announcement_url" value="<?= esc($s['announcement_url'] ?? '/page/halaman-promosi') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Mulai Tayang (Opsional)</label>
                        <input type="datetime-local" name="announcement_start_date" value="<?= esc($s['announcement_start_date'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Akhir Tayang (Opsional)</label>
                        <input type="datetime-local" name="announcement_end_date" value="<?= esc($s['announcement_end_date'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                </div>
            </div>

            <!-- Brand Introduction Section (Section 4.2) -->
            <div class="adm-card p-4 mb-4">
                <h2 class="h5 font-serif fw-bold mb-3 pb-2 border-bottom">3. Brand Introduction Section (Homepage)</h2>
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Eyebrow</label>
                        <input type="text" name="brand_intro_eyebrow" value="<?= esc($s['brand_intro_eyebrow'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold">Heading</label>
                        <input type="text" name="brand_intro_title" value="<?= esc($s['brand_intro_title'] ?? 'Discover Your Signature Scent') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Narasi Brand</label>
                        <textarea name="brand_intro_body" rows="3" class="form-control form-control-sm"><?= esc($s['brand_intro_body'] ?? '') ?></textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Teks Tombol</label>
                        <input type="text" name="brand_intro_cta_text" value="<?= esc($s['brand_intro_cta_text'] ?? 'Eksplorasi Koleksi') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">URL Tombol</label>
                        <input type="text" name="brand_intro_cta_url" value="<?= esc($s['brand_intro_cta_url'] ?? '/catalog') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Foto Visual</label>
                        <input type="file" name="brand_intro_image" accept="image/*" class="form-control form-control-sm">
                    </div>
                </div>
            </div>

            <!-- SEO Metadata -->
            <div class="adm-card p-4">
                <h2 class="h5 font-serif fw-bold mb-3 pb-2 border-bottom">4. Global SEO Metadata</h2>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Default Meta Title</label>
                        <input type="text" name="seo_default_title" value="<?= esc($s['seo_default_title'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Default Meta Description</label>
                        <textarea name="seo_default_description" rows="2" class="form-control form-control-sm"><?= esc($s['seo_default_description'] ?? '') ?></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">SEO Keywords</label>
                        <input type="text" name="seo_keywords" value="<?= esc($s['seo_keywords'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Theme Palette, Typography, Live Preview, Shipping & Homepage Order -->
        <div class="col-lg-6">
            <div class="adm-card p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h2 class="h5 font-serif fw-bold mb-0">5. Theme Palette, Typography & Logos</h2>
                    <button type="button" id="btnLiveThemePreview" class="btn btn-sm btn-outline-dark">
                        <i class="bi bi-eye me-1"></i> Live Preview
                    </button>
                </div>
                <div class="row g-3">
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Charcoal Primary</label>
                        <input type="color" name="primary_color" id="pv_primary_color" value="<?= esc($s['primary_color'] ?? '#151515') ?>" class="form-control form-control-color w-100">
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Ivory Canvas</label>
                        <input type="color" name="secondary_color" id="pv_secondary_color" value="<?= esc($s['secondary_color'] ?? '#F8F6F2') ?>" class="form-control form-control-color w-100">
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Champagne Gold</label>
                        <input type="color" name="accent_color" id="pv_accent_color" value="<?= esc($s['accent_color'] ?? '#C6A36B') ?>" class="form-control form-control-color w-100">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Heading Font (Serif)</label>
                        <select name="font_heading" id="pv_font_heading" class="form-select form-select-sm">
                            <?php foreach (['Cormorant Garamond', 'Playfair Display', 'Georgia'] as $fh): ?>
                                <option value="<?= $fh ?>" <?= ($s['font_heading'] ?? '') === $fh ? 'selected' : '' ?>><?= $fh ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Body Font (Sans-Serif)</label>
                        <select name="font_body" id="pv_font_body" class="form-select form-select-sm">
                            <?php foreach (['Inter', 'Manrope', 'Plus Jakarta Sans'] as $fb): ?>
                                <option value="<?= $fb ?>" <?= ($s['font_body'] ?? '') === $fb ? 'selected' : '' ?>><?= $fb ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Logo Header</label>
                        <input type="file" name="logo_header" accept="image/*" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Logo Footer</label>
                        <input type="file" name="logo_footer" accept="image/*" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Favicon</label>
                        <input type="file" name="favicon" accept="image/*" class="form-control form-control-sm">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Footer Manifesto</label>
                        <textarea name="footer_about" rows="2" class="form-control form-control-sm"><?= esc($s['footer_about'] ?? '') ?></textarea>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Copyright Footer</label>
                        <input type="text" name="footer_copyright" value="<?= esc($s['footer_copyright'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Produk / Baris</label>
                        <select name="products_per_row" class="form-select form-select-sm">
                            <option value="4" <?= ($s['products_per_row'] ?? '4') === '4' ? 'selected' : '' ?>>4 Produk</option>
                            <option value="3" <?= ($s['products_per_row'] ?? '4') === '3' ? 'selected' : '' ?>>3 Produk</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Shipping Configuration -->
            <div class="adm-card p-4 mb-4">
                <h2 class="h5 font-serif fw-bold mb-3 pb-2 border-bottom">6. Tarif Pengiriman Regional & Express VIP</h2>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Jabodetabek/Jabar</label>
                        <input type="number" name="shipping_jabodetabek" value="<?= esc($s['shipping_jabodetabek'] ?? 18000) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Jawa & Bali</label>
                        <input type="number" name="shipping_jawa_bali" value="<?= esc($s['shipping_jawa_bali'] ?? 28000) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Luar Jawa</label>
                        <input type="number" name="shipping_luar_jawa" value="<?= esc($s['shipping_luar_jawa'] ?? 48000) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Min. Belanja Gratis Ongkir (Rp)</label>
                        <input type="number" name="free_shipping_min" value="<?= esc($s['free_shipping_min'] ?? 1500000) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Pengali Tarif Express VIP (x)</label>
                        <input type="number" step="0.1" name="shipping_express_multiplier" value="<?= esc($s['shipping_express_multiplier'] ?? 1.6) ?>" class="form-control form-control-sm">
                    </div>
                </div>
            </div>

            <!-- Homepage Sections Arrangement -->
            <div class="adm-card p-4">
                <h2 class="h5 font-serif fw-bold mb-3 pb-2 border-bottom">7. Susunan & Visibilitas Section Homepage</h2>
                <div class="table-responsive">
                    <table class="table table-sm align-middle small mb-3">
                        <thead>
                            <tr><th>Tampil</th><th>Urutan</th><th>Judul Section</th><th>Limit</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($homepageSections as $idx => $sec): ?>
                                <tr>
                                    <td>
                                        <input type="hidden" name="sec_key[]" value="<?= esc($sec['key']) ?>">
                                        <input type="checkbox" class="form-check-input" name="sec_enabled[]" value="<?= esc($sec['key']) ?>" <?= ! empty($sec['enabled']) ? 'checked' : '' ?>>
                                    </td>
                                    <td><input type="number" name="sec_order[]" value="<?= $idx + 1 ?>" class="form-control form-control-sm" style="width:60px;"></td>
                                    <td><input type="text" name="sec_label[]" value="<?= esc($sec['label']) ?>" class="form-control form-control-sm"></td>
                                    <td><input type="number" name="sec_limit[]" value="<?= (int) ($sec['limit'] ?? 4) ?>" min="1" max="16" class="form-control form-control-sm" style="width:65px;"></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <button type="submit" class="btn btn-adm-primary w-100 py-2">
                    <i class="bi bi-check2-circle me-1"></i> Publikasikan Pengaturan Dinamis
                </button>
            </div>
        </div>
    </div>
</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('btnLiveThemePreview')?.addEventListener('click', () => {
    const params = new URLSearchParams({
        preview_theme: '1',
        primary_color: document.getElementById('pv_primary_color').value,
        secondary_color: document.getElementById('pv_secondary_color').value,
        accent_color: document.getElementById('pv_accent_color').value,
        font_heading: document.getElementById('pv_font_heading').value,
        font_body: document.getElementById('pv_font_body').value,
        store_name: document.getElementById('pv_store_name').value,
        announcement_bar: document.getElementById('pv_announcement_bar').value
    });
    window.open('<?= base_url() ?>?' + params.toString(), '_blank');
});
</script>
<?= $this->endSection() ?>
