<?php
$storeName   = $siteSettings['store_name'] ?? 'L\'ESSENCE';
$tagline     = $siteSettings['store_tagline'] ?? 'HAUTE PARFUMERIE';
$pageTitle   = $metaTitle ?? ($siteSettings['seo_default_title'] ?? ($storeName . ' — ' . $tagline));
$pageDesc    = $pageDesc ?? $metaDescription ?? ($siteSettings['seo_default_description'] ?? ($siteSettings['store_description'] ?? ''));
$canonical   = $canonicalUrl ?? current_url();
$ogImgUrl    = $ogImage ?? media_url($siteSettings['seo_og_image'] ?? 'uploads/banners/hero-1.webp');

$headerBg    = $siteSettings['header_bg_color'] ?? '#FFFFFF';
$headerText  = $siteSettings['header_text_color'] ?? '#151515';
$isSticky    = ($siteSettings['header_sticky'] ?? '1') === '1';
$isTransp    = ($siteSettings['header_transparent'] ?? '0') === '1';
$showSearch  = ($siteSettings['header_show_search'] ?? '1') === '1';
$showWish    = ($siteSettings['header_show_wishlist'] ?? '1') === '1';
$showCart    = ($siteSettings['header_show_cart'] ?? '1') === '1';
$showAccount = ($siteSettings['header_show_account'] ?? '1') === '1';

// Organize Header Navigation into Top-Level + Submenu Children
$rawHeaderMenus = $navMenus['header'] ?? [];
$topHeaderMenus = [];
$childMenusMap  = [];
foreach ($rawHeaderMenus as $hm) {
    $pid = (int) ($hm['parent_id'] ?? 0);
    if ($pid > 0) {
        $childMenusMap[$pid][] = $hm;
    } else {
        $topHeaderMenus[] = $hm;
    }
}

// Resolve Announcements (Multi-Row Rotator + Legacy Fallback)
$annItems = [];
if (($siteSettings['announcement_enabled'] ?? '1') === '1') {
    if (! empty($activeAnnouncements)) {
        $annItems = $activeAnnouncements;
    } elseif (! empty($announcementActive) && ! empty($siteSettings['announcement_bar'])) {
        $annItems[] = [
            'message'    => $siteSettings['announcement_bar'],
            'link_url'   => $siteSettings['announcement_url'] ?? '',
            'bg_color'   => $siteSettings['announcement_bg_color'] ?? '#151515',
            'text_color' => $siteSettings['announcement_text_color'] ?? '#F8F6F2',
        ];
    }
}
$annRotationSec = max(2, min(20, (int) ($siteSettings['announcement_rotation_sec'] ?? 5)));

// Footer Dynamic Columns & Badges
$footerBg      = $siteSettings['footer_bg_color'] ?? '#151515';
$footerTxt     = $siteSettings['footer_text_color'] ?? '#A9A39A';
$footerColumns = json_decode((string) ($siteSettings['footer_columns_json'] ?? '[]'), true);
if (! is_array($footerColumns) || empty($footerColumns)) {
    $footerColumns = [
        [
            'title' => 'Koleksi',
            'links' => array_map(static fn ($m) => ['label' => $m['title'], 'url' => $m['url']], $navMenus['footer_shop'] ?? []),
        ],
        [
            'title' => 'Layanan & Kebijakan',
            'links' => array_map(static fn ($m) => ['label' => $m['title'], 'url' => $m['url']], $navMenus['footer_info'] ?? []),
        ],
    ];
}
$paymentBadges = array_values(array_filter(array_map('trim', explode(',', (string) ($siteSettings['footer_payment_badges'] ?? 'Midtrans Snap,QRIS,Virtual Account,E-Wallet,COD')))));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle) ?></title>
    <meta name="description" content="<?= esc($pageDesc) ?>">
    <meta name="keywords" content="<?= esc($siteSettings['seo_keywords'] ?? 'parfum mewah, luxury perfume, extrait de parfum, eau de parfum') ?>">
    <meta name="robots" content="<?= esc($siteSettings['seo_robots'] ?? 'index, follow') ?>">
    <link rel="canonical" href="<?= esc($canonical) ?>">

    <!-- Open Graph / Social Metadata -->
    <meta property="og:site_name" content="<?= esc($storeName . ' — ' . $tagline) ?>">
    <meta property="og:title" content="<?= esc($pageTitle) ?>">
    <meta property="og:description" content="<?= esc($pageDesc) ?>">
    <meta property="og:type" content="<?= esc($ogType ?? 'website') ?>">
    <meta property="og:url" content="<?= esc($canonical) ?>">
    <meta property="og:image" content="<?= esc($ogImgUrl) ?>">

    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="csrf-header" content="<?= config('Security')->headerName ?>">
    <meta name="base-url" content="<?= base_url() ?>">
    <link rel="icon" href="<?= media_url($siteSettings['favicon'] ?? 'uploads/logos/favicon.svg') ?>">

    <!-- Typography Suite -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Inter:wght@300;400;500;600;700&family=Libre+Baskerville:wght@400;700&family=Manrope:wght@400;500;600;700&family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 + Bootstrap Icons + Storefront CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/storefront.css?v=' . (@filemtime(FCPATH . 'assets/css/storefront.css') ?: '2')) ?>" rel="stylesheet">

    <!-- Dynamic Global Theme Variables Driven by ThemeService -->
    <style>
        <?= $globalThemeCss ?? '' ?>
        .lp-header-wrap.is-custom-header {
            background-color: <?= $isTransp ? 'rgba(255,255,255,0.88)' : esc($headerBg) ?>;
            <?= $isTransp ? 'backdrop-filter: blur(12px);' : '' ?>
            color: <?= esc($headerText) ?>;
        }
        <?php if (! $isSticky): ?>
        .lp-header-wrap { position: relative !important; top: auto !important; }
        <?php endif; ?>
        .lp-header-wrap.is-custom-header .lp-icon-btn,
        .lp-header-wrap.is-custom-header .lp-nav-link {
            color: <?= esc($headerText) ?>;
        }
    </style>
    <?= $this->renderSection('styles') ?>
    <?php if (($siteSettings['seo_enable_schema'] ?? '1') === '1'): ?>
        <?= $this->renderSection('structured_data') ?>
    <?php endif; ?>
</head>
<body class="d-flex flex-column min-vh-100">

<?php if (! empty($isThemePreview)): ?>
<div class="bg-warning text-dark py-2 px-3 small d-flex justify-content-between align-items-center fw-semibold">
    <span><i class="bi bi-eye-fill me-2"></i>MODE PRATINJAU TEMA AKTIF — Perubahan ini belum dipublikasikan ke pengunjung umum.</span>
    <a href="<?= base_url('admin/website/theme') ?>" class="btn btn-sm btn-dark py-0 px-3">Kembali ke Theme Settings</a>
</div>
<?php endif; ?>

<!-- TIER 1: Dynamic Multi-Announcement Bar (Section 6.1) -->
<?php if (! empty($annItems)): ?>
    <?php $firstAnn = $annItems[0]; ?>
    <div class="lp-announcement text-center" id="lpAnnouncementBar"
         data-interval="<?= $annRotationSec * 1000 ?>"
         style="background-color:<?= esc($firstAnn['bg_color'] ?? '#151515') ?>;color:<?= esc($firstAnn['text_color'] ?? '#F8F6F2') ?>;transition:background-color .35s ease, color .35s ease;">
        <div class="container-luxury">
            <?php foreach ($annItems as $aIdx => $an): ?>
                <div class="lp-ann-slide <?= $aIdx === 0 ? '' : 'd-none' ?>"
                     data-bg="<?= esc($an['bg_color'] ?? '#151515') ?>"
                     data-fg="<?= esc($an['text_color'] ?? '#F8F6F2') ?>">
                    <?php if (! empty($an['link_url'])): ?>
                        <a href="<?= menu_href($an['link_url']) ?>" style="color:inherit;">
                            <?= esc($an['message']) ?> <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    <?php else: ?>
                        <?= esc($an['message']) ?>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<!-- STICKY / CONFIGURABLE HEADER WRAPPER (TIER 2 + TIER 3) -->
<header class="lp-header-wrap is-custom-header" id="lpHeaderWrap">
    <!-- TIER 2: Main Header -->
    <div class="lp-main-header" style="min-height:var(--lp-header-min-h, 78px);display:flex;align-items:center;">
        <div class="container-luxury w-100">
            <div class="row align-items-center g-2 g-lg-3">
                <!-- Left: Mobile Drawer Trigger + Brand Logo (Desktop & Mobile Variants) -->
                <div class="col-7 col-lg-3 d-flex align-items-center gap-2">
                    <button class="lp-icon-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#lpMobileNavDrawer" aria-label="Buka Menu">
                        <i class="bi bi-list fs-4"></i>
                    </button>
                    <a href="<?= base_url() ?>" class="d-inline-flex align-items-center" aria-label="<?= esc($storeName) ?>">
                        <?php if (! empty($siteSettings['logo_header'])): ?>
                            <img src="<?= media_url($siteSettings['logo_header']) ?>" alt="<?= esc($storeName) ?>" class="<?= ! empty($siteSettings['logo_mobile']) ? 'd-none d-md-inline-block' : '' ?>" style="height: 44px; width: auto;">
                            <?php if (! empty($siteSettings['logo_mobile'])): ?>
                                <img src="<?= media_url($siteSettings['logo_mobile']) ?>" alt="<?= esc($storeName) ?>" class="d-inline-block d-md-none" style="height: 36px; width: auto;">
                            <?php endif; ?>
                        <?php else: ?>
                            <div>
                                <div class="font-serif fw-bold fs-4 lh-1" style="letter-spacing:0.16em;"><?= esc($storeName) ?></div>
                                <div class="lp-eyebrow" style="font-size:0.56rem;letter-spacing:0.28em;"><?= esc($tagline) ?></div>
                            </div>
                        <?php endif; ?>
                    </a>
                </div>

                <!-- Center: Search Bar with Live Autocomplete & History -->
                <div class="col-12 col-lg-6 order-3 order-lg-2 d-flex justify-content-center mt-2 mt-lg-0">
                    <?php if ($showSearch): ?>
                        <div class="lp-search-wrap">
                            <form action="<?= base_url('catalog') ?>" method="get" role="search">
                                <input type="search" id="lpGlobalSearchInput" name="q" value="<?= esc(service('request')->getGet('q') ?? '') ?>" autocomplete="off" class="lp-search-input" placeholder="Cari parfum, merek, atau notes (Oud, Rose, Bergamot)..." aria-label="Cari koleksi parfum">
                                <button type="submit" class="btn position-absolute top-50 end-0 translate-middle-y me-1 border-0 text-muted" aria-label="Cari">
                                    <i class="bi bi-search"></i>
                                </button>
                            </form>
                            <div id="lpSearchDropdown" class="lp-search-dropdown"></div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Right: Actions (Admin, Wishlist, Mini-Cart, Account) -->
                <div class="col-5 col-lg-3 order-2 order-lg-3 d-flex align-items-center justify-content-end gap-1 gap-sm-2">
                    <?php if (! empty($currentUser) && is_staff_user()): ?>
                        <a href="<?= base_url('admin') ?>" class="btn btn-sm btn-gold py-1 px-2 d-none d-xl-inline-flex" style="font-size:0.68rem;">
                            <i class="bi bi-grid-1x2"></i> Atelier
                        </a>
                    <?php endif; ?>

                    <?php if ($showWish): ?>
                        <a href="<?= base_url('account/wishlist') ?>" class="lp-icon-btn" title="Wishlist Saya" aria-label="Wishlist">
                            <i class="bi bi-heart"></i>
                            <span class="lp-badge-count js-wishlist-count <?= ($wishlistCount ?? 0) > 0 ? '' : 'd-none' ?>"><?= (int) ($wishlistCount ?? 0) ?></span>
                        </a>
                    <?php endif; ?>

                    <?php if ($showCart): ?>
                        <button type="button" class="lp-icon-btn" data-bs-toggle="offcanvas" data-bs-target="#lpMiniCartDrawer" title="Tas Belanja" aria-label="Tas Belanja">
                            <i class="bi bi-bag"></i>
                            <span class="lp-badge-count js-cart-count <?= ($cartCount ?? 0) > 0 ? '' : 'd-none' ?>"><?= (int) ($cartCount ?? 0) ?></span>
                        </button>
                    <?php endif; ?>

                    <?php if ($showAccount): ?>
                        <?php if (! empty($currentUser)): ?>
                            <div class="dropdown">
                                <button class="lp-icon-btn" data-bs-toggle="dropdown" aria-label="Akun Saya">
                                    <i class="bi bi-person-check"></i>
                                    <?php if (($unreadNotifCount ?? 0) > 0): ?>
                                        <span class="lp-badge-count" style="background:var(--lp-accent);color:#151515;"><?= (int) $unreadNotifCount ?></span>
                                    <?php endif; ?>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-1 mt-2 py-2" style="min-width:230px;">
                                    <li class="px-3 py-2 border-bottom">
                                        <div class="fw-semibold small text-truncate"><?= esc($currentUser['full_name']) ?></div>
                                        <div class="text-muted" style="font-size:0.73rem;"><?= esc($currentUser['role_display_name'] ?? '') ?></div>
                                    </li>
                                    <?php if (is_staff_user()): ?>
                                        <li><a class="dropdown-item py-2 small" href="<?= base_url('admin') ?>"><i class="bi bi-speedometer2 me-2 text-warning"></i>Dashboard Atelier Admin</a></li>
                                    <?php endif; ?>
                                    <li><a class="dropdown-item py-2 small" href="<?= base_url('account') ?>"><i class="bi bi-person me-2"></i>Overview Akun</a></li>
                                    <li><a class="dropdown-item py-2 small" href="<?= base_url('account/orders') ?>"><i class="bi bi-box-seam me-2"></i>Pesanan Saya</a></li>
                                    <li><a class="dropdown-item py-2 small" href="<?= base_url('account/wishlist') ?>"><i class="bi bi-heart me-2"></i>Wishlist</a></li>
                                    <li><a class="dropdown-item py-2 small" href="<?= base_url('account/notifications') ?>"><i class="bi bi-bell me-2"></i>Notifikasi <?php if (($unreadNotifCount ?? 0) > 0): ?><span class="badge bg-dark ms-1"><?= (int) $unreadNotifCount ?></span><?php endif; ?></a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="<?= base_url('logout') ?>" method="post" class="m-0">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="dropdown-item text-danger py-2 small"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <a href="<?= base_url('login') ?>" class="lp-icon-btn" title="Masuk / Daftar" aria-label="Masuk">
                                <i class="bi bi-person"></i>
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- TIER 3: Desktop Editorial Navigation, Mega Menus & Submenus -->
    <nav class="lp-tier3-nav d-none d-lg-block position-relative" aria-label="Navigasi Utama">
        <div class="container-luxury">
            <ul class="lp-nav-list">
                <?php foreach ($topHeaderMenus as $menu): ?>
                    <?php
                    $mId         = (int) ($menu['id'] ?? 0);
                    $mUrl        = trim((string) $menu['url']);
                    $mTitle      = trim((string) $menu['title']);
                    $children    = $childMenusMap[$mId] ?? [];
                    $isCatMega   = empty($children) && ($mUrl === '/catalog' && stripos($mTitle, 'Katalog') !== false);
                    $isBrandMega = empty($children) && ($mUrl === '/brands' || strcasecmp($mTitle, 'Brand') === 0);
                    ?>
                    <?php if (! empty($children)): ?>
                        <li class="lp-nav-item dropdown">
                            <a href="<?= menu_href($mUrl) ?>" class="lp-nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                <?= esc($mTitle) ?>
                            </a>
                            <ul class="dropdown-menu border-0 shadow rounded-1 py-2">
                                <?php foreach ($children as $ch): ?>
                                    <li>
                                        <a class="dropdown-item small py-2" href="<?= menu_href($ch['url']) ?>" target="<?= esc($ch['target'] ?? '_self') ?>">
                                            <?= esc($ch['title']) ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    <?php elseif ($isCatMega): ?>
                        <li class="lp-nav-item lp-has-mega">
                            <a href="<?= menu_href($mUrl) ?>" class="lp-nav-link">
                                <?= esc($mTitle) ?> <i class="bi bi-chevron-down" style="font-size:0.65rem;"></i>
                            </a>
                            <div class="lp-mega-menu">
                                <div class="container-luxury">
                                    <div class="row g-4">
                                        <div class="col-lg-4">
                                            <div class="lp-eyebrow mb-2">Koleksi Kategori</div>
                                            <div class="row">
                                                <?php foreach (array_chunk($headerCategories ?? [], 6) as $catCol): ?>
                                                    <div class="col-6">
                                                        <?php foreach ($catCol as $hc): ?>
                                                            <a href="<?= base_url('catalog?category=' . urlencode($hc['slug'])) ?>" class="lp-mega-link">
                                                                <?= esc($hc['name']) ?>
                                                            </a>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 border-start ps-4">
                                            <div class="lp-eyebrow mb-2">Konsentrasi & Kurasi</div>
                                            <a href="<?= base_url('catalog?concentration=Extrait+de+Parfum') ?>" class="lp-mega-link">Extrait de Parfum (25–35%)</a>
                                            <a href="<?= base_url('catalog?concentration=Eau+de+Parfum') ?>" class="lp-mega-link">Eau de Parfum (15–20%)</a>
                                            <a href="<?= base_url('catalog?concentration=Eau+de+Toilette') ?>" class="lp-mega-link">Eau de Toilette (8–12%)</a>
                                            <a href="<?= base_url('catalog?sort=bestseller') ?>" class="lp-mega-link">Best Sellers</a>
                                            <a href="<?= base_url('catalog?discounted=1') ?>" class="lp-mega-link">Penawaran Istimewa</a>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="position-relative rounded overflow-hidden" style="height:195px;background:url('<?= media_url('uploads/banners/hero-1.webp') ?>') center/cover;">
                                                <div style="position:absolute;inset:0;background:rgba(21,21,21,0.58);"></div>
                                                <div class="position-relative z-1 p-4 text-white h-100 d-flex flex-column justify-content-end">
                                                    <div class="lp-eyebrow mb-1">Signature Extrait</div>
                                                    <div class="font-serif fs-4 fw-bold mb-2">Collection Privée</div>
                                                    <a href="<?= base_url('catalog?category=parfum-premium') ?>" class="text-white small text-uppercase fw-semibold" style="letter-spacing:0.12em;">Eksplorasi <i class="bi bi-arrow-right"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    <?php elseif ($isBrandMega): ?>
                        <li class="lp-nav-item lp-has-mega">
                            <a href="<?= base_url('brands') ?>" class="lp-nav-link">
                                <?= esc($mTitle) ?> <i class="bi bi-chevron-down" style="font-size:0.65rem;"></i>
                            </a>
                            <div class="lp-mega-menu">
                                <div class="container-luxury">
                                    <div class="d-flex justify-content-between align-items-end mb-3">
                                        <div>
                                            <div class="lp-eyebrow">Maison de Parfum</div>
                                            <div class="font-serif fs-4">Rumah Parfum Resmi L'ESSENCE</div>
                                        </div>
                                        <a href="<?= base_url('brands') ?>" class="small text-uppercase fw-semibold" style="letter-spacing:0.12em;color:var(--lp-accent);">Lihat Direktori Brand <i class="bi bi-arrow-right"></i></a>
                                    </div>
                                    <div class="row g-3">
                                        <?php foreach (($headerBrands ?? []) as $hb): ?>
                                            <div class="col-lg-3">
                                                <a href="<?= base_url('catalog?brand=' . urlencode($hb['slug'])) ?>" class="d-flex align-items-center gap-3 p-2 border rounded-1 bg-white">
                                                    <img src="<?= media_url($hb['logo'], 'uploads/brands/maison-royale.svg') ?>" alt="<?= esc($hb['name']) ?>" style="width:74px;height:36px;object-fit:cover;">
                                                    <div class="overflow-hidden">
                                                        <div class="fw-semibold small text-truncate"><?= esc($hb['name']) ?></div>
                                                        <div class="text-muted" style="font-size:0.72rem;"><?= esc($hb['country_origin'] ?? '') ?></div>
                                                    </div>
                                                </a>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </li>
                    <?php else: ?>
                        <li class="lp-nav-item">
                            <a href="<?= menu_href($mUrl) ?>" target="<?= esc($menu['target'] ?? '_self') ?>" class="lp-nav-link">
                                <?= esc($mTitle) ?>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    </nav>
</header>

<!-- MOBILE NAVIGATION DRAWER -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="lpMobileNavDrawer" aria-labelledby="lpMobileNavLabel">
    <div class="offcanvas-header border-bottom" style="background:var(--lp-primary);color:#F8F6F2;">
        <div>
            <div class="font-serif fs-4 fw-bold" id="lpMobileNavLabel" style="letter-spacing:0.14em;color:#F8F6F2;"><?= esc($storeName) ?></div>
            <div class="lp-eyebrow" style="font-size:0.6rem;"><?= esc($tagline) ?></div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body p-0 d-flex flex-column">
        <div class="list-group list-group-flush">
            <?php foreach ($topHeaderMenus as $menu): ?>
                <a href="<?= menu_href($menu['url']) ?>" class="list-group-item list-group-item-action py-3 px-4 d-flex justify-content-between align-items-center text-uppercase small fw-semibold" style="letter-spacing:0.09em;">
                    <span><?= esc($menu['title']) ?></span>
                    <i class="bi bi-chevron-right text-muted"></i>
                </a>
                <?php foreach (($childMenusMap[(int) ($menu['id'] ?? 0)] ?? []) as $ch): ?>
                    <a href="<?= menu_href($ch['url']) ?>" class="list-group-item list-group-item-action py-2 ps-5 pe-4 small text-muted">
                        &bull; <?= esc($ch['title']) ?>
                    </a>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </div>

        <div class="p-4 bg-light border-top mt-auto">
            <div class="lp-eyebrow mb-2">Kategori Populer</div>
            <div class="d-flex flex-wrap gap-1 mb-3">
                <?php foreach (array_slice($headerCategories ?? [], 0, 6) as $mc): ?>
                    <a href="<?= base_url('catalog?category=' . urlencode($mc['slug'])) ?>" class="lp-chip"><?= esc($mc['name']) ?></a>
                <?php endforeach; ?>
            </div>
            <?php if (empty($currentUser)): ?>
                <div class="d-grid gap-2">
                    <a href="<?= base_url('login') ?>" class="btn btn-luxury btn-sm">Masuk ke Akun</a>
                    <a href="<?= base_url('register') ?>" class="btn btn-outline-luxury btn-sm">Daftar Member</a>
                </div>
            <?php else: ?>
                <a href="<?= base_url('account') ?>" class="btn btn-luxury btn-sm w-100">Dashboard Akun Saya</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- SLIDE-OUT MINI CART DRAWER -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="lpMiniCartDrawer" aria-labelledby="lpMiniCartLabel" style="width:400px;max-width:92vw;">
    <div class="offcanvas-header border-bottom">
        <div>
            <div class="lp-eyebrow" style="font-size:0.64rem;">Shopping Bag</div>
            <h2 class="h5 font-serif fw-bold mb-0" id="lpMiniCartLabel">Tas Belanja Anda</h2>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column p-0" id="miniCartBody">
        <?= view('partials/mini_cart_items', ['summary' => $miniCartSummary ?? ['items' => [], 'subtotal' => 0, 'total_qty' => 0]]) ?>
    </div>
</div>

<!-- QUICK VIEW MODAL -->
<div class="modal fade" id="lpQuickViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-1 shadow-lg overflow-hidden">
            <button type="button" class="btn-close position-absolute top-0 end-0 m-3 z-3" data-bs-dismiss="modal" aria-label="Tutup"></button>
            <div class="modal-body p-4 p-lg-5" id="lpQuickViewBody"></div>
        </div>
    </div>
</div>

<!-- Flash Notifications -->
<?php if (session()->getFlashdata('success') || session()->getFlashdata('error') || session()->getFlashdata('warning')): ?>
<div class="container-luxury mt-3">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-1 shadow-sm small" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-1 shadow-sm small" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('warning')): ?>
        <div class="alert alert-warning alert-dismissible fade show border-0 rounded-1 shadow-sm small" role="alert">
            <i class="bi bi-info-circle-fill me-2"></i><?= esc(session()->getFlashdata('warning')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- MAIN PAGE CONTENT -->
<main class="flex-grow-1">
    <?= $this->renderSection('content') ?>
</main>

<!-- DYNAMICALLY CONFIGURED LUXURY FOOTER (Section 7) -->
<footer class="lp-footer mt-5" style="background-color:<?= esc($footerBg) ?>;color:<?= esc($footerTxt) ?>;padding-top:var(--lp-footer-py, 64px);padding-bottom:2rem;">
    <div class="container-luxury">
        <div class="row g-4 pb-5 border-bottom border-secondary border-opacity-25">
            <!-- Brand Manifesto -->
            <div class="col-lg-4 pe-lg-5">
                <div class="mb-3">
                    <?php if (! empty($siteSettings['logo_footer'])): ?>
                        <img src="<?= media_url($siteSettings['logo_footer']) ?>" alt="<?= esc($storeName) ?>" style="height: 46px;">
                    <?php else: ?>
                        <div class="font-serif text-white fs-3 fw-bold" style="letter-spacing:0.15em;"><?= esc($storeName) ?></div>
                        <div class="lp-eyebrow"><?= esc($tagline) ?></div>
                    <?php endif; ?>
                </div>
                <p class="small mb-4" style="color:<?= esc($footerTxt) ?>;line-height:1.75;">
                    <?= esc($siteSettings['footer_about'] ?? $siteSettings['store_description'] ?? '') ?>
                </p>
                <div class="d-flex gap-2">
                    <?php if (! empty($siteSettings['social_instagram'])): ?>
                        <a href="<?= esc($siteSettings['social_instagram']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-light rounded-circle" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <?php endif; ?>
                    <?php if (! empty($siteSettings['social_tiktok'])): ?>
                        <a href="<?= esc($siteSettings['social_tiktok']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-light rounded-circle" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                    <?php endif; ?>
                    <?php if (! empty($siteSettings['social_facebook'])): ?>
                        <a href="<?= esc($siteSettings['social_facebook']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-light rounded-circle" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <?php endif; ?>
                    <?php if (! empty($siteSettings['social_youtube'])): ?>
                        <a href="<?= esc($siteSettings['social_youtube']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-light rounded-circle" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Dynamic Footer Columns Configured in Admin -->
            <?php
            $colWidthClass = count($footerColumns) >= 3 ? 'col-6 col-md-4 col-lg-2' : 'col-6 col-md-4 col-lg-2';
            ?>
            <?php foreach (array_slice($footerColumns, 0, 3) as $fCol): ?>
                <div class="<?= $colWidthClass ?>">
                    <h3 class="lp-eyebrow mb-3"><?= esc($fCol['title'] ?? '') ?></h3>
                    <ul class="list-unstyled small d-grid gap-2">
                        <?php foreach (($fCol['links'] ?? []) as $lnk): ?>
                            <li><a href="<?= menu_href($lnk['url'] ?? '/') ?>"><?= esc($lnk['label'] ?? '') ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>

            <!-- Boutique Contact, Shipping & Payment Badges -->
            <div class="col-md-4 col-lg">
                <h3 class="lp-eyebrow mb-3">Customer Concierge</h3>
                <ul class="list-unstyled small d-grid gap-2 mb-3" style="color:<?= esc($footerTxt) ?>;">
                    <?php if (! empty($siteSettings['store_address'])): ?>
                        <li><i class="bi bi-geo-alt me-2" style="color:var(--lp-accent);"></i><?= esc($siteSettings['store_address']) ?></li>
                    <?php endif; ?>
                    <?php if (! empty($siteSettings['store_phone'])): ?>
                        <li><i class="bi bi-telephone me-2" style="color:var(--lp-accent);"></i><?= esc($siteSettings['store_phone']) ?></li>
                    <?php endif; ?>
                    <?php if (! empty($siteSettings['store_email'])): ?>
                        <li><i class="bi bi-envelope me-2" style="color:var(--lp-accent);"></i><?= esc($siteSettings['store_email']) ?></li>
                    <?php endif; ?>
                </ul>

                <?php if (! empty($siteSettings['footer_shipping_info'])): ?>
                    <p class="small mb-3" style="font-size:0.75rem;color:<?= esc($footerTxt) ?>;opacity:0.85;">
                        <i class="bi bi-box-seam me-1" style="color:var(--lp-accent);"></i><?= esc($siteSettings['footer_shipping_info']) ?>
                    </p>
                <?php endif; ?>

                <?php if (! empty($paymentBadges)): ?>
                    <div class="lp-eyebrow mb-2" style="font-size:0.65rem;">Pembayaran Terverifikasi</div>
                    <div class="d-flex flex-wrap gap-1">
                        <?php foreach ($paymentBadges as $pb): ?>
                            <span class="badge rounded-1 bg-transparent border border-secondary text-light fw-normal px-2 py-1"><?= esc($pb) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-4 small" style="color:<?= esc($footerTxt) ?>;">
            <div><?= esc($siteSettings['footer_copyright'] ?? ('© ' . date('Y') . ' ' . $storeName . ' — ' . $tagline)) ?></div>
            <div class="mt-2 mt-md-0">
                <a href="<?= base_url('page/kebijakan-privasi') ?>" class="me-3">Privacy Policy</a>
                <a href="<?= base_url('page/syarat-dan-ketentuan') ?>" class="me-3">Terms & Conditions</a>
                <a href="<?= base_url('sitemap.xml') ?>">Sitemap</a>
            </div>
        </div>
    </div>
</footer>

<?php if (($siteSettings['whatsapp_enabled'] ?? '1') === '1' && ! empty($siteSettings['store_whatsapp'])): ?>
    <?php $waPhone = preg_replace('/[^0-9]/', '', $siteSettings['store_whatsapp']); ?>
    <a href="https://wa.me/<?= esc($waPhone) ?>?text=<?= rawurlencode($siteSettings['whatsapp_greeting'] ?? 'Halo Concierge L\'ESSENCE, saya ingin berkonsultasi mengenai parfum.') ?>" target="_blank" rel="noopener" class="lp-wa-float">
        <i class="bi bi-whatsapp" style="color:#C6A36B;"></i>
        <span class="d-none d-sm-inline">Concierge</span>
    </a>
<?php endif; ?>

<!-- PROMOTIONAL POPUP MODAL (Section 8 — Non-Intrusive & Frequency-Controlled) -->
<?php if (empty($isBuilderPreview) && ! empty($activePopup)): ?>
    <?php
    $ppVisCls = '';
    if (empty($activePopup['show_mobile'])) {
        $ppVisCls .= ' d-none d-md-block';
    }
    if (empty($activePopup['show_desktop'])) {
        $ppVisCls .= ' d-md-none';
    }
    ?>
    <div class="modal fade <?= trim($ppVisCls) ?>" id="lpPromoPopupModal" tabindex="-1" aria-hidden="true"
         data-popup-id="<?= (int) $activePopup['id'] ?>"
         data-delay="<?= max(0, (int) ($activePopup['delay_seconds'] ?? 5)) * 1000 ?>"
         data-freq="<?= esc($activePopup['frequency'] ?? 'once_per_day') ?>"
         data-desk="<?= (int) ($activePopup['show_desktop'] ?? 1) ?>"
         data-mob="<?= (int) ($activePopup['show_mobile'] ?? 1) ?>">
        <div class="modal-dialog modal-dialog-centered <?= ! empty($activePopup['image_path']) ? 'modal-lg' : '' ?>">
            <div class="modal-content border-0 shadow-lg overflow-hidden rounded-1"
                 style="background-color:<?= esc($activePopup['bg_color'] ?? '#F8F6F2') ?>;color:<?= esc($activePopup['text_color'] ?? '#151515') ?>;border-top:3px solid var(--lp-accent) !important;">
                <button type="button" class="btn-close position-absolute top-0 end-0 m-3 z-3" data-bs-dismiss="modal" aria-label="Tutup"></button>
                <div class="row g-0 align-items-center">
                    <?php if (! empty($activePopup['image_path'])): ?>
                        <div class="col-md-5 d-none d-md-block">
                            <img src="<?= media_url($activePopup['image_path']) ?>" alt="<?= esc($activePopup['title']) ?>" class="w-100" style="height:380px;object-fit:cover;">
                        </div>
                    <?php endif; ?>
                    <div class="<?= ! empty($activePopup['image_path']) ? 'col-md-7' : 'col-12' ?> p-4 p-lg-5 text-center text-md-start">
                        <?php if (! empty($activePopup['subtitle'])): ?>
                            <div class="lp-eyebrow mb-2"><?= esc($activePopup['subtitle']) ?></div>
                        <?php endif; ?>
                        <h3 class="h2 font-serif fw-bold mb-2" style="color:inherit;"><?= esc($activePopup['title']) ?></h3>
                        <?php if (! empty($activePopup['description'])): ?>
                            <p class="small mb-3" style="opacity:0.84;"><?= esc($activePopup['description']) ?></p>
                        <?php endif; ?>
                        <?php if (! empty($activePopup['coupon_code'])): ?>
                            <div class="d-inline-flex align-items-center gap-2 px-3 py-2 mb-3 border rounded-1 bg-white text-dark">
                                <span class="small text-muted">Kode:</span>
                                <strong class="font-monospace" style="letter-spacing:0.1em;"><?= esc($activePopup['coupon_code']) ?></strong>
                                <button type="button" class="btn btn-sm btn-link p-0 text-dark" onclick="navigator.clipboard.writeText('<?= esc($activePopup['coupon_code'], 'js') ?>');this.innerHTML='<i class=\'bi bi-check2 text-success\'></i>';" title="Salin Kode"><i class="bi bi-clipboard"></i></button>
                            </div>
                        <?php endif; ?>
                        <?php if (($activePopup['popup_type'] ?? '') === 'newsletter'): ?>
                            <form action="<?= base_url('newsletter/subscribe') ?>" method="post" class="d-flex gap-2">
                                <?= csrf_field() ?>
                                <input type="email" name="email" required class="form-control form-control-sm" placeholder="Masukkan email Anda...">
                                <button type="submit" class="btn btn-gold btn-sm px-3"><?= esc($activePopup['cta_text'] ?: 'Daftar') ?></button>
                            </form>
                        <?php elseif (! empty($activePopup['cta_text'])): ?>
                            <div>
                                <a href="<?= menu_href($activePopup['cta_url'] ?? '/catalog') ?>" class="btn btn-luxury px-4">
                                    <?= esc($activePopup['cta_text']) ?>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/js/storefront.js?v=' . (@filemtime(FCPATH . 'assets/js/storefront.js') ?: '2')) ?>"></script>
<script>
(function () {
    // 1. Multi-Announcement Rotator
    const annBar = document.getElementById('lpAnnouncementBar');
    if (annBar) {
        const slides = annBar.querySelectorAll('.lp-ann-slide');
        if (slides.length > 1) {
            let cur = 0;
            const interval = parseInt(annBar.getAttribute('data-interval') || '5000', 10);
            setInterval(() => {
                slides[cur].classList.add('d-none');
                cur = (cur + 1) % slides.length;
                slides[cur].classList.remove('d-none');
                annBar.style.backgroundColor = slides[cur].getAttribute('data-bg') || '#151515';
                annBar.style.color = slides[cur].getAttribute('data-fg') || '#F8F6F2';
            }, interval);
        }
    }

    // 2. Non-Intrusive Frequency-Gated Promotional Popup
    const popEl = document.getElementById('lpPromoPopupModal');
    if (popEl && window.bootstrap) {
        const isMobile = window.innerWidth < 768;
        const allowDesk = popEl.getAttribute('data-desk') === '1';
        const allowMob = popEl.getAttribute('data-mob') === '1';
        if ((isMobile && !allowMob) || (!isMobile && !allowDesk)) return;

        const pid = popEl.getAttribute('data-popup-id');
        const freq = popEl.getAttribute('data-freq') || 'once_per_day';
        const delay = parseInt(popEl.getAttribute('data-delay') || '5000', 10);
        const key = 'lp_promo_popup_seen_' + pid;

        let shouldShow = true;
        try {
            if (freq === 'once_per_session') {
                shouldShow = !sessionStorage.getItem(key);
            } else {
                const last = parseInt(localStorage.getItem(key) || '0', 10);
                if (last > 0) {
                    if (freq === 'once_ever') shouldShow = false;
                    else if (freq === 'once_per_day' && (Date.now() - last) < 86400000) shouldShow = false;
                    else if (freq === 'once_per_week' && (Date.now() - last) < 604800000) shouldShow = false;
                }
            }
        } catch (e) {}

        if (shouldShow) {
            setTimeout(() => {
                const modal = new bootstrap.Modal(popEl);
                modal.show();
                try {
                    if (freq === 'once_per_session') sessionStorage.setItem(key, '1');
                    else localStorage.setItem(key, String(Date.now()));
                } catch (e) {}
            }, delay);
        }
    }
})();
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
