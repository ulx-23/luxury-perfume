<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Atelier Dashboard') ?> — <?= esc($siteSettings['store_name'] ?? 'L\'ESSENCE') ?></title>
    <link rel="icon" href="<?= media_url($siteSettings['favicon'] ?? 'uploads/logos/favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/admin.css?v=' . (@filemtime(FCPATH . 'assets/css/admin.css') ?: '2')) ?>" rel="stylesheet">
    <?= $this->renderSection('styles') ?>
</head>
<body>
<?php $nav = $adminNav ?? 'dashboard'; ?>
<div class="d-flex">
    <!-- L'ESSENCE Atelier Sidebar (RBAC Aware) -->
    <aside class="adm-sidebar" id="admSidebar">
        <div class="adm-brand d-flex justify-content-between align-items-center">
            <div>
                <div class="font-serif fs-4 fw-bold text-white lh-1" style="letter-spacing:0.16em;"><?= esc($siteSettings['store_name'] ?? 'L\'ESSENCE') ?></div>
                <div class="mt-1" style="font-size:0.65rem;letter-spacing:0.2em;text-transform:uppercase;color:#C6A36B;">
                    <?= esc($currentUser['role_display_name'] ?? 'Atelier Admin') ?>
                </div>
            </div>
            <button class="btn btn-sm btn-dark d-lg-none" onclick="document.getElementById('admSidebar').classList.remove('show')"><i class="bi bi-x-lg"></i></button>
        </div>

        <div class="pb-4">
            <div class="adm-nav-group">Executive</div>
            <a href="<?= base_url('admin') ?>" class="adm-link <?= $nav === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2"></i> Overview & Analytics
            </a>

            <?php if (has_permission('manage_orders') || has_permission('manage_shipments')): ?>
                <div class="adm-nav-group">Commerce & Fulfillment</div>
                <a href="<?= base_url('admin/orders') ?>" class="adm-link <?= $nav === 'orders' ? 'active' : '' ?>">
                    <i class="bi bi-receipt-cutoff"></i> Order Management
                </a>
            <?php endif; ?>

            <?php if (has_permission('manage_products') || has_permission('manage_categories') || has_permission('manage_brands') || has_permission('manage_inventory')): ?>
                <div class="adm-nav-group">Fragrance Vault</div>
                <?php if (has_permission('manage_products')): ?>
                    <a href="<?= base_url('admin/products') ?>" class="adm-link <?= $nav === 'products' ? 'active' : '' ?>">
                        <i class="bi bi-droplet-half"></i> Products & Variants
                    </a>
                <?php endif; ?>
                <?php if (has_permission('manage_categories')): ?>
                    <a href="<?= base_url('admin/categories') ?>" class="adm-link <?= $nav === 'categories' ? 'active' : '' ?>">
                        <i class="bi bi-tags"></i> Categories
                    </a>
                <?php endif; ?>
                <?php if (has_permission('manage_brands')): ?>
                    <a href="<?= base_url('admin/brands') ?>" class="adm-link <?= $nav === 'brands' ? 'active' : '' ?>">
                        <i class="bi bi-award"></i> Maisons & Brands
                    </a>
                <?php endif; ?>
                <?php if (has_permission('manage_inventory')): ?>
                    <a href="<?= base_url('admin/inventory') ?>" class="adm-link <?= $nav === 'inventory' ? 'active' : '' ?>">
                        <i class="bi bi-boxes"></i> Inventory & Reservations
                    </a>
                <?php endif; ?>
            <?php endif; ?>

            <?php if (has_permission('manage_promotions') || has_permission('manage_reviews') || has_permission('manage_customers')): ?>
                <div class="adm-nav-group">Clientele & Campaigns</div>
                <?php if (has_permission('manage_promotions')): ?>
                    <a href="<?= base_url('admin/coupons') ?>" class="adm-link <?= $nav === 'coupons' ? 'active' : '' ?>">
                        <i class="bi bi-ticket-perforated"></i> Vouchers & Promos
                    </a>
                    <a href="<?= base_url('admin/banners') ?>" class="adm-link <?= $nav === 'banners' ? 'active' : '' ?>">
                        <i class="bi bi-images"></i> Hero & Promo Banners
                    </a>
                <?php endif; ?>
                <?php if (has_permission('manage_reviews')): ?>
                    <a href="<?= base_url('admin/reviews') ?>" class="adm-link <?= $nav === 'reviews' ? 'active' : '' ?>">
                        <i class="bi bi-star-half"></i> Review Moderation
                    </a>
                <?php endif; ?>
                <?php if (has_permission('manage_customers')): ?>
                    <a href="<?= base_url('admin/customers') ?>" class="adm-link <?= $nav === 'customers' ? 'active' : '' ?>">
                        <i class="bi bi-people"></i> Registered Customers
                    </a>
                <?php endif; ?>
            <?php endif; ?>

            <?php if (has_permission('view_reports')): ?>
                <div class="adm-nav-group">Intelligence</div>
                <a href="<?= base_url('admin/reports') ?>" class="adm-link <?= $nav === 'reports' ? 'active' : '' ?>">
                    <i class="bi bi-file-earmark-bar-graph"></i> Reports (PDF / Excel)
                </a>
            <?php endif; ?>

            <?php if (has_permission('manage_landing_page') || has_permission('manage_settings') || has_permission('manage_cms') || has_permission('manage_promotions')): ?>
                <div class="adm-nav-group">Website Management</div>
                <?php if (has_permission('manage_landing_page')): ?>
                    <a href="<?= base_url('admin/website/builder') ?>" class="adm-link <?= $nav === 'ws_builder' ? 'active' : '' ?>">
                        <i class="bi bi-layout-wtf"></i> Landing Page Builder
                    </a>
                <?php endif; ?>
                <?php if (has_permission('manage_promotions')): ?>
                    <a href="<?= base_url('admin/banners') ?>" class="adm-link <?= $nav === 'banners' ? 'active' : '' ?>">
                        <i class="bi bi-images"></i> Hero & Banner
                    </a>
                <?php endif; ?>
                <?php if (has_permission('manage_landing_page')): ?>
                    <a href="<?= base_url('admin/website/sections') ?>" class="adm-link <?= $nav === 'ws_sections' ? 'active' : '' ?>">
                        <i class="bi bi-view-stacked"></i> Homepage Sections
                    </a>
                    <a href="<?= base_url('admin/website/theme') ?>" class="adm-link <?= $nav === 'ws_theme' ? 'active' : '' ?>">
                        <i class="bi bi-palette2"></i> Theme & Appearance
                    </a>
                    <a href="<?= base_url('admin/website/header') ?>" class="adm-link <?= $nav === 'ws_header' ? 'active' : '' ?>">
                        <i class="bi bi-layout-sidebar-inset"></i> Header Settings
                    </a>
                    <a href="<?= base_url('admin/website/footer') ?>" class="adm-link <?= $nav === 'ws_footer' ? 'active' : '' ?>">
                        <i class="bi bi-layout-three-columns"></i> Footer Settings
                    </a>
                <?php endif; ?>
                <?php if (has_permission('manage_cms')): ?>
                    <a href="<?= base_url('admin/menus') ?>" class="adm-link <?= $nav === 'menus' ? 'active' : '' ?>">
                        <i class="bi bi-list-nested"></i> Navigation Management
                    </a>
                <?php endif; ?>
                <?php if (has_permission('manage_landing_page')): ?>
                    <a href="<?= base_url('admin/website/popups') ?>" class="adm-link <?= $nav === 'ws_popups' ? 'active' : '' ?>">
                        <i class="bi bi-megaphone"></i> Popup & Announcement
                    </a>
                    <a href="<?= base_url('admin/website/seo') ?>" class="adm-link <?= $nav === 'ws_seo' ? 'active' : '' ?>">
                        <i class="bi bi-search-heart"></i> SEO Settings
                    </a>
                    <a href="<?= base_url('admin/website/media') ?>" class="adm-link <?= $nav === 'ws_media' ? 'active' : '' ?>">
                        <i class="bi bi-collection-play"></i> Media Library
                    </a>
                    <a href="<?= base_url('admin/website/preview?mode=draft') ?>" target="_blank" class="adm-link">
                        <i class="bi bi-eye"></i> Preview Website <i class="bi bi-box-arrow-up-right ms-auto" style="font-size:0.68rem;"></i>
                    </a>
                <?php endif; ?>
            <?php endif; ?>

            <?php if (has_permission('manage_settings') || has_permission('manage_payments') || has_permission('manage_cms')): ?>
                <div class="adm-nav-group">Store & Payment Config</div>
                <?php if (has_permission('manage_cms')): ?>
                    <a href="<?= base_url('admin/pages') ?>" class="adm-link <?= $nav === 'pages' ? 'active' : '' ?>">
                        <i class="bi bi-journal-richtext"></i> Pages & Journal
                    </a>
                <?php endif; ?>
                <?php if (has_permission('manage_settings')): ?>
                    <a href="<?= base_url('admin/settings') ?>" class="adm-link <?= $nav === 'settings' ? 'active' : '' ?>">
                        <i class="bi bi-sliders2"></i> Store & Shipping Rates
                    </a>
                <?php endif; ?>
                <?php if (has_permission('manage_payments')): ?>
                    <a href="<?= base_url('admin/settings/payments') ?>" class="adm-link <?= $nav === 'payments' ? 'active' : '' ?>">
                        <i class="bi bi-credit-card-2-front"></i> Midtrans & COD Config
                    </a>
                <?php endif; ?>
            <?php endif; ?>

            <?php if (($currentUser['role_name'] ?? '') === 'super_admin' || has_permission('manage_admins') || has_permission('manage_system')): ?>
                <div class="adm-nav-group">Super Administrator</div>
                <a href="<?= base_url('admin/staff') ?>" class="adm-link <?= $nav === 'staff' ? 'active' : '' ?>">
                    <i class="bi bi-shield-lock"></i> Staff & RBAC Matrix
                </a>
                <a href="<?= base_url('admin/system') ?>" class="adm-link <?= $nav === 'system' ? 'active' : '' ?>">
                    <i class="bi bi-hdd-stack"></i> Audit Logs & SQL Backup
                </a>
            <?php endif; ?>
        </div>
    </aside>

    <!-- Main Workspace -->
    <div class="flex-grow-1 min-vh-100 d-flex flex-column" style="min-width: 0;">
        <?php
        $uFullName = trim((string) ($currentUser['full_name'] ?? 'Administrator'));
        $uRoleName = trim((string) ($currentUser['role_display_name'] ?? 'Atelier Admin'));
        $uEmail    = trim((string) ($currentUser['email'] ?? ''));
        $words     = preg_split('/\s+/', $uFullName) ?: [];
        $initials  = '';
        foreach (array_slice($words, 0, 2) as $w) {
            if ($w !== '') {
                $initials .= mb_strtoupper(mb_substr($w, 0, 1));
            }
        }
        if ($initials === '') {
            $initials = 'LA';
        }
        $uSubline = (mb_strtolower($uFullName) === mb_strtolower($uRoleName) && $uEmail !== '')
            ? $uEmail
            : $uRoleName;
        ?>
        <header class="adm-topbar d-flex justify-content-between align-items-center sticky-top">
            <div class="d-flex align-items-center gap-3">
                <button class="adm-mobile-toggle d-lg-none" type="button" onclick="document.getElementById('admSidebar').classList.toggle('show')" aria-label="Buka Menu Navigasi">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <div class="adm-eyebrow d-none d-sm-block">Atelier Workspace &bull; <?= esc(date('d M Y')) ?></div>
                    <h1 class="h4 font-serif fw-bold mb-0 lh-1"><?= esc($pageTitle ?? 'Atelier Overview') ?></h1>
                </div>
            </div>

            <div class="adm-topbar-actions">
                <!-- Storefront Live Link -->
                <a href="<?= base_url() ?>" target="_blank" rel="noopener" class="adm-btn-boutique" title="Buka halaman pelanggan di tab baru">
                    <i class="bi bi-shop adm-boutique-icon"></i>
                    <span class="d-none d-sm-inline">Lihat Butik</span>
                    <i class="bi bi-arrow-up-right adm-boutique-ext"></i>
                </a>

                <div class="adm-topbar-divider d-none d-sm-block"></div>

                <!-- Executive Profile Dropdown -->
                <div class="dropdown">
                    <button class="adm-profile-chip" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="adm-avatar">
                            <?= esc($initials) ?>
                            <span class="adm-avatar-status" title="Sesi Aktif"></span>
                        </span>
                        <span class="adm-profile-meta d-none d-md-block">
                            <span class="d-block adm-profile-name"><?= esc($uFullName) ?></span>
                            <span class="d-block adm-profile-sub"><?= esc($uSubline) ?></span>
                        </span>
                        <i class="bi bi-chevron-down adm-profile-caret d-none d-md-inline"></i>
                    </button>

                    <div class="dropdown-menu dropdown-menu-end adm-dropdown-menu">
                        <div class="adm-dropdown-header">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="adm-role-pill">
                                    <i class="bi bi-shield-check"></i> <?= esc($uRoleName) ?>
                                </span>
                            </div>
                            <div class="fw-semibold text-dark" style="font-size:0.86rem;"><?= esc($uFullName) ?></div>
                            <?php if ($uEmail !== ''): ?>
                                <div class="text-muted text-truncate" style="font-size:0.74rem;"><?= esc($uEmail) ?></div>
                            <?php endif; ?>
                        </div>

                        <a class="dropdown-item" href="<?= base_url() ?>" target="_blank" rel="noopener">
                            <i class="bi bi-globe2"></i>
                            <span>Buka Storefront Publik</span>
                        </a>

                        <?php if (has_permission('manage_settings')): ?>
                            <a class="dropdown-item" href="<?= base_url('admin/settings') ?>">
                                <i class="bi bi-sliders2"></i>
                                <span>Pengaturan Brand & Tema</span>
                            </a>
                        <?php endif; ?>

                        <?php if (($currentUser['role_name'] ?? '') === 'super_admin' || has_permission('manage_admins')): ?>
                            <a class="dropdown-item" href="<?= base_url('admin/staff') ?>">
                                <i class="bi bi-shield-lock"></i>
                                <span>Manajemen Staf & RBAC</span>
                            </a>
                        <?php endif; ?>

                        <?php if (($currentUser['role_name'] ?? '') === 'super_admin' || has_permission('manage_system')): ?>
                            <a class="dropdown-item" href="<?= base_url('admin/system') ?>">
                                <i class="bi bi-hdd-stack"></i>
                                <span>Audit Log & Backup SQL</span>
                            </a>
                        <?php endif; ?>

                        <hr class="dropdown-divider my-1" style="border-color:#EFECE6;">

                        <form action="<?= base_url('logout') ?>" method="post" class="m-0">
                            <?= csrf_field() ?>
                            <button type="submit" class="dropdown-item adm-item-danger w-100 text-start">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Keluar dari Sesi Admin</span>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Harmonized Quick Sign-Out Button -->
                <form action="<?= base_url('logout') ?>" method="post" class="m-0">
                    <?= csrf_field() ?>
                    <button type="submit" class="adm-btn-signout" title="Keluar Sesi">
                        <i class="bi bi-power"></i>
                    </button>
                </form>
            </div>
        </header>

        <div class="p-3 p-md-4 flex-grow-1">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 rounded-1 shadow-sm small">
                    <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 rounded-1 shadow-sm small">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
