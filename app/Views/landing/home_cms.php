<?= $this->extend('layouts/storefront') ?>

<?php if (! empty($activeThemeCss)): ?>
<?= $this->section('styles') ?>
<style id="lpDynamicThemeOverrides">
<?= $activeThemeCss ?>
</style>
<?= $this->endSection() ?>
<?php endif; ?>

<?= $this->section('content') ?>
<div id="lpCmsRoot" class="<?= ! empty($isBuilderPreview) ? 'lp-cms-preview-active' : '' ?>">
    <?php if (trim((string) ($renderedSections ?? '')) !== ''): ?>
        <?= $renderedSections ?>
    <?php elseif (! empty($isBuilderPreview)): ?>
        <div class="container-luxury py-5 text-center">
            <div class="p-5 bg-white border rounded-2">
                <div class="lp-eyebrow mb-2">Landing Page Builder</div>
                <h2 class="h3 font-serif mb-2">Belum Ada Section Aktif</h2>
                <p class="text-muted small mb-0">Tambahkan atau aktifkan minimal satu section dari panel kiri Builder untuk melihat tampilan halaman utama.</p>
            </div>
        </div>
    <?php else: ?>
        <div class="container-luxury py-5 text-center">
            <div class="p-5 bg-white border rounded-2">
                <div class="lp-eyebrow mb-2">L'ESSENCE — HAUTE PARFUMERIE</div>
                <h1 class="h2 font-serif mb-3">Koleksi Parfum Eksklusif</h1>
                <p class="text-muted small mb-4">Jelajahi kurasi lengkap Extrait de Parfum dan Eau de Parfum resmi kami melalui halaman katalog.</p>
                <a href="<?= base_url('catalog') ?>" class="btn btn-luxury">Buka Katalog Parfum</a>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

<?php if (! empty($isBuilderPreview)): ?>
<?= $this->section('scripts') ?>
<script>
(function () {
    document.addEventListener('click', function (e) {
        const secEl = e.target.closest('[data-builder-section]');
        if (secEl && window.parent && window.parent !== window) {
            // Prevent navigating away inside builder iframe when clicking a section to inspect it unless Ctrl/Cmd is held
            const link = e.target.closest('a[href]');
            if (link && !e.ctrlKey && !e.metaKey) {
                e.preventDefault();
            }
            const key = secEl.getAttribute('data-builder-section');
            document.querySelectorAll('[data-builder-section]').forEach(el => el.classList.remove('is-selected-section'));
            secEl.classList.add('is-selected-section');
            window.parent.postMessage({ type: 'LP_SECTION_SELECTED', sectionKey: key }, '*');
        }
    }, true);

    window.addEventListener('message', function (event) {
        const msg = event.data || {};
        if (msg.type === 'LP_HIGHLIGHT_SECTION' && msg.sectionKey) {
            document.querySelectorAll('[data-builder-section]').forEach(el => el.classList.remove('is-selected-section'));
            const target = document.querySelector('[data-builder-section="' + CSS.escape(msg.sectionKey) + '"]');
            if (target) {
                target.classList.add('is-selected-section');
                target.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });
})();
</script>
<?= $this->endSection() ?>
<?php endif; ?>
