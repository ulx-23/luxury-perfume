<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<script>window.LP_CSRF_HASH = '<?= csrf_hash() ?>';</script>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="adm-eyebrow">Website Management &bull; Header & Brand Identity</div>
        <h2 class="h4 font-serif fw-bold mb-0">Header Settings & Multi-Logo Manager</h2>
        <p class="text-muted small mb-0">Atur logo utama/mobile/alternatif, visibilitas ikon pencarian/wishlist/keranjang/akun, warna header, sticky, dan rotasi announcement bar.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/menus') ?>" class="btn btn-sm btn-outline-dark">
            <i class="bi bi-list-nested me-1"></i> Kelola Menu Navigasi
        </a>
        <a href="<?= base_url('admin/website/popups') ?>" class="btn btn-sm btn-outline-dark">
            <i class="bi bi-megaphone me-1"></i> Kelola Announcement
        </a>
    </div>
</div>

<form action="<?= base_url('admin/website/header') ?>" method="post">
    <?= csrf_field() ?>
    <div class="row g-4">
        <!-- Brand Logos -->
        <div class="col-lg-7">
            <div class="adm-card p-4 h-100">
                <div class="mb-3 pb-2 border-bottom">
                    <div class="adm-eyebrow">Identitas & Variasi Logo</div>
                    <h3 class="h5 font-serif fw-bold mb-0">Nama Toko, Tagline & Aset Logo</h3>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Brand Utama</label>
                        <input type="text" name="store_name" value="<?= esc($settings['store_name'] ?? 'L\'ESSENCE') ?>" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tagline</label>
                        <input type="text" name="store_tagline" value="<?= esc($settings['store_tagline'] ?? 'HAUTE PARFUMERIE') ?>" class="form-control form-control-sm">
                    </div>
                </div>

                <?php
                $logoSlots = [
                    'logo_header' => ['Logo Utama (Desktop Header)', 'uploads/logos/logo-header.svg'],
                    'logo_mobile' => ['Logo Mobile (Layar Kecil)',   'uploads/logos/logo-header.svg'],
                    'logo_alt'    => ['Logo Alternatif (Terang)',    'uploads/logos/logo-footer.svg'],
                    'logo_small'  => ['Logo Ukuran Kecil / Simbol',  'uploads/logos/favicon.svg'],
                    'favicon'     => ['Favicon Browser',             'uploads/logos/favicon.svg'],
                ];
                ?>
                <div class="row g-3">
                    <?php foreach ($logoSlots as $lKey => [$lLabel, $fallback]): ?>
                        <?php $curPath = $settings[$lKey] ?? $fallback; ?>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1"><?= esc($lLabel) ?></label>
                            <div class="border rounded p-2 bg-light d-flex align-items-center gap-2 mb-1">
                                <img id="prev_<?= $lKey ?>" src="<?= media_url($curPath, $fallback) ?>" alt="<?= esc($lLabel) ?>" style="height:34px;max-width:110px;object-fit:contain;background:#EAE5DC;padding:3px;border-radius:4px;">
                                <input type="text" id="inp_<?= $lKey ?>" name="<?= $lKey ?>" value="<?= esc($curPath) ?>" class="form-control form-control-sm">
                            </div>
                            <button type="button" class="btn btn-xs btn-outline-dark btn-sm py-0 px-2"
                                    data-media-target="#inp_<?= $lKey ?>"
                                    data-media-preview="#prev_<?= $lKey ?>">
                                <i class="bi bi-images me-1"></i> Pilih dari Media Library
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Visibility, Colors & Behavior -->
        <div class="col-lg-5">
            <div class="adm-card p-4 h-100">
                <div class="mb-3 pb-2 border-bottom">
                    <div class="adm-eyebrow">Perilaku, Warna & Visibilitas</div>
                    <h3 class="h5 font-serif fw-bold mb-0">Komponen & Gaya Header</h3>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Background Header</label>
                        <div class="input-group input-group-sm">
                            <input type="color" value="<?= esc($settings['header_bg_color'] ?? '#FFFFFF') ?>" class="form-control form-control-color" style="max-width:42px;" oninput="this.nextElementSibling.value=this.value.toUpperCase();">
                            <input type="text" name="header_bg_color" value="<?= esc($settings['header_bg_color'] ?? '#FFFFFF') ?>" class="form-control font-monospace">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Warna Teks & Ikon</label>
                        <div class="input-group input-group-sm">
                            <input type="color" value="<?= esc($settings['header_text_color'] ?? '#151515') ?>" class="form-control form-control-color" style="max-width:42px;" oninput="this.nextElementSibling.value=this.value.toUpperCase();">
                            <input type="text" name="header_text_color" value="<?= esc($settings['header_text_color'] ?? '#151515') ?>" class="form-control font-monospace">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Interval Pergantian Announcement (detik)</label>
                    <input type="number" name="announcement_rotation_sec" min="2" max="20" value="<?= (int) ($settings['announcement_rotation_sec'] ?? 5) ?>" class="form-control form-control-sm">
                </div>

                <hr>

                <?php
                $toggles = [
                    'announcement_enabled' => ['Tampilkan Announcement Bar di Atas Header', '1'],
                    'header_sticky'        => ['Aktifkan Sticky Header Saat Halaman Di-scroll', '1'],
                    'header_transparent'   => ['Efek Glass / Semi-Transparan Halus pada Header', '0'],
                    'header_show_search'   => ['Tampilkan Search Bar Autocomplete', '1'],
                    'header_show_wishlist' => ['Tampilkan Ikon & Counter Wishlist', '1'],
                    'header_show_cart'     => ['Tampilkan Ikon & Mini Cart Drawer', '1'],
                    'header_show_account'  => ['Tampilkan Tombol Akun / Login', '1'],
                ];
                ?>
                <div class="d-grid gap-2">
                    <?php foreach ($toggles as $tKey => [$tLabel, $defVal]): ?>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="<?= $tKey ?>" value="1" id="sw_<?= $tKey ?>" <?= ($settings[$tKey] ?? $defVal) === '1' ? 'checked' : '' ?>>
                            <label class="form-check-label small fw-medium" for="sw_<?= $tKey ?>"><?= esc($tLabel) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="adm-card p-3 mt-4 text-end">
        <button type="submit" class="btn btn-adm-gold px-4">
            <i class="bi bi-check2-circle me-1"></i> Simpan Pengaturan Header
        </button>
    </div>
</form>

<?= view('admin/website/_media_picker_modal') ?>
<?= $this->endSection() ?>
