/**
 * L'ESSENCE — HAUTE PARFUMERIE
 * Interactive Storefront Experience:
 * - Sticky Header Transition
 * - Live Search Autocomplete + Recent Search History
 * - Quick View Modal with Variant Sync & Skeleton Loading
 * - Slide-out Mini Cart Drawer + Cart/Wishlist Micro-Interactions
 * - Product Detail Variant & Gallery Switcher
 */
document.addEventListener('DOMContentLoaded', () => {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfHeaderMeta = document.querySelector('meta[name="csrf-header"]');
    const baseUrlMeta = document.querySelector('meta[name="base-url"]');

    const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';
    const csrfHeader = csrfHeaderMeta ? csrfHeaderMeta.getAttribute('content') : 'X-CSRF-TOKEN';
    const baseUrl = baseUrlMeta ? baseUrlMeta.getAttribute('content').replace(/\/$/, '') : '';

    const formatIDR = (num) => 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    const escHtml = (str) => {
        const div = document.createElement('div');
        div.textContent = str ?? '';
        return div.innerHTML;
    };

    // 1. Sticky Header Scroll Shadow
    const headerWrap = document.getElementById('lpHeaderWrap');
    if (headerWrap) {
        const onScroll = () => headerWrap.classList.toggle('is-scrolled', window.scrollY > 18);
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    // 2. Luxury Toast Helper
    const Toast = window.Swal ? Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2600,
        timerProgressBar: true,
        background: '#151515',
        color: '#F8F6F2',
        iconColor: '#C6A36B'
    }) : null;

    window.lpNotify = (icon, title) => {
        if (Toast) {
            Toast.fire({ icon, title });
        }
    };

    window.lpPost = async (endpoint, data = {}) => {
        const formBody = new URLSearchParams();
        Object.entries(data).forEach(([k, v]) => {
            if (v !== undefined && v !== null) formBody.append(k, v);
        });

        const res = await fetch(`${baseUrl}/${endpoint.replace(/^\//, '')}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                'X-Requested-With': 'XMLHttpRequest',
                [csrfHeader]: csrfToken
            },
            body: formBody.toString()
        });
        return res.json();
    };

    // 3. Mini Cart Drawer Refresh
    window.lpRefreshMiniCart = async (openDrawer = false) => {
        const container = document.getElementById('miniCartBody');
        if (!container) return;
        try {
            const res = await fetch(`${baseUrl}/cart/mini`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const json = await res.json();
            if (json.success) {
                container.innerHTML = json.html;
                document.querySelectorAll('.js-cart-count').forEach(el => {
                    el.textContent = json.cart_count;
                    el.classList.toggle('d-none', json.cart_count <= 0);
                });
                if (openDrawer && window.bootstrap) {
                    const drawerEl = document.getElementById('lpMiniCartDrawer');
                    if (drawerEl) bootstrap.Offcanvas.getOrCreateInstance(drawerEl).show();
                }
            }
        } catch (_) {}
    };

    // 4. Live Search Autocomplete + Recent Search History
    const searchInput = document.getElementById('lpGlobalSearchInput');
    const searchDropdown = document.getElementById('lpSearchDropdown');
    const RECENT_KEY = 'lp_recent_searches_v1';

    const getRecentSearches = () => {
        try { return JSON.parse(localStorage.getItem(RECENT_KEY) || '[]').slice(0, 5); }
        catch (_) { return []; }
    };

    const saveRecentSearch = (term) => {
        const clean = (term || '').trim();
        if (clean.length < 2) return;
        const list = [clean, ...getRecentSearches().filter(x => x.toLowerCase() !== clean.toLowerCase())].slice(0, 5);
        try { localStorage.setItem(RECENT_KEY, JSON.stringify(list)); } catch (_) {}
    };

    if (searchInput && searchDropdown) {
        let debounceTimer = null;

        const renderRecentAndPopular = () => {
            const recents = getRecentSearches();
            let html = '<div class="p-3">';
            if (recents.length > 0) {
                html += `<div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="lp-eyebrow" style="font-size:0.65rem;">Riwayat Pencarian</span>
                    <button type="button" class="btn btn-link btn-sm p-0 text-muted" id="btnClearRecentSearch" style="font-size:0.72rem;">Hapus</button>
                </div><div class="d-flex flex-wrap gap-1 mb-3">`;
                recents.forEach(r => {
                    html += `<a href="${baseUrl}/catalog?q=${encodeURIComponent(r)}" class="lp-chip">${escHtml(r)}</a>`;
                });
                html += '</div>';
            }
            html += `<div class="lp-eyebrow mb-2" style="font-size:0.65rem;">Notes & Pencarian Populer</div>
                <div class="d-flex flex-wrap gap-1">
                    <a href="${baseUrl}/catalog?notes=Oud" class="lp-chip">Oud</a>
                    <a href="${baseUrl}/catalog?notes=Rose" class="lp-chip">Rose de Mai</a>
                    <a href="${baseUrl}/catalog?notes=Sandalwood" class="lp-chip">Sandalwood</a>
                    <a href="${baseUrl}/catalog?notes=Bergamot" class="lp-chip">Bergamot</a>
                    <a href="${baseUrl}/catalog?concentration=Extrait+de+Parfum" class="lp-chip">Extrait de Parfum</a>
                </div></div>`;
            searchDropdown.innerHTML = html;
            searchDropdown.classList.add('show');
        };

        searchInput.addEventListener('focus', () => {
            if (searchInput.value.trim().length < 2) {
                renderRecentAndPopular();
            } else {
                searchDropdown.classList.add('show');
            }
        });

        searchInput.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            const q = searchInput.value.trim();
            if (q.length < 2) {
                renderRecentAndPopular();
                return;
            }
            searchDropdown.innerHTML = '<div class="p-3"><div class="lp-skeleton mb-2" style="height:44px;"></div><div class="lp-skeleton" style="height:44px;"></div></div>';
            searchDropdown.classList.add('show');

            debounceTimer = setTimeout(async () => {
                try {
                    const res = await fetch(`${baseUrl}/api/search/suggest?q=${encodeURIComponent(q)}`, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const data = await res.json();
                    let html = '<div class="p-3">';

                    if (data.brands && data.brands.length > 0) {
                        html += '<div class="lp-eyebrow mb-1" style="font-size:0.64rem;">Rumah Parfum (Brand)</div><div class="d-flex flex-wrap gap-1 mb-3">';
                        data.brands.forEach(b => {
                            html += `<a href="${baseUrl}/catalog?brand=${encodeURIComponent(b.slug)}" class="lp-chip"><i class="bi bi-award text-warning"></i>${escHtml(b.name)}</a>`;
                        });
                        html += '</div>';
                    }

                    if (data.notes && data.notes.length > 0) {
                        html += '<div class="lp-eyebrow mb-1" style="font-size:0.64rem;">Fragrance Notes</div><div class="d-flex flex-wrap gap-1 mb-3">';
                        data.notes.forEach(n => {
                            html += `<a href="${baseUrl}/catalog?notes=${encodeURIComponent(n)}" class="lp-chip"><i class="bi bi-droplet"></i>${escHtml(n)}</a>`;
                        });
                        html += '</div>';
                    }

                    html += '<div class="lp-eyebrow mb-2" style="font-size:0.64rem;">Koleksi Parfum</div>';
                    if (data.products && data.products.length > 0) {
                        data.products.forEach(p => {
                            html += `<a href="${p.url}" class="d-flex align-items-center gap-3 py-2 border-bottom text-decoration-none js-save-search" data-term="${escHtml(q)}">
                                <img src="${p.image}" alt="" class="rounded" style="width:42px;height:52px;object-fit:cover;">
                                <div class="flex-grow-1 overflow-hidden">
                                    <div class="text-muted text-uppercase" style="font-size:0.65rem;letter-spacing:0.1em;">${escHtml(p.brand)} • ${escHtml(p.concentration)}</div>
                                    <div class="font-serif fw-bold text-truncate" style="font-size:1.05rem;">${escHtml(p.name)}</div>
                                </div>
                                <div class="fw-semibold small tabular-nums">${escHtml(p.price_formatted)}</div>
                            </a>`;
                        });
                        html += `<div class="pt-2 text-center"><a href="${baseUrl}/catalog?q=${encodeURIComponent(q)}" class="small fw-semibold text-uppercase" style="font-size:0.73rem;letter-spacing:0.1em;color:var(--lp-accent);">Lihat Semua Hasil "${escHtml(q)}" <i class="bi bi-arrow-right"></i></a></div>`;
                    } else {
                        html += `<div class="small text-muted py-2">Tidak ditemukan parfum dengan kata kunci "${escHtml(q)}".</div>`;
                    }
                    html += '</div>';
                    searchDropdown.innerHTML = html;
                } catch (_) {}
            }, 220);
        });

        searchInput.closest('form')?.addEventListener('submit', () => {
            saveRecentSearch(searchInput.value);
        });

        document.addEventListener('click', (e) => {
            if (e.target && e.target.id === 'btnClearRecentSearch') {
                e.preventDefault();
                localStorage.removeItem(RECENT_KEY);
                renderRecentAndPopular();
                return;
            }
            const saveLink = e.target.closest('.js-save-search');
            if (saveLink) {
                saveRecentSearch(saveLink.dataset.term || '');
            }
            if (!e.target.closest('.lp-search-wrap')) {
                searchDropdown.classList.remove('show');
            }
        });
    }

    // 5. Delegated Add to Cart, Wishlist, and Quick View Handlers
    document.addEventListener('click', async (e) => {
        // Quick Add to Cart
        const addBtn = e.target.closest('.js-add-to-cart');
        if (addBtn) {
            e.preventDefault();
            const productId = addBtn.dataset.productId;
            const variantId = addBtn.dataset.variantId || '';
            const qty = addBtn.dataset.qty || 1;
            const buyNow = addBtn.dataset.buyNow === '1';

            const origHtml = addBtn.innerHTML;
            addBtn.disabled = true;
            addBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

            try {
                const json = await window.lpPost('cart/add', {
                    product_id: productId,
                    variant_id: variantId,
                    quantity: qty
                });
                if (json.success) {
                    document.querySelectorAll('.js-cart-count').forEach(el => {
                        el.textContent = json.cart_count;
                        el.classList.remove('d-none');
                    });
                    if (buyNow) {
                        window.location.href = `${baseUrl}/checkout`;
                        return;
                    }
                    window.lpNotify('success', json.message);
                    window.lpRefreshMiniCart(true);
                } else {
                    window.lpNotify('error', json.message || 'Gagal menambahkan ke keranjang.');
                }
            } catch (_) {
                window.lpNotify('error', 'Gangguan koneksi jaringan.');
            } finally {
                addBtn.disabled = false;
                addBtn.innerHTML = origHtml;
            }
            return;
        }

        // Wishlist Toggle
        const wishBtn = e.target.closest('.js-toggle-wishlist');
        if (wishBtn) {
            e.preventDefault();
            const productId = wishBtn.dataset.productId;
            try {
                const json = await window.lpPost('account/wishlist/toggle', { product_id: productId });
                if (json.redirect && !json.success) {
                    window.location.href = json.redirect;
                    return;
                }
                if (json.success) {
                    document.querySelectorAll(`.js-toggle-wishlist[data-product-id="${productId}"]`).forEach(b => {
                        b.classList.toggle('active', json.in_wishlist);
                        const icon = b.querySelector('i');
                        if (icon) icon.className = json.in_wishlist ? 'bi bi-heart-fill text-danger' : 'bi bi-heart';
                    });
                    document.querySelectorAll('.js-wishlist-count').forEach(el => {
                        el.textContent = json.wishlist_count;
                        el.classList.toggle('d-none', json.wishlist_count <= 0);
                    });
                    window.lpNotify('success', json.message);
                }
            } catch (_) {
                window.lpNotify('info', 'Silakan masuk ke akun untuk menyimpan wishlist.');
            }
            return;
        }

        // Quick View Modal
        const qvBtn = e.target.closest('.js-quick-view');
        if (qvBtn) {
            e.preventDefault();
            const productId = qvBtn.dataset.productId;
            const modalEl = document.getElementById('lpQuickViewModal');
            const bodyEl = document.getElementById('lpQuickViewBody');
            if (!modalEl || !bodyEl || !window.bootstrap) return;

            bodyEl.innerHTML = `<div class="row g-4 p-3">
                <div class="col-md-5"><div class="lp-skeleton w-100" style="aspect-ratio:4/5;"></div></div>
                <div class="col-md-7"><div class="lp-skeleton mb-3" style="height:22px;width:40%;"></div><div class="lp-skeleton mb-3" style="height:36px;width:80%;"></div><div class="lp-skeleton mb-4" style="height:80px;"></div><div class="lp-skeleton" style="height:46px;"></div></div>
            </div>`;
            bootstrap.Modal.getOrCreateInstance(modalEl).show();

            try {
                const res = await fetch(`${baseUrl}/api/product/quick-view/${productId}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const json = await res.json();
                if (json.success) {
                    bodyEl.innerHTML = json.html;
                } else {
                    bodyEl.innerHTML = `<div class="p-4 text-center text-muted">${escHtml(json.message || 'Produk tidak ditemukan.')}</div>`;
                }
            } catch (_) {
                bodyEl.innerHTML = '<div class="p-4 text-center text-muted">Gagal memuat pratinjau produk.</div>';
            }
            return;
        }

        // Quick View Variant Switcher inside Modal
        const qvVar = e.target.closest('.js-qv-variant');
        if (qvVar) {
            const wrap = qvVar.closest('.js-qv-root');
            if (!wrap) return;
            wrap.querySelectorAll('.js-qv-variant').forEach(v => v.classList.remove('active'));
            qvVar.classList.add('active');
            const stock = parseInt(qvVar.dataset.stock || '0', 10);
            wrap.querySelector('.js-qv-price').textContent = formatIDR(qvVar.dataset.finalPrice);
            wrap.querySelector('.js-qv-sku').textContent = qvVar.dataset.sku;
            const addModalBtn = wrap.querySelector('.js-add-to-cart');
            if (addModalBtn) {
                addModalBtn.dataset.variantId = qvVar.dataset.variantId;
                addModalBtn.disabled = stock <= 0;
                addModalBtn.innerHTML = stock > 0 ? '<i class="bi bi-bag-plus me-1"></i> Tambah ke Keranjang' : 'Stok Habis';
            }
        }
    });

    // 6. Product Detail Variant Switcher & Quantity Stepper
    const variantButtons = document.querySelectorAll('.js-variant-option');
    if (variantButtons.length > 0) {
        const priceDisplay = document.getElementById('detailFinalPrice');
        const origPriceDisplay = document.getElementById('detailOrigPrice');
        const discBadge = document.getElementById('detailDiscountBadge');
        const skuDisplay = document.getElementById('detailSku');
        const stockDisplay = document.getElementById('detailStockBadge');
        const sizeInfoDisplay = document.getElementById('detailSpecSize');
        const qtyInput = document.getElementById('detailQuantity');
        const variantHidden = document.getElementById('selectedVariantId');
        const mainAddBtn = document.getElementById('btnDetailAddCart');
        const mainBuyBtn = document.getElementById('btnDetailBuyNow');

        variantButtons.forEach((vb) => {
            vb.addEventListener('click', () => {
                const stock = parseInt(vb.dataset.stock || '0', 10);
                variantButtons.forEach(b => b.classList.remove('active'));
                vb.classList.add('active');

                const vid = vb.dataset.variantId;
                const finalPrice = parseFloat(vb.dataset.finalPrice);
                const origPrice = parseFloat(vb.dataset.origPrice);
                const discPct = parseInt(vb.dataset.discountPct || '0', 10);
                const sku = vb.dataset.sku;
                const vol = vb.dataset.volume || '';

                if (variantHidden) variantHidden.value = vid;
                if (priceDisplay) priceDisplay.textContent = formatIDR(finalPrice);
                if (sizeInfoDisplay && vol) sizeInfoDisplay.textContent = `${vol} ml`;
                if (origPriceDisplay) {
                    origPriceDisplay.textContent = formatIDR(origPrice);
                    origPriceDisplay.classList.toggle('d-none', discPct <= 0);
                }
                if (discBadge) {
                    discBadge.textContent = `-${discPct}%`;
                    discBadge.classList.toggle('d-none', discPct <= 0);
                }
                if (skuDisplay) skuDisplay.textContent = sku;
                if (stockDisplay) {
                    if (stock > 0) {
                        stockDisplay.className = 'small fw-semibold text-success';
                        stockDisplay.innerHTML = `<i class="bi bi-check2-circle me-1"></i>Stok Tersedia (${stock} flacon)`;
                    } else {
                        stockDisplay.className = 'small fw-semibold text-danger';
                        stockDisplay.innerHTML = `<i class="bi bi-x-circle me-1"></i>Stok Habis`;
                    }
                }
                if (qtyInput) {
                    qtyInput.max = Math.max(1, stock);
                    if (parseInt(qtyInput.value, 10) > stock && stock > 0) qtyInput.value = stock;
                }
                if (mainAddBtn) mainAddBtn.disabled = stock <= 0;
                if (mainBuyBtn) mainBuyBtn.disabled = stock <= 0;
            });
        });
    }

    // Quantity +/- Steppers
    document.querySelectorAll('.js-qty-step').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = btn.parentElement.querySelector('input[type="number"]');
            if (!input) return;
            const delta = parseInt(btn.dataset.step || '1', 10);
            const min = parseInt(input.min || '1', 10);
            const max = parseInt(input.max || '99', 10);
            const next = Math.max(min, Math.min(max, (parseInt(input.value || '1', 10) + delta)));
            input.value = next;
            input.dispatchEvent(new Event('change'));
        });
    });

    // Product Detail Add to Cart / Buy Now
    const detailForm = document.getElementById('productDetailCartForm');
    if (detailForm) {
        const submitDetailCart = async (buyNow = false) => {
            const pid = detailForm.querySelector('[name="product_id"]').value;
            const vid = detailForm.querySelector('[name="variant_id"]').value;
            const qty = detailForm.querySelector('[name="quantity"]').value;

            const json = await window.lpPost('cart/add', { product_id: pid, variant_id: vid, quantity: qty });
            if (json.success) {
                document.querySelectorAll('.js-cart-count').forEach(el => {
                    el.textContent = json.cart_count;
                    el.classList.remove('d-none');
                });
                if (buyNow) {
                    window.location.href = `${baseUrl}/checkout`;
                } else {
                    window.lpNotify('success', json.message);
                    window.lpRefreshMiniCart(true);
                }
            } else {
                window.lpNotify('error', json.message);
            }
        };

        document.getElementById('btnDetailAddCart')?.addEventListener('click', (e) => { e.preventDefault(); submitDetailCart(false); });
        document.getElementById('btnDetailBuyNow')?.addEventListener('click', (e) => { e.preventDefault(); submitDetailCart(true); });
    }

    // Gallery Thumbnails
    document.querySelectorAll('.js-gallery-thumb').forEach((thumb) => {
        thumb.addEventListener('click', () => {
            const mainImg = document.getElementById('detailMainImage');
            if (mainImg && thumb.dataset.src) {
                mainImg.src = thumb.dataset.src;
                document.querySelectorAll('.js-gallery-thumb').forEach(t => t.classList.remove('border-dark'));
                thumb.classList.add('border-dark');
            }
        });
    });

    // Share Product Button
    document.getElementById('btnShareProduct')?.addEventListener('click', async () => {
        const url = window.location.href;
        if (navigator.share) {
            try { await navigator.share({ title: document.title, url }); return; } catch (_) {}
        }
        if (navigator.clipboard) {
            await navigator.clipboard.writeText(url);
            window.lpNotify('success', 'Tautan parfum berhasil disalin.');
        }
    });
});
