<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="adm-eyebrow">Website Management &bull; Homepage Structure</div>
        <h2 class="h4 font-serif fw-bold mb-0">Homepage Sections Overview</h2>
        <p class="text-muted small mb-0">
            Status Publikasi:
            <?php if (($page['status'] ?? 'published') === 'published'): ?>
                <span class="badge bg-success-subtle text-success border">Published (v<?= (int) ($page['published_version'] ?? 1) ?>)</span>
            <?php else: ?>
                <span class="badge bg-warning-subtle text-dark border"><?= esc(ucfirst($page['status'] ?? 'draft')) ?></span>
            <?php endif; ?>
            <?php if (! empty($page['has_unpublished_changes'])): ?>
                <span class="badge bg-info-subtle text-dark border ms-1">Memiliki Draft Belum Dipublikasikan</span>
            <?php endif; ?>
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/website/preview?mode=draft') ?>" target="_blank" class="btn btn-sm btn-outline-dark">
            <i class="bi bi-eye me-1"></i> Preview Draft
        </a>
        <a href="<?= base_url('admin/website/builder') ?>" class="btn btn-sm btn-adm-gold">
            <i class="bi bi-layout-wtf me-1"></i> Buka Visual Page Builder
        </a>
    </div>
</div>

<div class="adm-card overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width:65px;">Urutan</th>
                    <th>Nama Section</th>
                    <th>Tipe Komponen</th>
                    <th>Key Unik</th>
                    <th>Visibilitas</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($working as $idx => $sec): ?>
                    <?php
                    $typeInfo = $catalog[$sec['section_type']] ?? ['label' => $sec['section_type'], 'icon' => 'bi-square'];
                    ?>
                    <tr>
                        <td class="fw-bold text-muted">#<?= $idx + 1 ?></td>
                        <td>
                            <div class="fw-semibold"><?= esc($sec['section_name']) ?></div>
                            <div class="text-muted" style="font-size:0.74rem;">
                                <?= esc($sec['config']['heading'] ?? $sec['config']['title'] ?? $sec['config']['main_heading'] ?? '') ?>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border fw-medium">
                                <i class="bi <?= esc($typeInfo['icon']) ?> me-1"></i><?= esc($typeInfo['label']) ?>
                            </span>
                        </td>
                        <td><code class="small"><?= esc($sec['section_key']) ?></code></td>
                        <td>
                            <?php if (! empty($sec['is_active'])): ?>
                                <span class="badge bg-success-subtle text-success border">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-secondary-subtle text-secondary border">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <a href="<?= base_url('admin/website/builder?focus=' . urlencode($sec['section_key'])) ?>" class="btn btn-sm btn-adm-primary py-1 px-3">
                                <i class="bi bi-sliders me-1"></i> Konfigurasi di Builder
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
