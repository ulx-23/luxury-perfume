<?= $this->extend('layouts/admin') ?>

<?= $this->section('styles') ?>
<link href="<?= base_url('assets/css/page-builder.css?v=' . (@filemtime(FCPATH . 'assets/css/page-builder.css') ?: '1')) ?>" rel="stylesheet">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<script>window.LP_CSRF_HASH = '<?= csrf_hash() ?>';</script>

<div class="lpb-studio">
    <!-- TOP BUILDER COMMAND BAR -->
    <div class="lpb-command-bar flex-wrap">
        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill px-2 py-1" id="lpbStatusBadge"
                  style="background:<?= ($page['status'] ?? 'published') === 'published' ? 'rgba(31,157,106,0.22)' : 'rgba(198,163,107,0.22)' ?>;color:#F8F6F2;border:1px solid rgba(198,163,107,0.45);font-size:0.7rem;">
                <?= ($page['status'] ?? 'published') === 'published' ? ('Published v' . (int) ($page['published_version'] ?? 1)) : ucfirst((string) ($page['status'] ?? 'draft')) ?>
            </span>
            <span class="badge bg-warning text-dark <?= empty($page['has_unpublished_changes']) ? 'd-none' : '' ?>" id="lpbDirtyBadge" style="font-size:0.68rem;">
                Draft Belum Dipublikasi
            </span>
        </div>

        <!-- Viewport & Zoom Controls (Center) -->
        <div class="d-flex align-items-center gap-2">
            <div class="btn-group lpb-device-group" role="group" aria-label="Viewport Preview">
                <button type="button" class="btn btn-sm active" data-viewport="desktop" title="Preview Desktop">
                    <i class="bi bi-display me-1"></i>Desktop
                </button>
                <button type="button" class="btn btn-sm" data-viewport="tablet" title="Preview Tablet (768px)">
                    <i class="bi bi-tablet me-1"></i>Tablet
                </button>
                <button type="button" class="btn btn-sm" data-viewport="mobile" title="Preview Mobile (390px)">
                    <i class="bi bi-phone me-1"></i>Mobile
                </button>
            </div>

            <select id="lpbZoomSelect" class="form-select form-select-sm bg-dark text-light border-secondary" style="width:86px;font-size:0.74rem;">
                <option value="1">100%</option>
                <option value="0.9">90%</option>
                <option value="0.78">78%</option>
            </select>

            <button type="button" class="btn btn-sm btn-outline-light py-1 px-2" id="lpbBtnRefreshPreview" title="Segarkan Live Preview">
                <i class="bi bi-arrow-clockwise"></i>
            </button>
            <a href="<?= base_url('admin/website/preview?mode=draft') ?>" target="_blank" class="btn btn-sm btn-outline-light py-1 px-2" title="Buka Preview Penuh di Tab Baru">
                <i class="bi bi-box-arrow-up-right"></i>
            </a>
        </div>

        <!-- Workflow Actions: Revisions, Unpublish, Save Draft, Publish -->
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-outline-light py-1 px-2" data-bs-toggle="modal" data-bs-target="#lpbRevisionsModal" title="Riwayat Revisi & Restore">
                <i class="bi bi-clock-history me-1"></i><span class="d-none d-xl-inline">Revisi</span>
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary text-light py-1 px-2" id="lpbBtnUnpublish" title="Unpublish Landing Page">
                <i class="bi bi-eye-slash"></i>
            </button>
            <button type="button" class="btn btn-sm btn-light fw-semibold py-1 px-3" id="lpbBtnSaveDraft">
                <i class="bi bi-save me-1"></i>Save Draft
            </button>
            <button type="button" class="btn btn-sm btn-adm-gold fw-bold py-1 px-3" id="lpbBtnPublish">
                <i class="bi bi-rocket-takeoff me-1"></i>Publish
            </button>
        </div>
    </div>

    <!-- THREE-PANE WORKSPACE -->
    <div class="lpb-panes">
        <!-- PANE A: LEFT SIDEBAR — SECTION MANAGER -->
        <aside class="lpb-left">
            <div class="lpb-pane-head d-flex justify-content-between align-items-center">
                <div>
                    <div class="adm-eyebrow mb-0">Section Manager</div>
                    <div class="fw-bold small">Struktur Landing Page</div>
                </div>
                <button type="button" class="btn btn-sm btn-adm-gold py-1 px-2" data-bs-toggle="modal" data-bs-target="#lpbAddSectionModal">
                    <i class="bi bi-plus-lg"></i> Section
                </button>
            </div>

            <div class="lpb-section-list">
                <!-- Pinned Global Header Slots -->
                <a href="<?= base_url('admin/website/popups') ?>" class="lpb-fixed-slot" title="Kelola Announcement Bar & Popup">
                    <span><i class="bi bi-megaphone me-2 text-muted"></i>Announcement & Popup</span>
                    <i class="bi bi-box-arrow-up-right" style="font-size:0.68rem;"></i>
                </a>
                <a href="<?= base_url('admin/website/header') ?>" class="lpb-fixed-slot mb-2" title="Kelola Logo & Navigasi Header">
                    <span><i class="bi bi-layout-sidebar-inset me-2 text-muted"></i>Header & Navigation</span>
                    <i class="bi bi-box-arrow-up-right" style="font-size:0.68rem;"></i>
                </a>

                <!-- Draggable Dynamic Sections -->
                <div id="lpbSectionList"></div>

                <!-- Pinned Global Footer Slot -->
                <a href="<?= base_url('admin/website/footer') ?>" class="lpb-fixed-slot mt-2" title="Kelola Kolom & Kontak Footer">
                    <span><i class="bi bi-layout-three-columns me-2 text-muted"></i>Footer & Concierge</span>
                    <i class="bi bi-box-arrow-up-right" style="font-size:0.68rem;"></i>
                </a>
            </div>
        </aside>

        <!-- PANE B: CENTER AREA — LIVE PREVIEW -->
        <section class="lpb-center">
            <div id="lpbPreviewSpinner" class="badge bg-dark text-light position-absolute top-0 end-0 m-3 z-3 py-2 px-3 d-none shadow">
                <span class="spinner-border spinner-border-sm me-2" style="width:12px;height:12px;"></span>Menyinkronkan Live Preview...
            </div>
            <div class="lpb-iframe-stage viewport-desktop" id="lpbIframeStage">
                <iframe id="lpbPreviewFrame" src="<?= base_url('admin/website/preview?mode=draft') ?>" class="lpb-iframe" title="L'ESSENCE Live Preview"></iframe>
            </div>
        </section>

        <!-- PANE C: RIGHT SIDEBAR — CONTEXTUAL SETTINGS EDITOR -->
        <aside class="lpb-right">
            <div class="lpb-pane-head" id="lpbInspectorHeader">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="adm-eyebrow mb-0" id="lpbActiveTypeBadge">Settings Editor</span>
                    <button type="button" class="btn btn-xs btn-outline-secondary btn-sm py-0 px-2" id="lpbBtnResetSection" title="Kembalikan section ini ke pengaturan default">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </button>
                </div>
                <input type="text" id="lpbActiveSectionName" class="form-control form-control-sm fw-semibold" placeholder="Nama Section">
            </div>

            <div class="lpb-inspector-tabs">
                <button type="button" class="lpb-tab-btn active" data-tab="content">Konten</button>
                <button type="button" class="lpb-tab-btn" data-tab="style">Gaya & Layout</button>
                <button type="button" class="lpb-tab-btn" data-tab="responsive">Responsif</button>
            </div>

            <div class="lpb-inspector-body" id="lpbInspectorBody">
                <div class="text-center text-muted small py-5">Pilih salah satu section di panel kiri untuk mengedit pengaturannya.</div>
            </div>
        </aside>
    </div>
</div>

<!-- MODAL: ADD NEW SECTION COMPONENT -->
<div class="modal fade" id="lpbAddSectionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header" style="background:#FAF8F4;">
                <div>
                    <div class="adm-eyebrow">Component Library</div>
                    <h5 class="modal-title font-serif fw-bold mb-0">Tambahkan Section Baru ke Landing Page</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <?php foreach ($catalog as $sType => $meta): ?>
                        <div class="col-md-6">
                            <div class="border rounded-2 p-3 h-100 d-flex flex-column justify-content-between bg-white shadow-sm">
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="lpb-sec-icon"><i class="bi <?= esc($meta['icon']) ?>"></i></span>
                                        <h6 class="font-serif fw-bold mb-0"><?= esc($meta['label']) ?></h6>
                                    </div>
                                    <p class="text-muted small mb-3" style="font-size:0.78rem;"><?= esc($meta['description']) ?></p>
                                </div>
                                <button type="button" class="btn btn-sm btn-adm-primary w-100 js-add-section-type" data-section-type="<?= esc($sType) ?>">
                                    <i class="bi bi-plus-circle me-1"></i> Tambahkan <?= esc($meta['label']) ?>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: REVISION HISTORY & RESTORE -->
<div class="modal fade" id="lpbRevisionsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header" style="background:#FAF8F4;">
                <div>
                    <div class="adm-eyebrow">Version Control</div>
                    <h5 class="modal-title font-serif fw-bold mb-0">Riwayat Revisi & Pemulihan Versi</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 small">
                        <thead>
                            <tr>
                                <th class="ps-4">Versi</th>
                                <th>Catatan Perubahan</th>
                                <th>Oleh</th>
                                <th>Waktu</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="lpbRevisionsTableBody">
                            <?php foreach ($revisions as $rev): ?>
                                <tr>
                                    <td class="ps-4 fw-bold">v<?= (int) $rev['version_number'] ?></td>
                                    <td><?= esc($rev['summary'] ?? '') ?></td>
                                    <td><?= esc($rev['author_name'] ?? 'Admin') ?></td>
                                    <td class="text-muted"><?= esc($rev['created_at'] ?? '') ?></td>
                                    <td class="text-end pe-4">
                                        <button type="button" class="btn btn-sm btn-outline-dark py-0 px-2 js-restore-rev" data-rev-id="<?= (int) $rev['id'] ?>">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i>Restore ke Draft
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('admin/website/_media_picker_modal') ?>

<script>
window.LP_BUILDER_BOOT = {
    baseUrl: '<?= rtrim(base_url(), '/') ?>/',
    csrfName: '<?= csrf_token() ?>',
    focusKey: <?= json_encode($focusKey ?? '') ?>,
    sections: <?= json_encode($sections, JSON_UNESCAPED_UNICODE) ?>,
    catalog: <?= json_encode($catalog, JSON_UNESCAPED_UNICODE) ?>,
    lookup: <?= json_encode($lookupData, JSON_UNESCAPED_UNICODE) ?>
};
</script>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script src="<?= base_url('assets/js/page-builder.js?v=' . (@filemtime(FCPATH . 'assets/js/page-builder.js') ?: '1')) ?>"></script>
<?= $this->endSection() ?>
