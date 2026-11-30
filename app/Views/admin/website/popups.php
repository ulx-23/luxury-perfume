<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<script>window.LP_CSRF_HASH = '<?= csrf_hash() ?>';</script>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="adm-eyebrow">Website Management &bull; Campaigns & Prompts</div>
        <h2 class="h4 font-serif fw-bold mb-0">Promotional Popups & Multi-Announcement Bar</h2>
        <p class="text-muted small mb-0">Atur popup kampanye/diskon terjadwal dengan kontrol frekuensi non-intrusif serta rotasi pesan promo di Announcement Bar.</p>
    </div>
</div>

<div class="row g-4">
    <!-- SECTION 8: PROMOTIONAL POPUP MANAGER -->
    <div class="col-lg-7">
        <div class="adm-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <div>
                    <div class="adm-eyebrow">Section 8 &bull; Popup Builder</div>
                    <h3 class="h5 font-serif fw-bold mb-0" id="popupFormHeading">Buat / Edit Popup Promosi</h3>
                </div>
                <button type="button" class="btn btn-xs btn-outline-secondary btn-sm py-0 px-2" onclick="resetPopupForm()">Reset Form Baru</button>
            </div>

            <form action="<?= base_url('admin/website/popups/save') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="pop_id" value="0">

                <div class="row g-3">
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold">Heading Utama Popup</label>
                        <input type="text" name="title" id="pop_title" required class="form-control form-control-sm" placeholder="Privilège Welcome Invitation">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Jenis Popup</label>
                        <select name="popup_type" id="pop_type" class="form-select form-select-sm">
                            <option value="welcome_discount">Welcome Discount</option>
                            <option value="newsletter">Newsletter Subscription</option>
                            <option value="campaign">Special Campaign</option>
                            <option value="seasonal">Seasonal Promotion</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Eyebrow / Subtitle</label>
                        <input type="text" name="subtitle" id="pop_subtitle" class="form-control form-control-sm" placeholder="L'ESSENCE PRIVATE BOUTIQUE">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kode Voucher (Opsional)</label>
                        <input type="text" name="coupon_code" id="pop_coupon" class="form-control form-control-sm font-monospace" placeholder="WELCOME15">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Deskripsi</label>
                        <textarea name="description" id="pop_desc" rows="2" class="form-control form-control-sm"></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Gambar Popup</label>
                        <div class="input-group input-group-sm">
                            <input type="text" name="image_path" id="pop_image" class="form-control" placeholder="uploads/products/oud-velours.webp">
                            <button type="button" class="btn btn-outline-dark" data-media-target="#pop_image"><i class="bi bi-images me-1"></i>Media Library</button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Teks Tombol CTA</label>
                        <input type="text" name="cta_text" id="pop_cta_text" class="form-control form-control-sm" value="Jelajahi Koleksi">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Link Tujuan CTA</label>
                        <input type="text" name="cta_url" id="pop_cta_url" class="form-control form-control-sm" value="/catalog">
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label small fw-semibold">Delay Tampil (detik)</label>
                        <input type="number" name="delay_seconds" id="pop_delay" min="0" max="60" value="5" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label small fw-semibold">Frekuensi Tampil</label>
                        <select name="frequency" id="pop_freq" class="form-select form-select-sm">
                            <option value="once_per_day">1× per Hari</option>
                            <option value="once_per_session">1× per Sesi Tab</option>
                            <option value="once_per_week">1× per Minggu</option>
                            <option value="once_ever">Hanya 1× Selamanya</option>
                        </select>
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label small fw-semibold">Target Pengunjung</label>
                        <select name="target_audience" id="pop_aud" class="form-select form-select-sm">
                            <option value="all">Semua Pengunjung</option>
                            <option value="guest">Hanya Tamu (Belum Login)</option>
                            <option value="logged_in">Hanya Member Login</option>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Mulai Tayang (Opsional)</label>
                        <input type="datetime-local" name="start_date" id="pop_start" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Berakhir Tayang (Opsional)</label>
                        <input type="datetime-local" name="end_date" id="pop_end" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Warna Latar</label>
                        <input type="text" name="bg_color" id="pop_bg" value="#F8F6F2" class="form-control form-control-sm font-monospace">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Warna Teks</label>
                        <input type="text" name="text_color" id="pop_text" value="#151515" class="form-control form-control-sm font-monospace">
                    </div>
                    <div class="col-12 d-flex flex-wrap gap-4 pt-1">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="show_desktop" value="1" id="pop_desk" checked>
                            <label class="form-check-label small" for="pop_desk">Tampil di Desktop</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="show_mobile" value="1" id="pop_mob" checked>
                            <label class="form-check-label small" for="pop_mob">Tampil di Mobile</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="pop_active" checked>
                            <label class="form-check-label small fw-bold" for="pop_active">Popup Aktif</label>
                        </div>
                    </div>
                </div>

                <div class="mt-3 pt-3 border-top text-end">
                    <button type="submit" class="btn btn-sm btn-adm-gold px-4">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Popup Promosi
                    </button>
                </div>
            </form>
        </div>

        <!-- Existing Popups List -->
        <div class="adm-card overflow-hidden">
            <div class="p-3 border-bottom fw-semibold small text-uppercase" style="letter-spacing:0.08em;">Daftar Popup Terdaftar</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Popup</th>
                            <th>Frekuensi & Delay</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($popups as $pp): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= esc($pp['title']) ?></div>
                                    <div class="text-muted" style="font-size:0.74rem;"><?= esc($pp['popup_type']) ?> <?= $pp['coupon_code'] ? ('• Kode: ' . esc($pp['coupon_code'])) : '' ?></div>
                                </td>
                                <td class="small text-muted"><?= (int) $pp['delay_seconds'] ?>s &bull; <?= esc($pp['frequency']) ?></td>
                                <td>
                                    <span class="badge <?= ! empty($pp['is_active']) ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?> border">
                                        <?= ! empty($pp['is_active']) ? 'Aktif' : 'Nonaktif' ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-dark py-0 px-2" onclick='fillPopupForm(<?= json_encode($pp, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Edit</button>
                                    <form action="<?= base_url('admin/website/popups/delete/' . (int) $pp['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus popup ini?');">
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

    <!-- SECTION 6.1: MULTI-ANNOUNCEMENT BAR ROTATION -->
    <div class="col-lg-5">
        <div class="adm-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <div>
                    <div class="adm-eyebrow">Section 6.1 &bull; Rotating Top Bar</div>
                    <h3 class="h5 font-serif fw-bold mb-0">Tambah / Edit Announcement</h3>
                </div>
                <button type="button" class="btn btn-xs btn-outline-secondary btn-sm py-0 px-2" onclick="resetAnnForm()">Baru</button>
            </div>

            <form action="<?= base_url('admin/website/announcements/save') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="ann_id" value="0">

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Teks Pengumuman / Promo</label>
                    <input type="text" name="message" id="ann_message" required class="form-control form-control-sm" placeholder="GRATIS ONGKIR DI ATAS RP 1.500.000">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-8">
                        <label class="form-label small fw-semibold">Link Tujuan (Opsional)</label>
                        <input type="text" name="link_url" id="ann_link" class="form-control form-control-sm" placeholder="/page/halaman-promosi">
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Urutan</label>
                        <input type="number" name="sort_order" id="ann_sort" value="1" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Background HEX</label>
                        <input type="text" name="bg_color" id="ann_bg" value="#151515" class="form-control form-control-sm font-monospace">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Warna Teks HEX</label>
                        <input type="text" name="text_color" id="ann_text" value="#F8F6F2" class="form-control form-control-sm font-monospace">
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Mulai Tayang</label>
                        <input type="datetime-local" name="start_date" id="ann_start" class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Selesai Tayang</label>
                        <input type="datetime-local" name="end_date" id="ann_end" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="ann_active" checked>
                        <label class="form-check-label small fw-semibold" for="ann_active">Aktif Ditampilkan</label>
                    </div>
                    <button type="submit" class="btn btn-sm btn-adm-primary">Simpan Announcement</button>
                </div>
            </form>
        </div>

        <div class="adm-card overflow-hidden">
            <div class="p-3 border-bottom fw-semibold small text-uppercase" style="letter-spacing:0.08em;">Daftar Rotasi Announcement</div>
            <div class="list-group list-group-flush">
                <?php foreach ($announcements as $an): ?>
                    <div class="list-group-item p-3">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <span class="badge rounded-1 mb-1" style="background:<?= esc($an['bg_color']) ?>;color:<?= esc($an['text_color']) ?>;">#<?= (int) $an['sort_order'] ?></span>
                                <span class="badge <?= ! empty($an['is_active']) ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?> border mb-1"><?= ! empty($an['is_active']) ? 'Aktif' : 'Off' ?></span>
                                <div class="small fw-semibold"><?= esc($an['message']) ?></div>
                                <?php if (! empty($an['link_url'])): ?>
                                    <div class="text-muted" style="font-size:0.72rem;"><?= esc($an['link_url']) ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex gap-1 flex-shrink-0">
                                <button type="button" class="btn btn-sm btn-outline-dark py-0 px-2" onclick='fillAnnForm(<?= json_encode($an, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Edit</button>
                                <form action="<?= base_url('admin/website/announcements/delete/' . (int) $an['id']) ?>" method="post" onsubmit="return confirm('Hapus pengumuman ini?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?= view('admin/website/_media_picker_modal') ?>

<script>
function toLocalDt(s) {
    if (!s) return '';
    return String(s).replace(' ', 'T').slice(0, 16);
}
function fillPopupForm(p) {
    document.getElementById('pop_id').value = p.id || 0;
    document.getElementById('pop_title').value = p.title || '';
    document.getElementById('pop_type').value = p.popup_type || 'campaign';
    document.getElementById('pop_subtitle').value = p.subtitle || '';
    document.getElementById('pop_coupon').value = p.coupon_code || '';
    document.getElementById('pop_desc').value = p.description || '';
    document.getElementById('pop_image').value = p.image_path || '';
    document.getElementById('pop_cta_text').value = p.cta_text || '';
    document.getElementById('pop_cta_url').value = p.cta_url || '';
    document.getElementById('pop_delay').value = p.delay_seconds ?? 5;
    document.getElementById('pop_freq').value = p.frequency || 'once_per_day';
    document.getElementById('pop_aud').value = p.target_audience || 'all';
    document.getElementById('pop_start').value = toLocalDt(p.start_date);
    document.getElementById('pop_end').value = toLocalDt(p.end_date);
    document.getElementById('pop_bg').value = p.bg_color || '#F8F6F2';
    document.getElementById('pop_text').value = p.text_color || '#151515';
    document.getElementById('pop_desk').checked = Number(p.show_desktop) === 1;
    document.getElementById('pop_mob').checked = Number(p.show_mobile) === 1;
    document.getElementById('pop_active').checked = Number(p.is_active) === 1;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
function resetPopupForm() {
    fillPopupForm({ id: 0, popup_type: 'campaign', cta_text: 'Jelajahi Koleksi', cta_url: '/catalog', delay_seconds: 5, frequency: 'once_per_day', target_audience: 'all', bg_color: '#F8F6F2', text_color: '#151515', show_desktop: 1, show_mobile: 1, is_active: 1 });
}
function fillAnnForm(a) {
    document.getElementById('ann_id').value = a.id || 0;
    document.getElementById('ann_message').value = a.message || '';
    document.getElementById('ann_link').value = a.link_url || '';
    document.getElementById('ann_sort').value = a.sort_order || 1;
    document.getElementById('ann_bg').value = a.bg_color || '#151515';
    document.getElementById('ann_text').value = a.text_color || '#F8F6F2';
    document.getElementById('ann_start').value = toLocalDt(a.start_date);
    document.getElementById('ann_end').value = toLocalDt(a.end_date);
    document.getElementById('ann_active').checked = Number(a.is_active) === 1;
}
function resetAnnForm() {
    fillAnnForm({ id: 0, sort_order: 1, bg_color: '#151515', text_color: '#F8F6F2', is_active: 1 });
}
</script>
<?= $this->endSection() ?>
