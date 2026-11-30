/**
 * L'ESSENCE — Visual Three-Pane Landing Page Builder Engine
 * Supports 11 dedicated section inspectors, drag-and-drop ordering, Media Picker integration,
 * responsive viewport/zoom controls, isolated live preview staging, Save Draft, Publish, Unpublish, and Revision Restore.
 */
(function () {
    const boot = window.LP_BUILDER_BOOT || {};
    const baseUrl = boot.baseUrl || '/';
    const catalog = boot.catalog || {};
    const lookup = boot.lookup || { categories: [], brands: [], products: [], testimonials: [], articles: [] };

    let sections = Array.isArray(boot.sections) ? JSON.parse(JSON.stringify(boot.sections)) : [];
    let selectedIndex = 0;
    let activeTab = 'content';
    let previewTimer = null;

    if (boot.focusKey) {
        const foundIdx = sections.findIndex(s => s.section_key === boot.focusKey);
        if (foundIdx >= 0) selectedIndex = foundIdx;
    }

    const elList = document.getElementById('lpbSectionList');
    const elInspector = document.getElementById('lpbInspectorBody');
    const elSecName = document.getElementById('lpbActiveSectionName');
    const elTypeBadge = document.getElementById('lpbActiveTypeBadge');
    const elFrame = document.getElementById('lpbPreviewFrame');
    const elStage = document.getElementById('lpbIframeStage');
    const elSpinner = document.getElementById('lpbPreviewSpinner');
    const elDirty = document.getElementById('lpbDirtyBadge');
    const elStatus = document.getElementById('lpbStatusBadge');

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));
    }

    function clone(obj) {
        return JSON.parse(JSON.stringify(obj));
    }

    function markDirty(isDirty) {
        if (!elDirty) return;
        elDirty.classList.toggle('d-none', !isDirty);
    }

    async function apiPost(path, bodyObj) {
        const headers = {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': window.LP_CSRF_HASH || ''
        };
        const res = await fetch(baseUrl + path, {
            method: 'POST',
            headers,
            body: JSON.stringify(bodyObj || {})
        });
        const data = await res.json();
        if (data && data.csrf_hash) {
            window.LP_CSRF_HASH = data.csrf_hash;
        }
        return data;
    }

    // Debounced Live Preview Sync (never touches public homepage!)
    function schedulePreviewSync() {
        markDirty(true);
        clearTimeout(previewTimer);
        previewTimer = setTimeout(async () => {
            if (elSpinner) elSpinner.classList.remove('d-none');
            try {
                await apiPost('admin/website/builder/stage-preview', { sections });
                reloadPreviewFrame();
            } catch (e) {
                console.error('Preview sync error:', e);
                if (elSpinner) elSpinner.classList.add('d-none');
            }
        }, 380);
    }

    function reloadPreviewFrame() {
        if (!elFrame) return;
        const win = elFrame.contentWindow;
        let lastScroll = 0;
        try { lastScroll = win ? win.scrollY : 0; } catch (e) {}

        elFrame.onload = function () {
            if (elSpinner) elSpinner.classList.add('d-none');
            try {
                if (elFrame.contentWindow && lastScroll > 0) {
                    elFrame.contentWindow.scrollTo(0, lastScroll);
                }
                const cur = sections[selectedIndex];
                if (cur && elFrame.contentWindow) {
                    elFrame.contentWindow.postMessage({ type: 'LP_HIGHLIGHT_SECTION', sectionKey: cur.section_key }, '*');
                }
            } catch (e) {}
        };
        elFrame.src = baseUrl + 'admin/website/preview?mode=draft&t=' + Date.now();
    }

    // =========================================================================
    // LEFT SIDEBAR — SECTION MANAGER RENDERING & DRAG-DROP
    // =========================================================================
    function renderSectionList() {
        if (!elList) return;
        if (sections.length === 0) {
            elList.innerHTML = '<div class="text-center text-muted small py-4 border rounded bg-light">Belum ada section. Klik "+ Section" di atas.</div>';
            return;
        }

        elList.innerHTML = sections.map((sec, idx) => {
            const meta = catalog[sec.section_type] || { label: sec.section_type, icon: 'bi-square' };
            const activeCls = idx === selectedIndex ? 'active' : '';
            const visCls = Number(sec.is_active) === 1 ? '' : 'is-inactive';
            const eyeIcon = Number(sec.is_active) === 1 ? 'bi-eye' : 'bi-eye-slash';

            return `
            <div class="lpb-sec-item ${activeCls} ${visCls}" data-idx="${idx}">
                <span class="lpb-drag-handle" title="Geser untuk mengubah urutan"><i class="bi bi-grip-vertical"></i></span>
                <span class="lpb-sec-icon"><i class="bi ${esc(meta.icon)}"></i></span>
                <div class="overflow-hidden flex-grow-1">
                    <div class="lpb-sec-title text-truncate">${esc(sec.section_name)}</div>
                    <div class="lpb-sec-type text-truncate">${esc(meta.label)}</div>
                </div>
                <div class="lpb-sec-actions">
                    <button type="button" class="lpb-icon-btn" data-act="toggle" data-idx="${idx}" title="Aktif / Nonaktif"><i class="bi ${eyeIcon}"></i></button>
                    <button type="button" class="lpb-icon-btn" data-act="dup" data-idx="${idx}" title="Duplikasi Section"><i class="bi bi-copy"></i></button>
                    <button type="button" class="lpb-icon-btn danger" data-act="del" data-idx="${idx}" title="Hapus Section"><i class="bi bi-trash"></i></button>
                </div>
            </div>`;
        }).join('');
    }

    if (elList && window.Sortable) {
        new Sortable(elList, {
            handle: '.lpb-drag-handle',
            animation: 160,
            onEnd: function (evt) {
                if (evt.oldIndex === evt.newIndex) return;
                const moved = sections.splice(evt.oldIndex, 1)[0];
                sections.splice(evt.newIndex, 0, moved);
                sections.forEach((s, i) => s.sort_order = i + 1);
                selectedIndex = evt.newIndex;
                renderSectionList();
                renderInspector();
                schedulePreviewSync();
            }
        });
    }

    elList?.addEventListener('click', function (e) {
        const actBtn = e.target.closest('[data-act]');
        if (actBtn) {
            e.stopPropagation();
            const act = actBtn.getAttribute('data-act');
            const idx = parseInt(actBtn.getAttribute('data-idx'), 10);
            if (act === 'toggle') {
                sections[idx].is_active = Number(sections[idx].is_active) === 1 ? 0 : 1;
                renderSectionList();
                schedulePreviewSync();
            } else if (act === 'dup') {
                const copy = clone(sections[idx]);
                copy.id = 0;
                copy.section_name = copy.section_name + ' (Copy)';
                copy.section_key = copy.section_type + '_' + Math.random().toString(36).slice(2, 8);
                sections.splice(idx + 1, 0, copy);
                selectedIndex = idx + 1;
                renderSectionList();
                renderInspector();
                schedulePreviewSync();
            } else if (act === 'del') {
                if (confirm('Hapus section "' + sections[idx].section_name + '" dari landing page?')) {
                    sections.splice(idx, 1);
                    if (selectedIndex >= sections.length) selectedIndex = Math.max(0, sections.length - 1);
                    renderSectionList();
                    renderInspector();
                    schedulePreviewSync();
                }
            }
            return;
        }

        const item = e.target.closest('.lpb-sec-item');
        if (item) {
            selectedIndex = parseInt(item.getAttribute('data-idx'), 10);
            renderSectionList();
            renderInspector();
            const cur = sections[selectedIndex];
            if (cur && elFrame && elFrame.contentWindow) {
                elFrame.contentWindow.postMessage({ type: 'LP_HIGHLIGHT_SECTION', sectionKey: cur.section_key }, '*');
            }
        }
    });

    // Listen for clicks from inside the Live Preview iframe
    window.addEventListener('message', function (ev) {
        const msg = ev.data || {};
        if (msg.type === 'LP_SECTION_SELECTED' && msg.sectionKey) {
            const idx = sections.findIndex(s => s.section_key === msg.sectionKey);
            if (idx >= 0) {
                selectedIndex = idx;
                renderSectionList();
                renderInspector();
            }
        }
    });

    // =========================================================================
    // FIELD HELPERS FOR BESPOKE SECTION INSPECTORS
    // =========================================================================
    function fText(key, label, val, placeholder = '') {
        return `<div class="lpb-field">
            <label>${esc(label)}</label>
            <input type="text" class="form-control form-control-sm" data-cfg="${esc(key)}" value="${esc(val)}" placeholder="${esc(placeholder)}">
        </div>`;
    }

    function fTextarea(key, label, val, rows = 3) {
        return `<div class="lpb-field">
            <label>${esc(label)}</label>
            <textarea rows="${rows}" class="form-control form-control-sm" data-cfg="${esc(key)}">${esc(val)}</textarea>
        </div>`;
    }

    function fNumber(key, label, val, min = 0, max = 200) {
        return `<div class="lpb-field">
            <label>${esc(label)}</label>
            <input type="number" min="${min}" max="${max}" class="form-control form-control-sm" data-cfg="${esc(key)}" data-type="int" value="${Number(val ?? 0)}">
        </div>`;
    }

    function fSelect(key, label, val, options) {
        const opts = Object.entries(options).map(([k, v]) => `<option value="${esc(k)}" ${String(val) === String(k) ? 'selected' : ''}>${esc(v)}</option>`).join('');
        return `<div class="lpb-field">
            <label>${esc(label)}</label>
            <select class="form-select form-select-sm" data-cfg="${esc(key)}">${opts}</select>
        </div>`;
    }

    function fColor(key, label, val) {
        const hex = /^#[0-9A-Fa-f]{6}$/.test(val || '') ? val : '#151515';
        return `<div class="lpb-field">
            <label>${esc(label)}</label>
            <div class="input-group input-group-sm">
                <input type="color" class="form-control form-control-color" style="max-width:38px;" value="${esc(hex)}"
                       oninput="this.nextElementSibling.value=this.value.toUpperCase();this.nextElementSibling.dispatchEvent(new Event('input',{bubbles:true}));">
                <input type="text" class="form-control font-monospace" data-cfg="${esc(key)}" value="${esc(val || hex)}">
            </div>
        </div>`;
    }

    function fMedia(key, label, val) {
        const inputId = 'lpb_media_' + key + '_' + selectedIndex;
        return `<div class="lpb-field">
            <label>${esc(label)}</label>
            <div class="input-group input-group-sm">
                <input type="text" id="${inputId}" class="form-control" data-cfg="${esc(key)}" value="${esc(val || '')}" placeholder="uploads/...">
                <button type="button" class="btn btn-outline-dark" data-media-target="#${inputId}" title="Pilih dari Media Library"><i class="bi bi-images"></i></button>
            </div>
        </div>`;
    }

    function fSwitch(key, label, checked) {
        const id = 'lpb_sw_' + key + '_' + selectedIndex;
        return `<div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" id="${id}" data-cfg="${esc(key)}" data-type="bool" ${Number(checked) === 1 ? 'checked' : ''}>
            <label class="form-check-label small fw-medium" for="${id}">${esc(label)}</label>
        </div>`;
    }

    function fMultiCheck(key, label, selectedArr, list, labelField = 'name') {
        const sel = Array.isArray(selectedArr) ? selectedArr.map(Number) : [];
        const items = list.map(it => {
            const chk = sel.includes(Number(it.id)) ? 'checked' : '';
            return `<div class="form-check small">
                <input class="form-check-input" type="checkbox" value="${Number(it.id)}" data-cfg-arr="${esc(key)}" id="chk_${key}_${it.id}" ${chk}>
                <label class="form-check-label" for="chk_${key}_${it.id}">${esc(it[labelField])}</label>
            </div>`;
        }).join('');
        return `<div class="lpb-field">
            <label>${esc(label)} <span class="text-muted fw-normal">(kosongkan = tampilkan semua aktif)</span></label>
            <div class="lpb-check-list">${items || '<div class="text-muted small">Tidak ada data.</div>'}</div>
        </div>`;
    }

    // =========================================================================
    // RIGHT SIDEBAR — 11 CONTEXTUAL SECTION EDITORS
    // =========================================================================
    function buildContentTab(sec) {
        const t = sec.section_type;
        const c = sec.config || {};

        switch (t) {
            case 'hero_banner':
                return (
                    fText('subtitle', 'Eyebrow / Subtitle', c.subtitle) +
                    fText('heading', 'Main Heading', c.heading) +
                    fTextarea('description', 'Deskripsi Singkat', c.description, 3) +
                    fMedia('desktop_image', 'Background / Desktop Image', c.desktop_image) +
                    fMedia('mobile_image', 'Mobile Image (Opsional — Khusus Layar HP)', c.mobile_image) +
                    fMedia('product_image', 'Product Image (Untuk Split Layout)', c.product_image) +
                    fText('cta_text', 'Tombol Utama (CTA Text)', c.cta_text) +
                    fText('cta_url', 'Tombol Utama (CTA URL)', c.cta_url) +
                    fText('secondary_cta_text', 'Tombol Kedua (Secondary CTA)', c.secondary_cta_text) +
                    fText('secondary_cta_url', 'URL Tombol Kedua', c.secondary_cta_url) +
                    fSwitch('sync_hero_banners', 'Sertakan Slide Tambahan dari Modul Hero & Banner', c.sync_hero_banners)
                );

            case 'brand_introduction':
                return (
                    fText('small_heading', 'Small Heading (Eyebrow)', c.small_heading) +
                    fText('main_heading', 'Main Heading', c.main_heading) +
                    fTextarea('description', 'Deskripsi Filosofi Brand', c.description, 4) +
                    fMedia('image', 'Gambar Editorial Brand', c.image) +
                    fText('cta_text', 'Teks Tombol CTA', c.cta_text) +
                    fText('cta_url', 'Link Tujuan CTA', c.cta_url) +
                    fSwitch('show_assurance_strip', 'Tampilkan Strip 4 Pilar Keaslian di Atas Section', c.show_assurance_strip)
                );

            case 'featured_categories':
                return (
                    fText('subtitle', 'Subtitle / Eyebrow', c.subtitle) +
                    fText('title', 'Judul Section', c.title) +
                    fText('description', 'Deskripsi Opsional', c.description) +
                    fMultiCheck('category_ids', 'Pilih Kategori Parfum', c.category_ids, lookup.categories) +
                    fNumber('limit', 'Jumlah Maksimal Kategori', c.limit, 1, 12) +
                    fSelect('sort_by', 'Urutan Kategori', c.sort_by, { sort_order: 'Urutan Default Toko', name_asc: 'Nama A – Z', newest: 'Terbaru' }) +
                    fText('cta_text', 'Teks Link Kanan Atas', c.cta_text) +
                    fText('cta_url', 'URL Link Kanan Atas', c.cta_url)
                );

            case 'product_collection': {
                const catOpts = { 0: '— Pilih Kategori —' };
                lookup.categories.forEach(ct => catOpts[ct.id] = ct.name);
                const brOpts = { 0: '— Pilih Brand —' };
                lookup.brands.forEach(br => brOpts[br.id] = br.name);

                let sourceExtra = '';
                if (c.product_source === 'category') {
                    sourceExtra = fSelect('category_id', 'Filter Kategori Spesifik', c.category_id, catOpts);
                } else if (c.product_source === 'brand') {
                    sourceExtra = fSelect('brand_id', 'Filter Brand Spesifik', c.brand_id, brOpts);
                } else if (c.product_source === 'manual') {
                    sourceExtra = fMultiCheck('product_ids', 'Pilih Parfum Secara Manual', c.product_ids, lookup.products);
                }

                return (
                    fText('subtitle', 'Subtitle / Eyebrow', c.subtitle) +
                    fText('title', 'Judul Koleksi Produk', c.title) +
                    fText('description', 'Deskripsi Opsional', c.description) +
                    fSelect('product_source', 'Sumber Koleksi Produk', c.product_source, {
                        featured: 'Signature / Featured Products',
                        bestsellers: 'Best Sellers (Terlaris)',
                        newest: 'New Arrivals (Terbaru)',
                        exclusive: 'Exclusive Extrait Collection',
                        discounted: 'Discount Products (Sedang Promo)',
                        recommended: 'Recommended Products',
                        category: 'Berdasarkan Kategori Tertentu',
                        brand: 'Berdasarkan Brand Tertentu',
                        manual: 'Pilihan Produk Manual (Custom)'
                    }) +
                    sourceExtra +
                    fNumber('limit', 'Jumlah Produk Ditampilkan', c.limit, 2, 16) +
                    fSelect('sort_by', 'Sorting Produk', c.sort_by, {
                        default: 'Otomatis Sesuai Sumber',
                        newest: 'Terbaru',
                        bestseller: 'Terlaris',
                        price_asc: 'Harga Terendah',
                        price_desc: 'Harga Tertinggi',
                        rating: 'Rating Tertinggi'
                    }) +
                    '<hr class="my-2">' +
                    fSwitch('show_price', 'Tampilkan Harga Parfum', c.show_price) +
                    fSwitch('show_rating', 'Tampilkan Rating Bintang', c.show_rating) +
                    fSwitch('show_discount', 'Tampilkan Badge Diskon', c.show_discount) +
                    fSwitch('show_wishlist', 'Tampilkan Tombol Wishlist', c.show_wishlist) +
                    fSwitch('show_add_to_cart', 'Tampilkan Tombol + Keranjang', c.show_add_to_cart) +
                    '<hr class="my-2">' +
                    fText('cta_text', 'Teks Tombol CTA Semua', c.cta_text) +
                    fText('cta_url', 'URL Tombol CTA', c.cta_url)
                );
            }

            case 'promotional_banner':
                return (
                    fText('subtitle', 'Subtitle Kampanye', c.subtitle) +
                    fText('heading', 'Heading Promo', c.heading) +
                    fTextarea('description', 'Deskripsi Penawaran', c.description, 3) +
                    fMedia('desktop_image', 'Gambar Banner Desktop', c.desktop_image) +
                    fMedia('mobile_image', 'Gambar Banner Mobile (Opsional)', c.mobile_image) +
                    fText('cta_text', 'Teks Tombol CTA', c.cta_text) +
                    fText('cta_url', 'URL Tombol CTA', c.cta_url) +
                    fText('secondary_cta_text', 'Tombol Kedua (Opsional)', c.secondary_cta_text) +
                    fText('secondary_cta_url', 'URL Tombol Kedua', c.secondary_cta_url) +
                    fText('start_date', 'Mulai Tayang (YYYY-MM-DD HH:MM, opsional)', c.start_date, '2026-01-01 00:00') +
                    fText('end_date', 'Selesai Tayang (YYYY-MM-DD HH:MM, opsional)', c.end_date, '2027-12-31 23:59')
                );

            case 'brand_collection':
                return (
                    fText('subtitle', 'Subtitle / Eyebrow', c.subtitle) +
                    fText('title', 'Judul Section Brand', c.title) +
                    fMultiCheck('brand_ids', 'Pilih Brand Tertentu', c.brand_ids, lookup.brands) +
                    fNumber('limit', 'Jumlah Maksimal Brand', c.limit, 2, 16) +
                    fSwitch('show_logo', 'Tampilkan Logo Brand', c.show_logo) +
                    fSwitch('show_origin', 'Tampilkan Negara Asal Maison', c.show_origin) +
                    fText('cta_text', 'Teks Tombol Direktori', c.cta_text) +
                    fText('cta_url', 'URL Direktori', c.cta_url)
                );

            case 'fragrance_notes': {
                const notes = Array.isArray(c.notes) ? c.notes : [];
                const prodOptions = `<option value="0">— Tanpa Produk Spesifik —</option>` +
                    lookup.products.map(p => `<option value="${p.id}">${esc(p.name)}</option>`).join('');

                const notesHtml = notes.map((nt, nIdx) => {
                    const mId = `nt_img_${selectedIndex}_${nIdx}`;
                    return `<div class="lpb-repeater-card">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="small">#${nIdx + 1} ${esc(nt.name || 'Aroma')}</strong>
                            <button type="button" class="btn btn-sm btn-link text-danger p-0" data-del-note="${nIdx}"><i class="bi bi-trash"></i></button>
                        </div>
                        <div class="row g-1 mb-1">
                            <div class="col-6"><input type="text" class="form-control form-control-sm" placeholder="Nama (mis. Oud)" value="${esc(nt.name)}" data-note="${nIdx}" data-nf="name"></div>
                            <div class="col-6"><input type="text" class="form-control form-control-sm" placeholder="Karakter" value="${esc(nt.family)}" data-note="${nIdx}" data-nf="family"></div>
                        </div>
                        <input type="text" class="form-control form-control-sm mb-1" placeholder="Deskripsi singkat aroma..." value="${esc(nt.description)}" data-note="${nIdx}" data-nf="description">
                        <div class="input-group input-group-sm mb-1">
                            <input type="text" id="${mId}" class="form-control" placeholder="Gambar aroma" value="${esc(nt.image)}" data-note="${nIdx}" data-nf="image">
                            <button type="button" class="btn btn-outline-dark" data-media-target="#${mId}"><i class="bi bi-images"></i></button>
                        </div>
                        <div class="row g-1">
                            <div class="col-5"><input type="text" class="form-control form-control-sm" placeholder="Filter notes" value="${esc(nt.query || nt.name)}" data-note="${nIdx}" data-nf="query"></div>
                            <div class="col-7">
                                <select class="form-select form-select-sm" data-note="${nIdx}" data-nf="product_id">
                                    ${prodOptions.replace(`value="${Number(nt.product_id || 0)}"`, `value="${Number(nt.product_id || 0)}" selected`)}
                                </select>
                            </div>
                        </div>
                    </div>`;
                }).join('');

                return (
                    fText('subtitle', 'Subtitle / Eyebrow', c.subtitle) +
                    fText('title', 'Judul Fragrance Notes', c.title) +
                    fTextarea('description', 'Deskripsi Pengantar', c.description, 2) +
                    `<div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="small fw-bold mb-0">Daftar Karakter Aroma (${notes.length})</label>
                        <button type="button" class="btn btn-xs btn-adm-primary btn-sm py-0 px-2" id="lpbBtnAddNote"><i class="bi bi-plus"></i> Tambah Aroma</button>
                    </div>` +
                    notesHtml
                );
            }

            case 'testimonials':
                return (
                    fText('subtitle', 'Subtitle / Eyebrow', c.subtitle) +
                    fText('title', 'Judul Section Testimoni', c.title) +
                    fMultiCheck('testimonial_ids', 'Pilih Testimoni Pelanggan', c.testimonial_ids, lookup.testimonials, 'customer_name') +
                    fNumber('limit', 'Jumlah Maksimal Testimoni', c.limit, 1, 9) +
                    fSwitch('show_rating', 'Tampilkan Bintang Rating', c.show_rating) +
                    fSwitch('show_product', 'Tampilkan Nama Parfum yang Dibeli', c.show_product) +
                    `<div class="small mt-2"><a href="${baseUrl}admin/menus" target="_blank"><i class="bi bi-box-arrow-up-right me-1"></i>Kelola isi database Testimoni</a></div>`
                );

            case 'journal':
                return (
                    fText('subtitle', 'Subtitle / Eyebrow', c.subtitle) +
                    fText('title', 'Judul Section Jurnal', c.title) +
                    fMultiCheck('article_ids', 'Pilih Artikel Tertentu', c.article_ids, lookup.articles, 'title') +
                    fNumber('limit', 'Jumlah Artikel Ditampilkan', c.limit, 2, 8) +
                    fText('cta_text', 'Teks Link Semua Artikel', c.cta_text) +
                    fText('cta_url', 'URL Jurnal', c.cta_url) +
                    `<div class="small mt-2"><a href="${baseUrl}admin/pages?type=article" target="_blank"><i class="bi bi-box-arrow-up-right me-1"></i>Tulis / Edit Artikel Jurnal</a></div>`
                );

            case 'newsletter':
                return (
                    fText('eyebrow', 'Eyebrow', c.eyebrow) +
                    fText('heading', 'Heading Newsletter', c.heading) +
                    fTextarea('description', 'Deskripsi Ajakan Berlangganan', c.description, 3) +
                    fText('placeholder_text', 'Placeholder Input Email', c.placeholder_text) +
                    fText('button_text', 'Teks Tombol Submit', c.button_text) +
                    fText('success_message', 'Pesan Sukses Setelah Subscribe', c.success_message) +
                    fMedia('background_image', 'Background Image (Opsional)', c.background_image)
                );

            case 'custom_content': {
                const cols = Array.isArray(c.columns_items) ? c.columns_items : [];
                const colsHtml = cols.map((ci, cIdx) => `
                    <div class="lpb-repeater-card">
                        <div class="d-flex justify-content-between mb-1">
                            <strong class="small">Kolom #${cIdx + 1}</strong>
                            <button type="button" class="btn btn-sm btn-link text-danger p-0" data-del-col="${cIdx}"><i class="bi bi-trash"></i></button>
                        </div>
                        <div class="row g-1 mb-1">
                            <div class="col-5"><input type="text" class="form-control form-control-sm" placeholder="bi-stars" value="${esc(ci.icon)}" data-col-it="${cIdx}" data-cf="icon"></div>
                            <div class="col-7"><input type="text" class="form-control form-control-sm" placeholder="Judul" value="${esc(ci.title)}" data-col-it="${cIdx}" data-cf="title"></div>
                        </div>
                        <input type="text" class="form-control form-control-sm" placeholder="Keterangan singkat..." value="${esc(ci.text)}" data-col-it="${cIdx}" data-cf="text">
                    </div>`).join('');

                return (
                    fText('eyebrow', 'Eyebrow', c.eyebrow) +
                    fText('heading', 'Heading Konten', c.heading) +
                    fTextarea('rich_text', 'Rich HTML Aman (<p>, <strong>, <em>, <ul>, <li>, <a>)', c.rich_text, 4) +
                    fMedia('image', 'Gambar Pendamping (Opsional)', c.image) +
                    fText('video_url', 'Embed Video Resmi (YouTube / Vimeo URL)', c.video_url, 'https://www.youtube.com/watch?v=...') +
                    fText('button_text', 'Teks Tombol CTA', c.button_text) +
                    fText('button_url', 'URL Tombol CTA', c.button_url) +
                    '<hr class="my-2">' +
                    `<div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="small fw-bold mb-0">Kartu Fitur Multi-Kolom (${cols.length})</label>
                        <button type="button" class="btn btn-xs btn-adm-primary btn-sm py-0 px-2" id="lpbBtnAddColItem"><i class="bi bi-plus"></i> Tambah</button>
                    </div>` +
                    colsHtml
                );
            }
        }
        return '';
    }

    function buildStyleTab(sec) {
        const t = sec.section_type;
        const c = sec.config || {};
        let html = '';

        if (t === 'hero_banner') {
            html += fSelect('layout', 'Tata Letak Hero (Layout)', c.layout, {
                editorial: 'Editorial Full Image + Overlay',
                full_background: 'Full Background Classic',
                centered: 'Centered Content',
                split_right: 'Split Layout — Image Right, Text Left',
                split_left: 'Split Layout — Image Left, Text Right'
            });
            html += fSelect('section_height', 'Tinggi Hero Section', c.section_height, {
                compact: 'Compact (430px)',
                medium: 'Medium Editorial (560px)',
                large: 'Large Grand (680px)',
                fullscreen: 'Fullscreen (82vh)'
            });
            html += fSelect('content_width', 'Lebar Area Teks', c.content_width, {
                narrow: 'Narrow (Fokus)',
                standard: 'Standard',
                wide: 'Wide'
            });
            html += fSelect('text_alignment', 'Perataan Teks Desktop', c.text_alignment, { left: 'Kiri', center: 'Tengah', right: 'Kanan' });
            html += fSelect('image_position', 'Fokus Posisi Gambar', c.image_position, { center: 'Tengah', left: 'Kiri', right: 'Kanan' });
            html += fColor('overlay_color', 'Warna Overlay Gambar', c.overlay_color);
            html += fNumber('overlay_opacity', 'Kepekatan Overlay (0 - 100%)', c.overlay_opacity, 0, 100);
            html += fSelect('animation_style', 'Gaya Animasi Masuk', c.animation_style, { fade_up: 'Smooth Fade', none: 'Tanpa Animasi' });
        } else if (t === 'brand_introduction') {
            html += fSelect('image_position', 'Posisi Gambar', c.image_position, {
                left: 'Gambar di Kiri, Teks di Kanan',
                right: 'Gambar di Kanan, Teks di Kiri',
                top: 'Gambar di Atas',
                none: 'Tanpa Gambar (Editorial Text)'
            });
            html += fSelect('alignment', 'Perataan Teks', c.alignment, { left: 'Rata Kiri', center: 'Rata Tengah' });
        } else if (t === 'featured_categories') {
            html += fSelect('card_style', 'Gaya Kartu Kategori', c.card_style, {
                overlay_luxury: 'Overlay Luxury (Teks di Atas Gambar)',
                minimal_below: 'Minimalist (Teks di Bawah Gambar)',
                bordered_editorial: 'Bordered Editorial Frame'
            });
            html += fSelect('image_ratio', 'Rasio Gambar Kategori', c.image_ratio, {
                '3:4': '3:4 Portrait',
                '4:5': '4:5 Studio',
                '1:1': '1:1 Square',
                '16:10': '16:10 Landscape'
            });
        } else if (t === 'product_collection') {
            html += fSelect('card_style', 'Gaya Kartu Produk', c.card_style, {
                atelier_standard: 'Atelier Signature Card',
                minimal_clean: 'Minimal Clean',
                bordered_card: 'Architectural Bordered'
            });
        } else if (t === 'promotional_banner') {
            html += fSelect('layout', 'Bentuk Layout Banner', c.layout, {
                boxed_split: 'Boxed Container',
                full_bleed: 'Full-Width Edge to Edge'
            });
            html += fSelect('image_position', 'Posisi Gambar', c.image_position, {
                right: 'Split — Gambar di Kanan',
                left: 'Split — Gambar di Kiri',
                background: 'Gambar Sebagai Latar Penuh'
            });
            html += fColor('overlay_color', 'Warna Overlay', c.overlay_color);
            html += fNumber('overlay_opacity', 'Kepekatan Overlay (%)', c.overlay_opacity, 0, 100);
        } else if (t === 'brand_collection') {
            html += fSelect('layout', 'Gaya Tampilan Brand', c.layout, {
                grid_cards: 'Grid Kartu Berbingkai',
                minimal_strip: 'Minimalist Logo Strip'
            });
        } else if (t === 'fragrance_notes') {
            html += fSelect('card_style', 'Bentuk Visual Aroma', c.card_style, {
                luxury_tile: 'Luxury Portrait Tile',
                minimal_circle: 'Minimalist Medallion Circle',
                arch_editorial: 'French Arch Frame'
            });
        } else if (t === 'testimonials') {
            html += fSelect('layout', 'Layout Testimoni', c.layout, {
                grid_3: 'Grid 3 Kolom',
                grid_2: 'Grid 2 Kolom Lebar',
                editorial_highlight: 'Single Centered Highlight'
            });
        } else if (t === 'journal') {
            html += fSelect('layout', 'Layout Artikel Jurnal', c.layout, {
                grid_4: 'Grid 4 Kolom',
                grid_3: 'Grid 3 Kolom Editorial'
            });
        } else if (t === 'custom_content') {
            html += fSelect('image_position', 'Posisi Gambar', c.image_position, {
                right: 'Kanan',
                left: 'Kiri',
                top: 'Atas',
                none: 'Sembunyikan Gambar'
            });
            html += fSelect('alignment', 'Perataan Konten', c.alignment, { left: 'Kiri', center: 'Tengah' });
            html += fSelect('columns', 'Jumlah Kolom Kartu Fitur', c.columns, { 1: '1 Kolom', 2: '2 Kolom', 3: '3 Kolom', 4: '4 Kolom' });
        }

        html += '<hr class="my-2">';
        html += fColor('bg_color', 'Warna Background Section', c.bg_color || '#F8F6F2');
        html += fColor('text_color', 'Warna Teks Utama Section', c.text_color || '#151515');

        return html;
    }

    function buildResponsiveTab(sec) {
        const c = sec.config || {};
        let html = '<div class="small text-muted mb-3">Atur spasi, jumlah kolom per perangkat, dan visibilitas khusus layar Desktop, Tablet, serta Mobile.</div>';

        if ('columns_desktop' in c) {
            html += fSelect('columns_desktop', 'Jumlah Kolom Desktop', c.columns_desktop, { 2: '2 Kolom', 3: '3 Kolom', 4: '4 Kolom', 5: '5 Kolom', 6: '6 Kolom' });
        }
        if ('columns_tablet' in c) {
            html += fSelect('columns_tablet', 'Jumlah Kolom Tablet', c.columns_tablet, { 2: '2 Kolom', 3: '3 Kolom', 4: '4 Kolom' });
        }
        if ('columns_mobile' in c) {
            html += fSelect('columns_mobile', 'Jumlah Kolom Mobile (HP)', c.columns_mobile, { 1: '1 Kolom Penuh', 2: '2 Kolom Kompak' });
        }

        html += fNumber('padding_y_desktop', 'Spasi Atas/Bawah Desktop (px)', c.padding_y_desktop ?? 56, 0, 160);
        html += fNumber('padding_y_mobile', 'Spasi Atas/Bawah Mobile (px)', c.padding_y_mobile ?? 36, 0, 120);
        html += fSelect('mobile_alignment', 'Perataan Teks di Mobile', c.mobile_alignment || 'left', { left: 'Rata Kiri', center: 'Rata Tengah' });

        html += '<hr class="my-2"><div class="small fw-bold mb-2">Visibilitas Perangkat</div>';
        html += fSwitch('hide_desktop', 'Sembunyikan di Layar Desktop', c.hide_desktop);
        html += fSwitch('hide_tablet', 'Sembunyikan di Layar Tablet', c.hide_tablet);
        html += fSwitch('hide_mobile', 'Sembunyikan di Layar Mobile', c.hide_mobile);

        return html;
    }

    function renderInspector() {
        if (!elInspector) return;
        const sec = sections[selectedIndex];
        if (!sec) {
            elInspector.innerHTML = '<div class="text-center text-muted small py-5">Tidak ada section terpilih.</div>';
            return;
        }

        const meta = catalog[sec.section_type] || { label: sec.section_type };
        if (elTypeBadge) elTypeBadge.textContent = meta.label;
        if (elSecName) elSecName.value = sec.section_name || meta.label;

        if (activeTab === 'style') {
            elInspector.innerHTML = buildStyleTab(sec);
        } else if (activeTab === 'responsive') {
            elInspector.innerHTML = buildResponsiveTab(sec);
        } else {
            elInspector.innerHTML = buildContentTab(sec);
        }
    }

    // Bind Inspector Input Events
    elSecName?.addEventListener('input', function () {
        const sec = sections[selectedIndex];
        if (!sec) return;
        sec.section_name = this.value;
        renderSectionList();
        markDirty(true);
    });

    elInspector?.addEventListener('input', handleInspectorChange);
    elInspector?.addEventListener('change', handleInspectorChange);

    function handleInspectorChange(e) {
        const sec = sections[selectedIndex];
        if (!sec) return;
        const target = e.target;

        // Standard config key
        const cfgKey = target.getAttribute('data-cfg');
        if (cfgKey) {
            const dType = target.getAttribute('data-type');
            if (dType === 'bool') {
                sec.config[cfgKey] = target.checked ? 1 : 0;
            } else if (dType === 'int') {
                sec.config[cfgKey] = parseInt(target.value || '0', 10);
            } else {
                sec.config[cfgKey] = target.value;
            }
            if (cfgKey === 'product_source' && e.type === 'change') {
                renderInspector();
            }
            schedulePreviewSync();
            return;
        }

        // Multi-checkbox ID array
        const arrKey = target.getAttribute('data-cfg-arr');
        if (arrKey) {
            const checkedVals = Array.from(elInspector.querySelectorAll(`[data-cfg-arr="${arrKey}"]:checked`)).map(el => parseInt(el.value, 10));
            sec.config[arrKey] = checkedVals;
            schedulePreviewSync();
            return;
        }

        // Fragrance Notes repeater
        const noteIdx = target.getAttribute('data-note');
        const noteField = target.getAttribute('data-nf');
        if (noteIdx !== null && noteField) {
            const i = parseInt(noteIdx, 10);
            if (sec.config.notes && sec.config.notes[i]) {
                sec.config.notes[i][noteField] = noteField === 'product_id' ? parseInt(target.value || '0', 10) : target.value;
                schedulePreviewSync();
            }
            return;
        }

        // Custom Content columns repeater
        const colIdx = target.getAttribute('data-col-it');
        const colField = target.getAttribute('data-cf');
        if (colIdx !== null && colField) {
            const i = parseInt(colIdx, 10);
            if (sec.config.columns_items && sec.config.columns_items[i]) {
                sec.config.columns_items[i][colField] = target.value;
                schedulePreviewSync();
            }
        }
    }

    elInspector?.addEventListener('click', function (e) {
        const sec = sections[selectedIndex];
        if (!sec) return;

        if (e.target.closest('#lpbBtnAddNote')) {
            sec.config.notes = Array.isArray(sec.config.notes) ? sec.config.notes : [];
            sec.config.notes.push({ name: 'Vanilla', family: 'Warm Gourmand', description: 'Aroma Bourbon Vanilla lembut dan memikat.', image: 'uploads/products/vanille-orchidee.webp', query: 'Vanilla', product_id: 0 });
            renderInspector();
            schedulePreviewSync();
            return;
        }

        const delNote = e.target.closest('[data-del-note]');
        if (delNote) {
            const idx = parseInt(delNote.getAttribute('data-del-note'), 10);
            sec.config.notes.splice(idx, 1);
            renderInspector();
            schedulePreviewSync();
            return;
        }

        if (e.target.closest('#lpbBtnAddColItem')) {
            sec.config.columns_items = Array.isArray(sec.config.columns_items) ? sec.config.columns_items : [];
            sec.config.columns_items.push({ icon: 'bi-gem', title: 'Layanan Baru', text: 'Deskripsi keunggulan layanan butik.' });
            renderInspector();
            schedulePreviewSync();
            return;
        }

        const delCol = e.target.closest('[data-del-col]');
        if (delCol) {
            const idx = parseInt(delCol.getAttribute('data-del-col'), 10);
            sec.config.columns_items.splice(idx, 1);
            renderInspector();
            schedulePreviewSync();
        }
    });

    // Inspector Tabs
    document.querySelectorAll('.lpb-tab-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.lpb-tab-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            activeTab = this.getAttribute('data-tab') || 'content';
            renderInspector();
        });
    });

    // Reset Current Section to Default
    document.getElementById('lpbBtnResetSection')?.addEventListener('click', function () {
        const sec = sections[selectedIndex];
        if (!sec) return;
        const meta = catalog[sec.section_type];
        if (!meta || !confirm('Kembalikan konfigurasi section "' + sec.section_name + '" ke nilai default?')) return;
        sec.config = clone(meta.defaults);
        renderInspector();
        schedulePreviewSync();
    });

    // Add New Section Component
    document.querySelectorAll('.js-add-section-type').forEach(btn => {
        btn.addEventListener('click', function () {
            const sType = this.getAttribute('data-section-type');
            const meta = catalog[sType];
            if (!meta) return;
            const newSec = {
                id: 0,
                section_type: sType,
                section_name: meta.label,
                section_key: sType + '_' + Math.random().toString(36).slice(2, 8),
                config: clone(meta.defaults),
                sort_order: sections.length + 1,
                is_active: 1
            };
            sections.push(newSec);
            selectedIndex = sections.length - 1;
            renderSectionList();
            renderInspector();
            schedulePreviewSync();

            const modalEl = document.getElementById('lpbAddSectionModal');
            if (modalEl) bootstrap.Modal.getInstance(modalEl)?.hide();
        });
    });

    // =========================================================================
    // VIEWPORT SWITCHER, ZOOM & WORKFLOW ACTIONS (DRAFT / PUBLISH / RESTORE)
    // =========================================================================
    document.querySelectorAll('[data-viewport]').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('[data-viewport]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const vp = this.getAttribute('data-viewport');
            if (elStage) {
                elStage.classList.remove('viewport-desktop', 'viewport-tablet', 'viewport-mobile');
                elStage.classList.add('viewport-' + vp);
            }
        });
    });

    document.getElementById('lpbZoomSelect')?.addEventListener('change', function () {
        const z = parseFloat(this.value || '1');
        if (elStage) {
            elStage.style.transform = z < 1 ? `scale(${z})` : '';
            elStage.style.height = z < 1 ? `${Math.round(100 / z)}%` : '100%';
        }
    });

    document.getElementById('lpbBtnRefreshPreview')?.addEventListener('click', reloadPreviewFrame);

    // Save Draft
    document.getElementById('lpbBtnSaveDraft')?.addEventListener('click', async function () {
        this.disabled = true;
        try {
            const res = await apiPost('admin/website/builder/save-draft', { sections });
            if (res.success) {
                if (Array.isArray(res.sections)) sections = res.sections;
                markDirty(true);
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Draft tersimpan aman!', showConfirmButton: false, timer: 2200 });
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal Menyimpan Draft', text: res.message || '' });
            }
        } catch (e) {
            Swal.fire({ icon: 'error', title: 'Kesalahan Jaringan' });
        }
        this.disabled = false;
    });

    // Publish
    document.getElementById('lpbBtnPublish')?.addEventListener('click', async function () {
        const { value: note, isConfirmed } = await Swal.fire({
            title: 'Publikasikan Landing Page?',
            input: 'text',
            inputLabel: 'Catatan versi revisi (opsional)',
            inputPlaceholder: 'Misal: Pembaruan kampanye parfum musim ini',
            showCancelButton: true,
            confirmButtonText: 'Publish Sekarang',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#151515'
        });
        if (!isConfirmed) return;

        this.disabled = true;
        try {
            const res = await apiPost('admin/website/builder/publish', { sections, summary: note || '' });
            if (res.success) {
                if (Array.isArray(res.sections)) sections = res.sections;
                markDirty(false);
                if (elStatus) elStatus.textContent = 'Published v' + res.version;
                if (Array.isArray(res.revisions)) updateRevisionsTable(res.revisions);
                renderSectionList();
                reloadPreviewFrame();
                Swal.fire({ icon: 'success', title: 'Dipublikasikan!', text: res.message, timer: 2400, showConfirmButton: false });
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal Publikasi', text: res.message || '' });
            }
        } catch (e) {
            Swal.fire({ icon: 'error', title: 'Kesalahan Jaringan' });
        }
        this.disabled = false;
    });

    // Unpublish
    document.getElementById('lpbBtnUnpublish')?.addEventListener('click', async function () {
        if (!confirm('Sembunyikan section landing page publik sementara (Unpublish)?')) return;
        const res = await apiPost('admin/website/builder/unpublish', {});
        if (res.success) {
            if (elStatus) elStatus.textContent = 'Unpublished';
            Swal.fire({ toast: true, position: 'top-end', icon: 'info', title: res.message, showConfirmButton: false, timer: 2200 });
        }
    });

    // Revision Restore
    function updateRevisionsTable(revs) {
        const tbody = document.getElementById('lpbRevisionsTableBody');
        if (!tbody) return;
        tbody.innerHTML = revs.map(r => `
            <tr>
                <td class="ps-4 fw-bold">v${Number(r.version_number)}</td>
                <td>${esc(r.summary || '')}</td>
                <td>${esc(r.author_name || 'Admin')}</td>
                <td class="text-muted">${esc(r.created_at || '')}</td>
                <td class="text-end pe-4">
                    <button type="button" class="btn btn-sm btn-outline-dark py-0 px-2 js-restore-rev" data-rev-id="${Number(r.id)}">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Restore ke Draft
                    </button>
                </td>
            </tr>`).join('');
    }

    document.getElementById('lpbRevisionsTableBody')?.addEventListener('click', async function (e) {
        const btn = e.target.closest('.js-restore-rev');
        if (!btn) return;
        const revId = parseInt(btn.getAttribute('data-rev-id'), 10);
        if (!confirm('Muat ulang versi revisi ini ke Draft Editor?')) return;

        const res = await apiPost('admin/website/builder/restore/' + revId, { publish_now: 0 });
        if (res.success) {
            sections = res.sections || [];
            selectedIndex = 0;
            markDirty(true);
            renderSectionList();
            renderInspector();
            reloadPreviewFrame();
            bootstrap.Modal.getInstance(document.getElementById('lpbRevisionsModal'))?.hide();
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: res.message, showConfirmButton: false, timer: 2600 });
        } else {
            Swal.fire({ icon: 'error', title: 'Gagal Restore', text: res.message || '' });
        }
    });

    // Initial Boot Render
    renderSectionList();
    renderInspector();
})();
