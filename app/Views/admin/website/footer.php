<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<script>window.LP_CSRF_HASH = '<?= csrf_hash() ?>';</script>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="adm-eyebrow">Website Management &bull; Footer Builder</div>
        <h2 class="h4 font-serif fw-bold mb-0">Footer Settings & Dynamic Columns</h2>
        <p class="text-muted small mb-0">Kelola logo footer, deskripsi brand, kontak butik, sosial media, metode pembayaran, informasi pengiriman, serta kolom link kustom.</p>
    </div>
</div>

<form action="<?= base_url('admin/website/footer') ?>" method="post" id="footerBuilderForm">
    <?= csrf_field() ?>
    <input type="hidden" name="footer_columns_json" id="footerColumnsJsonInput" value="<?= esc(json_encode($footerColumns, JSON_UNESCAPED_UNICODE)) ?>">

    <div class="row g-4">
        <!-- Brand, Contact & Social -->
        <div class="col-lg-6">
            <div class="adm-card p-4 h-100">
                <div class="mb-3 pb-2 border-bottom">
                    <div class="adm-eyebrow">Brand Manifesto & Concierge</div>
                    <h3 class="h5 font-serif fw-bold mb-0">Identitas, Kontak & Sosial Media</h3>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Logo Footer</label>
                    <?php $fLogo = $settings['logo_footer'] ?? 'uploads/logos/logo-footer.svg'; ?>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <img id="prevFooterLogo" src="<?= media_url($fLogo, 'uploads/logos/logo-footer.svg') ?>" alt="Footer Logo" style="height:36px;background:#151515;padding:4px 8px;border-radius:4px;">
                        <input type="text" id="inpFooterLogo" name="logo_footer" value="<?= esc($fLogo) ?>" class="form-control form-control-sm">
                        <button type="button" class="btn btn-sm btn-outline-dark text-nowrap" data-media-target="#inpFooterLogo" data-media-preview="#prevFooterLogo">
                            <i class="bi bi-images"></i> Pilih
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Deskripsi Brand di Footer</label>
                    <textarea name="footer_about" rows="3" class="form-control form-control-sm"><?= esc($settings['footer_about'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alamat Butik / Concierge</label>
                    <input type="text" name="store_address" value="<?= esc($settings['store_address'] ?? '') ?>" class="form-control form-control-sm">
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-4">
                        <label class="form-label small fw-semibold">Telepon</label>
                        <input type="text" name="store_phone" value="<?= esc($settings['store_phone'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="store_email" value="<?= esc($settings['store_email'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label small fw-semibold">WhatsApp</label>
                        <input type="text" name="store_whatsapp" value="<?= esc($settings['store_whatsapp'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-8">
                        <label class="form-label small fw-semibold">Sapaan Default WhatsApp Concierge</label>
                        <input type="text" name="whatsapp_greeting" value="<?= esc($settings['whatsapp_greeting'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-4 d-flex align-items-end">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="whatsapp_enabled" value="1" id="chkWaFloat" <?= ($settings['whatsapp_enabled'] ?? '1') === '1' ? 'checked' : '' ?>>
                            <label class="form-check-label small fw-semibold" for="chkWaFloat">Tombol WA Aktif</label>
                        </div>
                    </div>
                </div>

                <div class="row g-2">
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold"><i class="bi bi-instagram me-1"></i>Instagram URL</label>
                        <input type="text" name="social_instagram" value="<?= esc($settings['social_instagram'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold"><i class="bi bi-tiktok me-1"></i>TikTok URL</label>
                        <input type="text" name="social_tiktok" value="<?= esc($settings['social_tiktok'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold"><i class="bi bi-facebook me-1"></i>Facebook URL</label>
                        <input type="text" name="social_facebook" value="<?= esc($settings['social_facebook'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold"><i class="bi bi-youtube me-1"></i>YouTube URL</label>
                        <input type="text" name="social_youtube" value="<?= esc($settings['social_youtube'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                </div>
            </div>
        </div>

        <!-- Dynamic Footer Columns, Payment, Shipping & Colors -->
        <div class="col-lg-6">
            <div class="adm-card p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <div>
                        <div class="adm-eyebrow">Dynamic Column Builder</div>
                        <h3 class="h5 font-serif fw-bold mb-0">Kolom Navigasi Footer</h3>
                    </div>
                    <button type="button" class="btn btn-sm btn-adm-primary py-1 px-2" id="btnAddFooterCol">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Kolom
                    </button>
                </div>

                <div id="footerColumnsEditor" class="d-grid gap-3"></div>
            </div>

            <div class="adm-card p-4">
                <div class="mb-3 pb-2 border-bottom">
                    <div class="adm-eyebrow">Pembayaran, Pengiriman & Hak Cipta</div>
                    <h3 class="h5 font-serif fw-bold mb-0">Informasi Tambahan & Warna Footer</h3>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Badge Metode Pembayaran (pisahkan dengan koma)</label>
                    <input type="text" name="footer_payment_badges" value="<?= esc($settings['footer_payment_badges'] ?? 'Midtrans Snap,QRIS,Virtual Account,E-Wallet,COD') ?>" class="form-control form-control-sm">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Informasi Pengiriman Singkat</label>
                    <input type="text" name="footer_shipping_info" value="<?= esc($settings['footer_shipping_info'] ?? '') ?>" class="form-control form-control-sm">
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Background Footer</label>
                        <div class="input-group input-group-sm">
                            <input type="color" value="<?= esc($settings['footer_bg_color'] ?? '#151515') ?>" class="form-control form-control-color" style="max-width:42px;" oninput="this.nextElementSibling.value=this.value.toUpperCase();">
                            <input type="text" name="footer_bg_color" value="<?= esc($settings['footer_bg_color'] ?? '#151515') ?>" class="form-control font-monospace">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Warna Teks Footer</label>
                        <div class="input-group input-group-sm">
                            <input type="color" value="<?= esc($settings['footer_text_color'] ?? '#A9A39A') ?>" class="form-control form-control-color" style="max-width:42px;" oninput="this.nextElementSibling.value=this.value.toUpperCase();">
                            <input type="text" name="footer_text_color" value="<?= esc($settings['footer_text_color'] ?? '#A9A39A') ?>" class="form-control font-monospace">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="form-label small fw-semibold">Teks Copyright</label>
                    <input type="text" name="footer_copyright" value="<?= esc($settings['footer_copyright'] ?? '') ?>" class="form-control form-control-sm">
                </div>
            </div>
        </div>
    </div>

    <div class="adm-card p-3 mt-4 text-end">
        <button type="submit" class="btn btn-adm-gold px-4">
            <i class="bi bi-check2-circle me-1"></i> Simpan Konfigurasi Footer
        </button>
    </div>
</form>

<?= view('admin/website/_media_picker_modal') ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const hiddenInput = document.getElementById('footerColumnsJsonInput');
    const container = document.getElementById('footerColumnsEditor');
    let cols = [];
    try { cols = JSON.parse(hiddenInput.value || '[]'); } catch (e) { cols = []; }
    if (!Array.isArray(cols)) cols = [];

    function syncHidden() {
        hiddenInput.value = JSON.stringify(cols);
    }

    function esc(s) {
        return String(s || '').replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));
    }

    function render() {
        if (cols.length === 0) {
            container.innerHTML = '<div class="text-muted small text-center py-3 border rounded bg-light">Belum ada kolom kustom. Klik "+ Tambah Kolom" untuk menambahkan.</div>';
            syncHidden();
            return;
        }

        container.innerHTML = cols.map((col, cIdx) => {
            const linksHtml = (col.links || []).map((lnk, lIdx) => `
                <div class="row g-1 align-items-center mb-1">
                    <div class="col-5">
                        <input type="text" class="form-control form-control-sm py-1" placeholder="Label tautan" value="${esc(lnk.label)}" data-col="${cIdx}" data-lnk="${lIdx}" data-field="label">
                    </div>
                    <div class="col-6">
                        <input type="text" class="form-control form-control-sm py-1" placeholder="/catalog atau URL" value="${esc(lnk.url)}" data-col="${cIdx}" data-lnk="${lIdx}" data-field="url">
                    </div>
                    <div class="col-1 text-end">
                        <button type="button" class="btn btn-sm btn-link text-danger p-0" data-remove-link="${cIdx}:${lIdx}" title="Hapus link"><i class="bi bi-x-lg"></i></button>
                    </div>
                </div>
            `).join('');

            return `
            <div class="border rounded p-3 bg-light">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                    <input type="text" class="form-control form-control-sm fw-semibold" placeholder="Judul Kolom (mis. Koleksi)" value="${esc(col.title)}" data-col-title="${cIdx}">
                    <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" data-remove-col="${cIdx}" title="Hapus Kolom"><i class="bi bi-trash"></i></button>
                </div>
                <div class="mb-2">${linksHtml}</div>
                <button type="button" class="btn btn-xs btn-outline-dark btn-sm py-0 px-2" data-add-link="${cIdx}">
                    <i class="bi bi-plus"></i> Tambah Tautan
                </button>
            </div>`;
        }).join('');

        syncHidden();
    }

    container.addEventListener('input', function (e) {
        const ct = e.target.getAttribute('data-col-title');
        if (ct !== null) {
            cols[parseInt(ct, 10)].title = e.target.value;
            syncHidden();
            return;
        }
        const cIdx = e.target.getAttribute('data-col');
        const lIdx = e.target.getAttribute('data-lnk');
        const fld = e.target.getAttribute('data-field');
        if (cIdx !== null && lIdx !== null && fld) {
            cols[parseInt(cIdx, 10)].links[parseInt(lIdx, 10)][fld] = e.target.value;
            syncHidden();
        }
    });

    container.addEventListener('click', function (e) {
        const addLnk = e.target.closest('[data-add-link]');
        if (addLnk) {
            const cIdx = parseInt(addLnk.getAttribute('data-add-link'), 10);
            cols[cIdx].links = cols[cIdx].links || [];
            cols[cIdx].links.push({ label: 'Tautan Baru', url: '/catalog' });
            render();
            return;
        }
        const remLnk = e.target.closest('[data-remove-link]');
        if (remLnk) {
            const [cIdx, lIdx] = remLnk.getAttribute('data-remove-link').split(':').map(Number);
            cols[cIdx].links.splice(lIdx, 1);
            render();
            return;
        }
        const remCol = e.target.closest('[data-remove-col]');
        if (remCol) {
            const cIdx = parseInt(remCol.getAttribute('data-remove-col'), 10);
            cols.splice(cIdx, 1);
            render();
        }
    });

    document.getElementById('btnAddFooterCol').addEventListener('click', function () {
        if (cols.length >= 4) {
            Swal.fire({ icon: 'info', title: 'Maksimal 4 Kolom', text: 'Gunakan maksimal 4 kolom link agar tata letak footer tetap proporsional.' });
            return;
        }
        cols.push({ title: 'Kolom Baru', links: [{ label: 'Katalog Parfum', url: '/catalog' }] });
        render();
    });

    render();
});
</script>
<?= $this->endSection() ?>
