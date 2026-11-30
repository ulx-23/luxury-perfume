<?php

namespace App\Database\Seeds;

use App\Services\LandingPageService;
use App\Services\SettingService;
use App\Services\ThemeService;
use CodeIgniter\Database\Seeder;

class LandingPageCmsSeeder extends Seeder
{
    public function run()
    {
        $db  = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        $lpService    = new LandingPageService();
        $themeService = new ThemeService();
        $catalog      = $lpService->getSectionCatalog();

        // 1. Ensure Active Default Website Theme
        if ($db->tableExists('website_themes')) {
            $existingTheme = $db->table('website_themes')->where('theme_slug', 'lessence-signature')->get()->getRowArray();
            $defaultTheme  = $themeService->getDefaults();
            if (! $existingTheme) {
                $db->table('website_themes')->insert([
                    'theme_name'               => 'L\'ESSENCE Signature Haute Parfumerie',
                    'theme_slug'               => 'lessence-signature',
                    'configuration_json'       => json_encode($defaultTheme, JSON_UNESCAPED_UNICODE),
                    'draft_configuration_json' => null,
                    'is_active'                => 1,
                    'updated_by'               => 1,
                    'created_at'               => $now,
                    'updated_at'               => $now,
                ]);
            }
            $themeService->invalidateCache();
        }

        // 2. Seed Home Landing Page & Complete 12-Section Editorial Layout
        if ($db->tableExists('landing_pages') && $db->tableExists('landing_page_sections')) {
            $home = $db->table('landing_pages')->where('slug', 'home')->get()->getRowArray();
            if (! $home) {
                $db->table('landing_pages')->insert([
                    'name'                    => 'Homepage Utama L\'ESSENCE',
                    'slug'                    => 'home',
                    'status'                  => 'published',
                    'published_version'       => 1,
                    'has_unpublished_changes' => 0,
                    'draft_sections_json'     => null,
                    'published_by'            => 1,
                    'published_at'            => $now,
                    'created_at'              => $now,
                    'updated_at'              => $now,
                ]);
                $pageId = (int) $db->insertID();
            } else {
                $pageId = (int) $home['id'];
            }

            $existingCount = $db->table('landing_page_sections')->where('landing_page_id', $pageId)->countAllResults();
            if ($existingCount === 0) {
                $seedSections = [
                    [
                        'section_type' => 'hero_banner',
                        'section_name' => 'Hero Banner Utama',
                        'section_key'  => 'hero_main',
                        'config'       => array_merge($catalog['hero_banner']['defaults'], [
                            'subtitle'           => 'HAUTE PARFUMERIE — PARIS • GRASSE • JAKARTA',
                            'heading'            => 'L\'Art du Parfum Contemporain',
                            'description'        => 'Kurasi Extrait de Parfum dan Eau de Parfum berkarakter abadi yang diracik dari konsentrat Oud, Rose de Mai, dan botani langka.',
                            'desktop_image'      => 'uploads/banners/hero-1.webp',
                            'product_image'      => 'uploads/products/oud-velours.webp',
                            'cta_text'           => 'Jelajahi Koleksi',
                            'cta_url'            => '/catalog',
                            'secondary_cta_text' => 'Lihat Koleksi Eksklusif',
                            'secondary_cta_url'  => '/catalog?category=parfum-premium',
                        ]),
                    ],
                    [
                        'section_type' => 'brand_introduction',
                        'section_name' => 'Brand Introduction',
                        'section_key'  => 'brand_intro',
                        'config'       => $catalog['brand_introduction']['defaults'],
                    ],
                    [
                        'section_type' => 'featured_categories',
                        'section_name' => 'Featured Categories',
                        'section_key'  => 'featured_categories',
                        'config'       => $catalog['featured_categories']['defaults'],
                    ],
                    [
                        'section_type' => 'product_collection',
                        'section_name' => 'Signature Collection',
                        'section_key'  => 'signature_collection',
                        'config'       => array_merge($catalog['product_collection']['defaults'], [
                            'subtitle'       => 'MAISON CURATIONS',
                            'title'          => 'Signature Collection',
                            'product_source' => 'featured',
                            'limit'          => 4,
                            'cta_text'       => 'Lihat Koleksi Signature',
                            'cta_url'        => '/catalog',
                        ]),
                    ],
                    [
                        'section_type' => 'product_collection',
                        'section_name' => 'Best Seller Products',
                        'section_key'  => 'best_sellers',
                        'config'       => array_merge($catalog['product_collection']['defaults'], [
                            'subtitle'       => 'MOST COVETED',
                            'title'          => 'Best Seller Parfums',
                            'product_source' => 'bestsellers',
                            'limit'          => 4,
                            'bg_color'       => '#FFFFFF',
                            'cta_text'       => 'Lihat Terlaris',
                            'cta_url'        => '/catalog?sort=bestseller',
                        ]),
                    ],
                    [
                        'section_type' => 'promotional_banner',
                        'section_name' => 'Promotional Banner',
                        'section_key'  => 'seasonal_promo',
                        'config'       => $catalog['promotional_banner']['defaults'],
                    ],
                    [
                        'section_type' => 'fragrance_notes',
                        'section_name' => 'Fragrance Guide & Notes',
                        'section_key'  => 'fragrance_guide',
                        'config'       => $catalog['fragrance_notes']['defaults'],
                    ],
                    [
                        'section_type' => 'product_collection',
                        'section_name' => 'New Arrivals',
                        'section_key'  => 'new_arrivals',
                        'config'       => array_merge($catalog['product_collection']['defaults'], [
                            'subtitle'       => 'RECENT CREATIONS',
                            'title'          => 'Kreasi Parfum Terbaru',
                            'product_source' => 'newest',
                            'limit'          => 4,
                            'cta_text'       => 'Lihat Rilis Baru',
                            'cta_url'        => '/catalog?sort=newest',
                        ]),
                    ],
                    [
                        'section_type' => 'brand_collection',
                        'section_name' => 'Brand Collection',
                        'section_key'  => 'maison_brands',
                        'config'       => $catalog['brand_collection']['defaults'],
                    ],
                    [
                        'section_type' => 'testimonials',
                        'section_name' => 'Client Testimonials',
                        'section_key'  => 'client_testimonials',
                        'config'       => $catalog['testimonials']['defaults'],
                    ],
                    [
                        'section_type' => 'journal',
                        'section_name' => 'Journal & Articles',
                        'section_key'  => 'fragrance_journal',
                        'config'       => $catalog['journal']['defaults'],
                    ],
                    [
                        'section_type' => 'newsletter',
                        'section_name' => 'Private Circle Newsletter',
                        'section_key'  => 'private_newsletter',
                        'config'       => $catalog['newsletter']['defaults'],
                    ],
                ];

                $revisionSections = [];
                foreach ($seedSections as $idx => $s) {
                    $normCfg = $lpService->normalizeSectionConfig($s['section_type'], $s['config']);
                    $db->table('landing_page_sections')->insert([
                        'landing_page_id'    => $pageId,
                        'section_type'       => $s['section_type'],
                        'section_name'       => $s['section_name'],
                        'section_key'        => $s['section_key'],
                        'configuration_json' => json_encode($normCfg, JSON_UNESCAPED_UNICODE),
                        'sort_order'         => $idx + 1,
                        'is_active'          => 1,
                        'created_at'         => $now,
                        'updated_at'         => $now,
                    ]);
                    $revisionSections[] = [
                        'id'           => (int) $db->insertID(),
                        'section_type' => $s['section_type'],
                        'section_name' => $s['section_name'],
                        'section_key'  => $s['section_key'],
                        'config'       => $normCfg,
                        'sort_order'   => $idx + 1,
                        'is_active'    => 1,
                    ];
                }

                if ($db->tableExists('landing_page_revisions')) {
                    $db->table('landing_page_revisions')->insert([
                        'landing_page_id' => $pageId,
                        'version_number'  => 1,
                        'action_type'     => 'initial',
                        'summary'         => 'Konfigurasi awal L\'ESSENCE Haute Parfumerie (12 section)',
                        'revision_data'   => json_encode([
                            'sections' => $revisionSections,
                            'theme'    => $themeService->getDefaults(),
                        ], JSON_UNESCAPED_UNICODE),
                        'created_by'      => 1,
                        'created_at'      => $now,
                    ]);
                }
            }
            $lpService->invalidateCache();
        }

        // 3. Index Existing Studio Uploads into Media Library
        if ($db->tableExists('media_library')) {
            $folders = ['products', 'banners', 'categories', 'brands', 'logos'];
            foreach ($folders as $folder) {
                $dir = FCPATH . 'uploads/' . $folder;
                if (! is_dir($dir)) {
                    continue;
                }
                $files = scandir($dir) ?: [];
                foreach ($files as $f) {
                    if ($f === '.' || $f === '..') {
                        continue;
                    }
                    $abs = $dir . '/' . $f;
                    if (! is_file($abs)) {
                        continue;
                    }
                    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                    if (! in_array($ext, ['webp', 'jpg', 'jpeg', 'png', 'svg'], true)) {
                        continue;
                    }
                    $relPath = 'uploads/' . $folder . '/' . $f;
                    if ($db->table('media_library')->where('file_path', $relPath)->countAllResults() > 0) {
                        continue;
                    }
                    $width  = null;
                    $height = null;
                    $mime   = $ext === 'svg' ? 'image/svg+xml' : ('image/' . ($ext === 'jpg' ? 'jpeg' : $ext));
                    if ($ext !== 'svg') {
                        $info = @getimagesize($abs);
                        if (is_array($info)) {
                            $width  = (int) ($info[0] ?? 0) ?: null;
                            $height = (int) ($info[1] ?? 0) ?: null;
                            $mime   = $info['mime'] ?? $mime;
                        }
                    }
                    $niceAlt = ucwords(str_replace(['-', '_'], ' ', pathinfo($f, PATHINFO_FILENAME)));
                    $db->table('media_library')->insert([
                        'file_name'     => $f,
                        'original_name' => $f,
                        'file_path'     => $relPath,
                        'webp_path'     => $ext === 'webp' ? $relPath : null,
                        'file_type'     => $mime,
                        'file_ext'      => $ext,
                        'file_size'     => (int) @filesize($abs),
                        'width'         => $width,
                        'height'        => $height,
                        'alt_text'      => 'L\'ESSENCE — ' . $niceAlt,
                        'folder'        => $folder,
                        'uploaded_by'   => 1,
                        'created_at'    => $now,
                        'updated_at'    => $now,
                    ]);
                }
            }
        }

        // 4. Seed Rotating Announcements & Welcome Promotional Popup
        if ($db->tableExists('announcements') && $db->table('announcements')->countAllResults() === 0) {
            $db->table('announcements')->insertBatch([
                [
                    'message'    => 'COMPLIMENTARY INSURED SHIPPING DI ATAS RP 1.500.000 • VOUCHER EKSKLUSIF 15%: WELCOME15',
                    'link_url'   => '/page/halaman-promosi',
                    'bg_color'   => '#151515',
                    'text_color' => '#F8F6F2',
                    'start_date' => null,
                    'end_date'   => null,
                    'sort_order' => 1,
                    'is_active'  => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'message'    => 'ATELIER GIFT WRAPPING & SAMPEL VIAL GRATIS UNTUK SETIAP PEMBELIAN EXTRAIT DE PARFUM',
                    'link_url'   => '/catalog?category=parfum-premium',
                    'bg_color'   => '#38291F',
                    'text_color' => '#F8F6F2',
                    'start_date' => null,
                    'end_date'   => null,
                    'sort_order' => 2,
                    'is_active'  => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }

        if ($db->tableExists('promotional_popups') && $db->table('promotional_popups')->countAllResults() === 0) {
            $db->table('promotional_popups')->insert([
                'title'           => 'Privilège Welcome Invitation',
                'subtitle'        => 'L\'ESSENCE PRIVATE BOUTIQUE',
                'description'     => 'Nikmati potongan istimewa 15% untuk pesanan parfum pertama Anda menggunakan kode voucher eksklusif di bawah ini.',
                'popup_type'      => 'welcome_discount',
                'image_path'      => 'uploads/products/oud-velours.webp',
                'cta_text'        => 'Jelajahi Koleksi',
                'cta_url'         => '/catalog',
                'coupon_code'     => 'WELCOME15',
                'bg_color'        => '#F8F6F2',
                'text_color'      => '#151515',
                'delay_seconds'   => 6,
                'frequency'       => 'once_per_day',
                'target_audience' => 'all',
                'show_desktop'    => 1,
                'show_mobile'     => 1,
                'start_date'      => null,
                'end_date'        => null,
                'is_active'       => 1,
                'created_at'      => $now,
                'updated_at'      => $now,
            ]);
        }

        // 5. Extended Header & Footer Settings Defaults
        $extSettings = [
            'header_bg_color'           => '#FFFFFF',
            'header_text_color'         => '#151515',
            'header_sticky'             => '1',
            'header_transparent'        => '0',
            'header_show_search'        => '1',
            'header_show_wishlist'      => '1',
            'header_show_cart'          => '1',
            'header_show_account'       => '1',
            'announcement_rotation_sec' => '5',
            'logo_mobile'               => 'uploads/logos/logo-header.svg',
            'logo_alt'                  => 'uploads/logos/logo-footer.svg',
            'logo_small'                => 'uploads/logos/favicon.svg',
            'footer_bg_color'           => '#151515',
            'footer_text_color'         => '#A9A39A',
            'footer_shipping_info'      => 'Pengiriman berasuransi ke 34 provinsi Indonesia dengan perlindungan termal.',
            'footer_payment_badges'     => 'Midtrans Snap,QRIS,Virtual Account,E-Wallet,COD',
            'footer_columns_json'       => json_encode([
                [
                    'title' => 'Koleksi',
                    'links' => [
                        ['label' => 'Semua Parfum',        'url' => '/catalog'],
                        ['label' => 'Extrait de Parfum',   'url' => '/catalog?category=parfum-premium'],
                        ['label' => 'Koleksi Parfum Arab', 'url' => '/catalog?category=parfum-arab'],
                        ['label' => 'Direktori Brand',     'url' => '/brands'],
                        ['label' => 'Jurnal Aroma',        'url' => '/blog'],
                    ],
                ],
                [
                    'title' => 'Layanan & Kebijakan',
                    'links' => [
                        ['label' => 'Lacak Pesanan',          'url' => '/track-order'],
                        ['label' => 'Tentang Kami',           'url' => '/page/tentang-kami'],
                        ['label' => 'Hubungi Kami',           'url' => '/page/hubungi-kami'],
                        ['label' => 'FAQ',                    'url' => '/page/faq'],
                        ['label' => 'Kebijakan Pengiriman',   'url' => '/page/kebijakan-pengiriman'],
                        ['label' => 'Kebijakan Pengembalian', 'url' => '/page/kebijakan-pengembalian'],
                        ['label' => 'Kebijakan Privasi',      'url' => '/page/kebijakan-privasi'],
                        ['label' => 'Syarat & Ketentuan',     'url' => '/page/syarat-dan-ketentuan'],
                    ],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ];

        $settingService = new SettingService();
        $currentAll     = $settingService->getAll(false);
        $missingOnly    = [];
        foreach ($extSettings as $k => $v) {
            if (! array_key_exists($k, $currentAll)) {
                $missingOnly[$k] = $v;
            }
        }
        if (! empty($missingOnly)) {
            $settingService->setMany($missingOnly, 'website_cms', 1);
        }
    }
}
