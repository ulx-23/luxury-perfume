<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="adm-eyebrow">Website Management &bull; Design System</div>
        <h2 class="h4 font-serif fw-bold mb-0">Global Theme & Appearance</h2>
        <p class="text-muted small mb-0">Atur palet warna, tipografi, dimensi layout, dan karakter tombol global untuk seluruh storefront L'ESSENCE.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('admin/website/preview?mode=draft') ?>" target="_blank" class="btn btn-sm btn-outline-dark">
            <i class="bi bi-eye me-1"></i> Preview Website
        </a>
        <a href="<?= base_url('admin/website/builder') ?>" class="btn btn-sm btn-adm-primary">
            <i class="bi bi-layout-wtf me-1"></i> Buka Page Builder
        </a>
    </div>
</div>

<form action="<?= base_url('admin/website/theme') ?>" method="post" id="globalThemeForm">
    <?= csrf_field() ?>
    <input type="hidden" name="save_mode" id="themeSaveMode" value="publish">

    <div class="row g-4">
        <!-- 5.1 COLOR MANAGEMENT -->
        <div class="col-lg-6">
            <div class="adm-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <div>
                        <div class="adm-eyebrow">5.1 Color Management</div>
                        <h3 class="h5 font-serif fw-bold mb-0">Palet Warna Brand & UI</h3>
                    </div>
                    <span class="badge bg-light text-dark border">Color Picker + HEX</span>
                </div>

                <?php
                $colorFields = [
                    'primary_color'      => ['Primary (Deep Charcoal)',   '#151515'],
                    'secondary_color'    => ['Secondary (Ivory)',         '#F8F6F2'],
                    'accent_color'       => ['Accent (Champagne Gold)',   '#C6A36B'],
                    'warm_beige'         => ['Warm Beige Accent',         '#E9E1D5'],
                    'background_color'   => ['Page Background',           '#F8F6F2'],
                    'surface_color'      => ['Card / Surface Color',      '#FFFFFF'],
                    'heading_color'      => ['Heading Text Color',        '#151515'],
                    'body_text_color'    => ['Body Text Color',           '#2B2927'],
                    'muted_text_color'   => ['Muted / Caption Color',     '#77736E'],
                    'border_color'       => ['Hairline Border Color',     '#E7E2DA'],
                    'button_color'       => ['Primary Button Fill',       '#151515'],
                    'button_text_color'  => ['Primary Button Text',       '#FFFFFF'],
                    'button_hover_color' => ['Primary Button Hover',      '#38291F'],
                ];
                ?>
                <div class="row g-3">
                    <?php foreach ($colorFields as $key => [$label, $defHex]): ?>
                        <?php $val = $theme[$key] ?? $defHex; ?>
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold mb-1"><?= esc($label) ?></label>
                            <div class="input-group input-group-sm">
                                <input type="color" value="<?= esc($val) ?>" class="form-control form-control-color" style="max-width:42px;"
                                       oninput="this.nextElementSibling.value=this.value.toUpperCase();">
                                <input type="text" name="<?= esc($key) ?>" value="<?= esc($val) ?>" maxlength="7" class="form-control font-monospace"
                                       oninput="if(/^#[0-9A-Fa-f]{6}$/.test(this.value)){this.previousElementSibling.value=this.value;}">
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- 5.2 TYPOGRAPHY SETTINGS -->
        <div class="col-lg-6">
            <div class="adm-card p-4 h-100">
                <div class="mb-3 pb-2 border-bottom">
                    <div class="adm-eyebrow">5.2 Typography Settings</div>
                    <h3 class="h5 font-serif fw-bold mb-0">Hierarki Font & Proporsi Teks</h3>
                </div>

                <div class="row g-3">
                    <?php
                    $fontSelectors = [
                        'heading_font' => 'Heading & Product Serif Font',
                        'body_font'    => 'Body Copy Font',
                        'nav_font'     => 'Navigation Menu Font',
                        'button_font'  => 'CTA Button Font',
                    ];
                    ?>
                    <?php foreach ($fontSelectors as $fKey => $fLabel): ?>
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold"><?= esc($fLabel) ?></label>
                            <select name="<?= esc($fKey) ?>" class="form-select form-select-sm">
                                <?php foreach ($allowedFonts as $fontName): ?>
                                    <option value="<?= esc($fontName) ?>" <?= ($theme[$fKey] ?? '') === $fontName ? 'selected' : '' ?>>
                                        <?= esc($fontName) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endforeach; ?>

                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Skala Ukuran Heading (%)</label>
                        <input type="number" name="heading_scale" min="85" max="125" value="<?= (int) ($theme['heading_scale'] ?? 100) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Ukuran Font Body (px)</label>
                        <input type="number" name="body_size" min="13" max="18" value="<?= (int) ($theme['body_size'] ?? 15) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Ketebalan Heading (Weight)</label>
                        <select name="heading_weight" class="form-select form-select-sm">
                            <?php foreach (['500' => '500 Medium', '600' => '600 SemiBold', '700' => '700 Bold'] as $wv => $wl): ?>
                                <option value="<?= $wv ?>" <?= (string) ($theme['heading_weight'] ?? '600') === $wv ? 'selected' : '' ?>><?= $wl ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Ketebalan Body (Weight)</label>
                        <select name="body_weight" class="form-select form-select-sm">
                            <?php foreach (['300' => '300 Light', '400' => '400 Regular', '500' => '500 Medium'] as $wv => $wl): ?>
                                <option value="<?= $wv ?>" <?= (string) ($theme['body_weight'] ?? '400') === $wv ? 'selected' : '' ?>><?= $wl ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label small fw-semibold">Line Height</label>
                        <input type="number" step="0.05" min="1.3" max="2.1" name="line_height" value="<?= esc($theme['line_height'] ?? '1.65') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label small fw-semibold">Heading Tracking</label>
                        <input type="text" name="heading_letter_spacing" value="<?= esc($theme['heading_letter_spacing'] ?? '0.01em') ?>" class="form-control form-control-sm" placeholder="0.01em">
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label small fw-semibold">Eyebrow Tracking</label>
                        <input type="text" name="eyebrow_letter_spacing" value="<?= esc($theme['eyebrow_letter_spacing'] ?? '0.18em') ?>" class="form-control form-control-sm" placeholder="0.18em">
                    </div>
                </div>
            </div>
        </div>

        <!-- 5.3 LAYOUT SETTINGS -->
        <div class="col-lg-7">
            <div class="adm-card p-4 h-100">
                <div class="mb-3 pb-2 border-bottom">
                    <div class="adm-eyebrow">5.3 Layout & Spacing</div>
                    <h3 class="h5 font-serif fw-bold mb-0">Lebar Kontainer, Spasi Section & Radius</h3>
                </div>
                <div class="row g-3">
                    <div class="col-sm-4">
                        <label class="form-label small fw-semibold">Max Container (px)</label>
                        <input type="number" name="container_max_width" min="1140" max="1600" value="<?= (int) ($theme['container_max_width'] ?? 1340) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label small fw-semibold">Section Spacing Desktop (px)</label>
                        <input type="number" name="section_spacing" min="32" max="130" value="<?= (int) ($theme['section_spacing'] ?? 72) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label small fw-semibold">Section Spacing Mobile (px)</label>
                        <input type="number" name="section_spacing_mobile" min="20" max="84" value="<?= (int) ($theme['section_spacing_mobile'] ?? 44) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label small fw-semibold">Content Spacing (px)</label>
                        <input type="number" name="content_spacing" min="12" max="48" value="<?= (int) ($theme['content_spacing'] ?? 24) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label small fw-semibold">Grid Gap (px)</label>
                        <input type="number" name="grid_gap" min="12" max="40" value="<?= (int) ($theme['grid_gap'] ?? 24) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label small fw-semibold">Header Min Height (px)</label>
                        <input type="number" name="header_height" min="60" max="115" value="<?= (int) ($theme['header_height'] ?? 78) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-3">
                        <label class="form-label small fw-semibold">Border Radius (px)</label>
                        <input type="number" name="border_radius" min="0" max="24" value="<?= (int) ($theme['border_radius'] ?? 4) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-3">
                        <label class="form-label small fw-semibold">Card Radius (px)</label>
                        <input type="number" name="card_radius" min="0" max="24" value="<?= (int) ($theme['card_radius'] ?? 4) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-3">
                        <label class="form-label small fw-semibold">Button Radius (px)</label>
                        <input type="number" name="button_radius" min="0" max="32" value="<?= (int) ($theme['button_radius'] ?? 2) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-3">
                        <label class="form-label small fw-semibold">Footer Spacing (px)</label>
                        <input type="number" name="footer_spacing" min="32" max="110" value="<?= (int) ($theme['footer_spacing'] ?? 64) ?>" class="form-control form-control-sm">
                    </div>
                </div>
            </div>
        </div>

        <!-- 5.4 BUTTON SETTINGS -->
        <div class="col-lg-5">
            <div class="adm-card p-4 h-100">
                <div class="mb-3 pb-2 border-bottom">
                    <div class="adm-eyebrow">5.4 Button Settings</div>
                    <h3 class="h5 font-serif fw-bold mb-0">Karakter Tombol CTA</h3>
                </div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Gaya Tombol Utama</label>
                        <select name="button_style" class="form-select form-select-sm">
                            <?php
                            $btnStyles = [
                                'solid'          => 'Solid Luxury (Deep Charcoal Fill)',
                                'minimal_luxury' => 'Minimal Luxury (Gold Hairline Frame)',
                                'outline'        => 'Architectural Outline',
                                'text_link'      => 'Editorial Text Link',
                            ];
                            ?>
                            <?php foreach ($btnStyles as $bsk => $bsl): ?>
                                <option value="<?= $bsk ?>" <?= ($theme['button_style'] ?? 'solid') === $bsk ? 'selected' : '' ?>><?= esc($bsl) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Padding Vertikal (px)</label>
                        <input type="number" name="button_padding_y" min="7" max="18" value="<?= (int) ($theme['button_padding_y'] ?? 11) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Padding Horizontal (px)</label>
                        <input type="number" name="button_padding_x" min="14" max="44" value="<?= (int) ($theme['button_padding_x'] ?? 26) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Font Weight Tombol</label>
                        <select name="button_font_weight" class="form-select form-select-sm">
                            <?php foreach (['500' => '500 Medium', '600' => '600 SemiBold', '700' => '700 Bold'] as $bwv => $bwl): ?>
                                <option value="<?= $bwv ?>" <?= (string) ($theme['button_font_weight'] ?? '600') === $bwv ? 'selected' : '' ?>><?= $bwl ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-6 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="button_uppercase" value="1" id="chkBtnUpper" <?= ! empty($theme['button_uppercase']) ? 'checked' : '' ?>>
                            <label class="form-check-label small fw-semibold" for="chkBtnUpper">Huruf Kapital (UPPERCASE)</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="adm-card p-3 mt-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="document.getElementById('themeSaveMode').value='reset';return confirm('Kembalikan seluruh warna, font, dan spasi ke default L\'ESSENCE?');">
            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Default L'ESSENCE
        </button>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-outline-dark" onclick="document.getElementById('themeSaveMode').value='draft';">
                <i class="bi bi-file-earmark-check me-1"></i> Simpan Draft (Untuk Preview)
            </button>
            <button type="submit" class="btn btn-sm btn-adm-gold px-4" onclick="document.getElementById('themeSaveMode').value='publish';">
                <i class="bi bi-check2-circle me-1"></i> Publikasikan Tema Global
            </button>
        </div>
    </div>
</form>

<?= $this->endSection() ?>
