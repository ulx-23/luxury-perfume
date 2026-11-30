<!-- REUSABLE MEDIA LIBRARY PICKER MODAL -->
<div class="modal fade" id="lpMediaPickerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius:10px;">
            <div class="modal-header border-bottom" style="background:#FAF8F4;">
                <div>
                    <div class="adm-eyebrow">L'ESSENCE Asset Vault</div>
                    <h5 class="modal-title font-serif fw-bold mb-0">Pilih atau Unggah Gambar Media</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Upload + Filter Bar -->
                <div class="row g-2 align-items-center mb-3 pb-3 border-bottom">
                    <div class="col-md-4">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                            <input type="text" id="mpSearchInput" class="form-control" placeholder="Cari nama file atau alt text...">
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <select id="mpFolderSelect" class="form-select form-select-sm">
                            <option value="">Semua Folder</option>
                            <option value="media">Media CMS</option>
                            <option value="banners">Banners</option>
                            <option value="products">Products</option>
                            <option value="categories">Categories</option>
                            <option value="brands">Brands</option>
                            <option value="logos">Logos</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <select id="mpTypeSelect" class="form-select form-select-sm">
                            <option value="">Semua Tipe</option>
                            <option value="webp">WEBP</option>
                            <option value="jpg">JPG / JPEG</option>
                            <option value="png">PNG</option>
                            <option value="svg">SVG</option>
                        </select>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <label class="btn btn-sm btn-adm-gold mb-0 cursor-pointer">
                            <i class="bi bi-cloud-arrow-up me-1"></i> Unggah Gambar Baru
                            <input type="file" id="mpUploadInput" multiple accept=".jpg,.jpeg,.png,.webp,.gif,.svg" class="d-none">
                        </label>
                    </div>
                </div>

                <div id="mpUploadStatus" class="alert alert-info py-2 px-3 small d-none"></div>

                <!-- Grid -->
                <div class="row g-3" id="mpGridContainer">
                    <div class="col-12 text-center py-5 text-muted small">Memuat pustaka media...</div>
                </div>
            </div>
            <div class="modal-footer justify-content-between bg-light py-2 px-4">
                <div class="small text-muted" id="mpSelectedInfo">Klik salah satu gambar untuk memilihnya.</div>
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
window.LPMediaPicker = (function () {
    let activeCallback = null;
    let modalInstance = null;
    const baseUrl = '<?= rtrim(base_url(), '/') ?>/';
    const csrfName = '<?= csrf_token() ?>';
    let csrfHash = '<?= csrf_hash() ?>';

    function ensureModal() {
        const el = document.getElementById('lpMediaPickerModal');
        if (!el) return null;
        if (!modalInstance) {
            modalInstance = new bootstrap.Modal(el);
        }
        return modalInstance;
    }

    async function loadItems() {
        const q = document.getElementById('mpSearchInput')?.value || '';
        const folder = document.getElementById('mpFolderSelect')?.value || '';
        const type = document.getElementById('mpTypeSelect')?.value || '';
        const grid = document.getElementById('mpGridContainer');
        if (!grid) return;

        grid.innerHTML = '<div class="col-12 text-center py-4 text-muted small"><span class="spinner-border spinner-border-sm me-2"></span>Memuat pustaka gambar...</div>';

        const params = new URLSearchParams({ q, folder, type });
        try {
            const res = await fetch(baseUrl + 'admin/website/media/list?' + params.toString(), {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await res.json();
            if (!data.items || data.items.length === 0) {
                grid.innerHTML = '<div class="col-12 text-center py-5 text-muted small">Tidak ada aset gambar yang cocok.</div>';
                return;
            }
            grid.innerHTML = data.items.map(item => {
                const dim = (item.width && item.height) ? `${item.width}×${item.height}` : (item.file_ext || '').toUpperCase();
                return `
                <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                    <div class="border rounded-2 bg-white h-100 overflow-hidden shadow-sm mp-card"
                         style="cursor:pointer;transition:all .15s ease;"
                         data-path="${escapeAttr(item.file_path)}"
                         data-url="${escapeAttr(item.url)}"
                         data-alt="${escapeAttr(item.alt_text || '')}">
                        <div class="bg-light d-flex align-items-center justify-content-center p-1" style="height:115px;">
                            <img src="${escapeAttr(item.url)}" alt="${escapeAttr(item.alt_text || item.file_name)}" style="max-height:105px;max-width:100%;object-fit:contain;" loading="lazy">
                        </div>
                        <div class="p-2 border-top">
                            <div class="small fw-semibold text-truncate" style="font-size:0.73rem;" title="${escapeAttr(item.file_name)}">${escapeHtml(item.file_name)}</div>
                            <div class="d-flex justify-content-between text-muted" style="font-size:0.65rem;">
                                <span>${escapeHtml(dim)}</span>
                                <span>${escapeHtml(item.size_human || '')}</span>
                            </div>
                        </div>
                    </div>
                </div>`;
            }).join('');

            grid.querySelectorAll('.mp-card').forEach(card => {
                card.addEventListener('click', function () {
                    const selected = {
                        path: this.getAttribute('data-path'),
                        url: this.getAttribute('data-url'),
                        alt: this.getAttribute('data-alt')
                    };
                    if (typeof activeCallback === 'function') {
                        activeCallback(selected);
                    }
                    if (modalInstance) modalInstance.hide();
                });
            });
        } catch (err) {
            grid.innerHTML = '<div class="col-12 text-center py-4 text-danger small">Gagal memuat Media Library.</div>';
        }
    }

    function escapeHtml(s) {
        return String(s || '').replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));
    }
    function escapeAttr(s) { return escapeHtml(s); }

    document.addEventListener('DOMContentLoaded', function () {
        const sIn = document.getElementById('mpSearchInput');
        const fSel = document.getElementById('mpFolderSelect');
        const tSel = document.getElementById('mpTypeSelect');
        const upIn = document.getElementById('mpUploadInput');

        let timer = null;
        if (sIn) sIn.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(loadItems, 250); });
        if (fSel) fSel.addEventListener('change', loadItems);
        if (tSel) tSel.addEventListener('change', loadItems);

        if (upIn) {
            upIn.addEventListener('change', async function () {
                if (!this.files || this.files.length === 0) return;
                const statusEl = document.getElementById('mpUploadStatus');
                statusEl.className = 'alert alert-info py-2 px-3 small';
                statusEl.textContent = 'Mengunggah & mengoptimasi gambar ke WebP...';

                const fd = new FormData();
                fd.append(csrfName, window.LP_CSRF_HASH || csrfHash);
                fd.append('folder', (fSel && fSel.value) ? fSel.value : 'media');
                Array.from(this.files).forEach(f => fd.append('files[]', f));

                try {
                    const res = await fetch(baseUrl + 'admin/website/media/upload', {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: fd
                    });
                    const data = await res.json();
                    if (data.csrf_hash) {
                        csrfHash = data.csrf_hash;
                        window.LP_CSRF_HASH = data.csrf_hash;
                    }
                    if (data.success) {
                        statusEl.className = 'alert alert-success py-2 px-3 small';
                        statusEl.textContent = data.message;
                        await loadItems();
                    } else {
                        statusEl.className = 'alert alert-danger py-2 px-3 small';
                        statusEl.textContent = data.message || 'Gagal mengunggah gambar.';
                    }
                } catch (e) {
                    statusEl.className = 'alert alert-danger py-2 px-3 small';
                    statusEl.textContent = 'Kesalahan jaringan saat mengunggah gambar.';
                }
                this.value = '';
            });
        }

        // Bind declarative buttons [data-media-target="#inputId"]
        document.body.addEventListener('click', function (e) {
            const trigger = e.target.closest('[data-media-target]');
            if (!trigger) return;
            e.preventDefault();
            const selector = trigger.getAttribute('data-media-target');
            const previewSelector = trigger.getAttribute('data-media-preview');
            const targetInput = document.querySelector(selector);
            if (!targetInput) return;

            window.LPMediaPicker.open(function (picked) {
                targetInput.value = picked.path;
                targetInput.dispatchEvent(new Event('input', { bubbles: true }));
                targetInput.dispatchEvent(new Event('change', { bubbles: true }));
                if (previewSelector) {
                    const prevImg = document.querySelector(previewSelector);
                    if (prevImg) prevImg.src = picked.url;
                }
            });
        });
    });

    return {
        open: function (cb) {
            activeCallback = cb;
            const m = ensureModal();
            if (m) {
                loadItems();
                m.show();
            }
        }
    };
})();
</script>
