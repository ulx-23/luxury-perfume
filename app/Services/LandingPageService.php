<?php

namespace App\Services;

use App\Models\BannerModel;
use App\Models\BrandModel;
use App\Models\CategoryModel;
use App\Models\LandingPageModel;
use App\Models\LandingPageRevisionModel;
use App\Models\LandingPageSectionModel;
use App\Models\PageModel;
use App\Models\ProductModel;
use App\Models\TestimonialModel;

class LandingPageService
{
    public const CACHE_PUBLISHED_HOME = 'lp_cms_published_home_v1';

    /**
     * Authoritative Section Catalog & Default Schemas (Sections 4.1 - 4.11)
     */
    public function getSectionCatalog(): array
    {
        return [
            'hero_banner' => [
                'label'       => 'Hero Banner',
                'icon'        => 'bi-aspect-ratio',
                'description' => 'Banner utama beresolusi tinggi dengan pilihan layout editorial, split, atau full background.',
                'defaults'    => [
                    'subtitle'          => 'HAUTE PARFUMERIE COLLECTION',
                    'heading'           => 'L\'Art du Parfum Contemporain',
                    'description'       => 'Eksplorasi komposisi Extrait de Parfum dan Eau de Parfum langka yang diracik dari bahan alami terbaik Grasse, Timur Tengah, dan Nusantara.',
                    'desktop_image'     => 'uploads/banners/hero-1.webp',
                    'mobile_image'      => '',
                    'product_image'     => 'uploads/products/oud-velours.webp',
                    'layout'            => 'editorial', // full_background | editorial | split_right | split_left | centered
                    'image_position'    => 'center',
                    'text_alignment'    => 'left',
                    'text_color'        => '#F8F6F2',
                    'bg_color'          => '#151515',
                    'overlay_color'     => '#151515',
                    'overlay_opacity'   => 68,
                    'section_height'    => 'medium', // compact | medium | large | fullscreen
                    'content_width'     => 'standard', // narrow | standard | wide
                    'cta_text'          => 'Jelajahi Koleksi',
                    'cta_url'           => '/catalog',
                    'secondary_cta_text'=> 'Koleksi Eksklusif',
                    'secondary_cta_url' => '/catalog?category=parfum-premium',
                    'animation_style'   => 'fade_up',
                    'sync_hero_banners' => 1,
                    'padding_y_desktop' => 0,
                    'padding_y_mobile'  => 0,
                    'mobile_alignment'  => 'left',
                    'hide_desktop'      => 0,
                    'hide_tablet'       => 0,
                    'hide_mobile'       => 0,
                ],
            ],
            'brand_introduction' => [
                'label'       => 'Brand Introduction',
                'icon'        => 'bi-gem',
                'description' => 'Pengenalan filosofi rumah parfum L\'ESSENCE lengkap dengan pilar keaslian opsional.',
                'defaults'    => [
                    'small_heading'        => 'L\'ESSENCE — HAUTE PARFUMERIE',
                    'main_heading'         => 'Discover Your Signature Scent',
                    'description'          => 'Setiap flakon di L\'ESSENCE dipilih melalui kurasi ketat untuk menghadirkan karakter aroma yang mencerminkan kepribadian, keanggunan, dan kehadiran yang tak terlupakan.',
                    'image'                => 'uploads/banners/brand-story.webp',
                    'image_position'       => 'left', // left | right | top | none
                    'alignment'            => 'left',
                    'bg_color'             => '#F8F6F2',
                    'text_color'           => '#151515',
                    'cta_text'             => 'Eksplorasi Koleksi',
                    'cta_url'              => '/catalog',
                    'show_assurance_strip' => 1,
                    'pillars'              => [
                        ['icon' => 'bi-patch-check', 'title' => '100% Authentic',    'subtitle' => 'Batch resmi & garansi keaslian'],
                        ['icon' => 'bi-snow2',       'title' => '18°C Cold Vault',   'subtitle' => 'Penyimpanan suhu terkontrol'],
                        ['icon' => 'bi-gift',        'title' => 'Atelier Packaging', 'subtitle' => 'Kotak linen & perlindungan berlapis'],
                        ['icon' => 'bi-shield-lock', 'title' => 'Midtrans & COD',    'subtitle' => 'Transaksi aman & berasuransi'],
                    ],
                    'padding_y_desktop'    => 72,
                    'padding_y_mobile'     => 44,
                    'mobile_alignment'     => 'left',
                    'hide_desktop'         => 0,
                    'hide_tablet'          => 0,
                    'hide_mobile'          => 0,
                ],
            ],
            'featured_categories' => [
                'label'       => 'Featured Categories',
                'icon'        => 'bi-grid-3x2-gap',
                'description' => 'Menampilkan kategori parfum terkurasi langsung dari database kategori toko.',
                'defaults'    => [
                    'subtitle'          => 'OLFACTORY WARDROBE',
                    'title'             => 'Koleksi Berdasarkan Kategori',
                    'description'       => '',
                    'category_ids'      => [], // empty = all active categories
                    'limit'             => 6,
                    'columns_desktop'   => 6,
                    'columns_tablet'    => 3,
                    'columns_mobile'    => 2,
                    'image_ratio'       => '3:4', // 3:4 | 4:5 | 1:1 | 16:10
                    'card_style'        => 'overlay_luxury', // overlay_luxury | minimal_below | bordered_editorial
                    'sort_by'           => 'sort_order', // sort_order | name_asc | newest
                    'bg_color'          => '#F8F6F2',
                    'text_color'        => '#151515',
                    'cta_text'          => 'Lihat Seluruh Koleksi',
                    'cta_url'           => '/catalog',
                    'padding_y_desktop' => 56,
                    'padding_y_mobile'  => 36,
                    'mobile_alignment'  => 'left',
                    'hide_desktop'      => 0,
                    'hide_tablet'       => 0,
                    'hide_mobile'       => 0,
                ],
            ],
            'product_collection' => [
                'label'       => 'Product Collection',
                'icon'        => 'bi-droplet-half',
                'description' => 'Koleksi parfum dinamis: Best Sellers, New Arrivals, Signature, Diskon, Kategori, Brand, atau pilihan manual.',
                'defaults'    => [
                    'subtitle'          => 'MAISON CURATIONS',
                    'title'             => 'Signature Collection',
                    'description'       => '',
                    'product_source'    => 'featured', // featured | bestsellers | newest | exclusive | discounted | recommended | category | brand | manual
                    'product_ids'       => [],
                    'category_id'       => 0,
                    'brand_id'          => 0,
                    'limit'             => 4,
                    'columns_desktop'   => 4,
                    'columns_tablet'    => 2,
                    'columns_mobile'    => 2,
                    'sort_by'           => 'default', // default | price_asc | price_desc | newest | bestseller | rating
                    'card_style'        => 'atelier_standard', // atelier_standard | minimal_clean | bordered_card
                    'show_price'        => 1,
                    'show_rating'       => 1,
                    'show_discount'     => 1,
                    'show_wishlist'     => 1,
                    'show_add_to_cart'  => 1,
                    'cta_text'          => 'Lihat Semua',
                    'cta_url'           => '/catalog',
                    'bg_color'          => '#F8F6F2',
                    'text_color'        => '#151515',
                    'padding_y_desktop' => 52,
                    'padding_y_mobile'  => 36,
                    'mobile_alignment'  => 'left',
                    'hide_desktop'      => 0,
                    'hide_tablet'       => 0,
                    'hide_mobile'       => 0,
                ],
            ],
            'promotional_banner' => [
                'label'       => 'Promotional Banner',
                'icon'        => 'bi-megaphone',
                'description' => 'Banner kampanye eksklusif dengan dukungan periode tayang otomatis serta gambar desktop & mobile.',
                'defaults'    => [
                    'subtitle'           => 'LIMITED SEASONAL CAMPAIGN',
                    'heading'            => 'Complimentary Discovery Vial & Gift Wrapping',
                    'description'        => 'Nikmati kemasan kado linen bertanda tangan kaligrafi serta gratis ongkos kirim berasuransi untuk pembelian di atas Rp 1.500.000.',
                    'desktop_image'      => 'uploads/banners/promo-1.webp',
                    'mobile_image'       => '',
                    'layout'             => 'boxed_split', // boxed_split | full_bleed | dual_banners
                    'image_position'     => 'right', // right | left | background
                    'bg_color'           => '#E9E1D5',
                    'text_color'         => '#151515',
                    'overlay_color'      => '#F8F6F2',
                    'overlay_opacity'    => 85,
                    'cta_text'           => 'Klaim Penawaran',
                    'cta_url'            => '/page/halaman-promosi',
                    'secondary_cta_text' => '',
                    'secondary_cta_url'  => '',
                    'start_date'         => '',
                    'end_date'           => '',
                    'padding_y_desktop'  => 44,
                    'padding_y_mobile'   => 28,
                    'mobile_alignment'   => 'left',
                    'hide_desktop'       => 0,
                    'hide_tablet'        => 0,
                    'hide_mobile'        => 0,
                ],
            ],
            'brand_collection' => [
                'label'       => 'Brand Collection',
                'icon'        => 'bi-award',
                'description' => 'Showcase rumah parfum internasional dan artisan Nusantara resmi dari database brand.',
                'defaults'    => [
                    'subtitle'          => 'MAISONS DE PARFUM',
                    'title'             => 'Rumah Parfum Resmi L\'ESSENCE',
                    'description'       => '',
                    'brand_ids'         => [],
                    'limit'             => 8,
                    'columns_desktop'   => 4,
                    'columns_tablet'    => 4,
                    'columns_mobile'    => 2,
                    'layout'            => 'grid_cards', // grid_cards | minimal_strip | editorial_showcase
                    'show_logo'         => 1,
                    'show_origin'       => 1,
                    'bg_color'          => '#FFFFFF',
                    'text_color'        => '#151515',
                    'cta_text'          => 'Direktori Brand',
                    'cta_url'           => '/brands',
                    'padding_y_desktop' => 64,
                    'padding_y_mobile'  => 40,
                    'mobile_alignment'  => 'left',
                    'hide_desktop'      => 0,
                    'hide_tablet'       => 0,
                    'hide_mobile'       => 0,
                ],
            ],
            'fragrance_notes' => [
                'label'       => 'Fragrance Guide & Notes',
                'icon'        => 'bi-flower1',
                'description' => 'Panduan visual karakter aroma (Oud, Rose, Amber, Citrus, Woody, Vanilla) yang terhubung ke katalog parfum.',
                'defaults'    => [
                    'subtitle'          => 'OLFACTORY COMPASS',
                    'title'             => 'Temukan Karakter Aroma Anda',
                    'description'       => 'Jelajahi koleksi parfum berdasarkan bahan baku olfaktori utama yang paling selaras dengan kepribadian Anda.',
                    'card_style'        => 'luxury_tile', // luxury_tile | minimal_circle | arch_editorial
                    'columns_desktop'   => 5,
                    'columns_tablet'    => 3,
                    'columns_mobile'    => 2,
                    'bg_color'          => '#151515',
                    'text_color'        => '#F8F6F2',
                    'notes'             => [
                        ['name' => 'Oud',     'family' => 'Resinous & Regal',  'description' => 'Kayu gaharu langka bernuansa hangat, smoky, dan berwibawa.',   'image' => 'uploads/products/oud-velours.webp',       'query' => 'Oud',     'product_id' => 1],
                        ['name' => 'Rose',    'family' => 'Velvet Floral',     'description' => 'Kelopak Rose de Mai Grasse yang romantis dan berlapis.',       'image' => 'uploads/products/rose-imperiale.webp',    'query' => 'Rose',    'product_id' => 2],
                        ['name' => 'Citrus',  'family' => 'Luminous & Crisp',  'description' => 'Kesegaran Bergamot Calabria dan Neroli Mediterania.',          'image' => 'uploads/products/neroli-riviera.webp',    'query' => 'Bergamot','product_id' => 3],
                        ['name' => 'Amber',   'family' => 'Warm & Sensual',    'description' => 'Perpaduan labdanum, benzoin, dan rempah malam yang memikat.',  'image' => 'uploads/products/ambre-nuit.webp',        'query' => 'Amber',   'product_id' => 4],
                        ['name' => 'Woody',   'family' => 'Creamy & Grounded', 'description' => 'Cendana Mysore dan Cedarwood yang tenang serta elegan.',       'image' => 'uploads/products/santal-sacre.webp',      'query' => 'Sandalwood','product_id' => 5],
                    ],
                    'padding_y_desktop' => 68,
                    'padding_y_mobile'  => 44,
                    'mobile_alignment'  => 'center',
                    'hide_desktop'      => 0,
                    'hide_tablet'       => 0,
                    'hide_mobile'       => 0,
                ],
            ],
            'testimonials' => [
                'label'       => 'Testimonials',
                'icon'        => 'bi-chat-quote',
                'description' => 'Ulasan terkurasi dari kolektor dan pelanggan setia L\'ESSENCE.',
                'defaults'    => [
                    'subtitle'          => 'VERIFIED IMPRESSIONS',
                    'title'             => 'Kesan Kolektor L\'ESSENCE',
                    'description'       => '',
                    'testimonial_ids'   => [],
                    'limit'             => 3,
                    'layout'            => 'grid_3', // grid_3 | grid_2 | editorial_highlight
                    'show_rating'       => 1,
                    'show_product'      => 1,
                    'bg_color'          => '#F8F6F2',
                    'text_color'        => '#151515',
                    'padding_y_desktop' => 64,
                    'padding_y_mobile'  => 40,
                    'mobile_alignment'  => 'center',
                    'hide_desktop'      => 0,
                    'hide_tablet'       => 0,
                    'hide_mobile'       => 0,
                ],
            ],
            'journal' => [
                'label'       => 'Journal & Articles',
                'icon'        => 'bi-journal-richtext',
                'description' => 'Artikel edukasi parfum dan panduan olfaktori yang terhubung dengan modul Jurnal Aroma.',
                'defaults'    => [
                    'subtitle'          => 'EDITORIAL & OLFACTORY GUIDE',
                    'title'             => 'Jurnal Aroma L\'ESSENCE',
                    'description'       => '',
                    'article_ids'       => [],
                    'limit'             => 4,
                    'layout'            => 'grid_4', // grid_4 | grid_3 | featured_split
                    'cta_text'          => 'Semua Artikel',
                    'cta_url'           => '/blog',
                    'bg_color'          => '#F8F6F2',
                    'text_color'        => '#151515',
                    'padding_y_desktop' => 56,
                    'padding_y_mobile'  => 36,
                    'mobile_alignment'  => 'left',
                    'hide_desktop'      => 0,
                    'hide_tablet'       => 0,
                    'hide_mobile'       => 0,
                ],
            ],
            'newsletter' => [
                'label'       => 'Newsletter Subscription',
                'icon'        => 'bi-envelope-paper',
                'description' => 'Formulir langganan Private Circle yang menyimpan email pelanggan tervalidasi ke database.',
                'defaults'    => [
                    'eyebrow'           => 'L\'ESSENCE PRIVATE CIRCLE',
                    'heading'           => 'Undangan Koleksi Terbatas & Jurnal Olfaktori',
                    'description'       => 'Berlangganan untuk menerima kurasi rilis terbaru, panduan memilih konsentrasi parfum, dan hak akses voucher eksklusif anggota.',
                    'bg_color'          => '#151515',
                    'text_color'        => '#F8F6F2',
                    'background_image'  => '',
                    'overlay_opacity'   => 82,
                    'layout'            => 'centered_vault', // centered_vault | split_editorial
                    'placeholder_text'  => 'Alamat email Anda...',
                    'button_text'       => 'Daftar',
                    'success_message'   => 'Terima kasih telah bergabung dengan L\'ESSENCE Private Journal.',
                    'padding_y_desktop' => 56,
                    'padding_y_mobile'  => 36,
                    'mobile_alignment'  => 'center',
                    'hide_desktop'      => 0,
                    'hide_tablet'       => 0,
                    'hide_mobile'       => 0,
                ],
            ],
            'custom_content' => [
                'label'       => 'Custom Editorial Content',
                'icon'        => 'bi-layout-text-window-reverse',
                'description' => 'Blok konten fleksibel mendukung rich text aman (anti-XSS), gambar, kolom fitur, tombol, dan embed video resmi.',
                'defaults'    => [
                    'eyebrow'           => 'ATELIER CONCIERGE',
                    'heading'           => 'Konsultasi Aroma Personal Bersama Perfumer Specialist',
                    'rich_text'         => '<p>Bingung menentukan konsentrasi atau karakter notes yang tepat untuk hadiah maupun koleksi pribadi? Tim spesialis olfaktori kami siap memandu Anda secara personal.</p>',
                    'image'             => '',
                    'image_position'    => 'right', // right | left | top | none
                    'video_url'         => '',
                    'columns'           => 3,
                    'columns_items'     => [
                        ['icon' => 'bi-stars',       'title' => 'Kurasi Personal',      'text' => 'Rekomendasi berdasarkan iklim, acara, dan karakter kulit.'],
                        ['icon' => 'bi-box2-heart',  'title' => 'Gift Engraving',       'text' => 'Kartu ucapan kaligrafi & pita satin eksklusif tanpa biaya tambahan.'],
                        ['icon' => 'bi-truck',       'title' => 'Pengiriman Prioritas', 'text' => 'Perlindungan termal berlapis ke seluruh provinsi Indonesia.'],
                    ],
                    'button_text'       => 'Hubungi Concierge',
                    'button_url'        => '/page/hubungi-kami',
                    'alignment'         => 'left',
                    'bg_color'          => '#FFFFFF',
                    'text_color'        => '#151515',
                    'padding_y_desktop' => 60,
                    'padding_y_mobile'  => 40,
                    'mobile_alignment'  => 'left',
                    'hide_desktop'      => 0,
                    'hide_tablet'       => 0,
                    'hide_mobile'       => 0,
                ],
            ],
        ];
    }

    public function getOrCreateHomePage(): array
    {
        $model = new LandingPageModel();
        $page  = $model->findBySlug('home');
        if ($page) {
            return $page;
        }

        $id = $model->insert([
            'name'                    => 'Homepage Utama L\'ESSENCE',
            'slug'                    => 'home',
            'status'                  => 'published',
            'published_version'       => 1,
            'has_unpublished_changes' => 0,
            'published_at'            => date('Y-m-d H:i:s'),
        ]);

        return $model->find((int) $id);
    }

    public function normalizeSectionConfig(string $sectionType, array $rawConfig): array
    {
        $catalog = $this->getSectionCatalog();
        if (! isset($catalog[$sectionType])) {
            $sectionType = 'custom_content';
        }
        $defaults = $catalog[$sectionType]['defaults'];
        $out      = array_merge($defaults, $rawConfig);

        // Sanitize colors
        foreach (['bg_color', 'text_color', 'overlay_color'] as $ck) {
            if (isset($out[$ck]) && $out[$ck] !== '') {
                $out[$ck] = HtmlSanitizerService::sanitizeColor((string) $out[$ck], $defaults[$ck] ?? '#151515');
            }
        }

        // Sanitize URLs
        foreach (['cta_url', 'secondary_cta_url', 'button_url'] as $uk) {
            if (isset($out[$uk])) {
                $out[$uk] = HtmlSanitizerService::sanitizeUrl((string) $out[$uk], $defaults[$uk] ?? '/catalog');
            }
        }

        // Sanitize integer arrays
        foreach (['category_ids', 'product_ids', 'brand_ids', 'testimonial_ids', 'article_ids'] as $idArrKey) {
            if (isset($out[$idArrKey])) {
                $arr = is_array($out[$idArrKey]) ? $out[$idArrKey] : explode(',', (string) $out[$idArrKey]);
                $out[$idArrKey] = array_values(array_unique(array_filter(array_map('intval', $arr), static fn ($v) => $v > 0)));
            }
        }

        // Responsive bounds
        $out['padding_y_desktop'] = max(0, min(160, (int) ($out['padding_y_desktop'] ?? ($defaults['padding_y_desktop'] ?? 56))));
        $out['padding_y_mobile']  = max(0, min(120, (int) ($out['padding_y_mobile'] ?? ($defaults['padding_y_mobile'] ?? 36))));
        $out['hide_desktop']      = ! empty($out['hide_desktop']) ? 1 : 0;
        $out['hide_tablet']       = ! empty($out['hide_tablet']) ? 1 : 0;
        $out['hide_mobile']       = ! empty($out['hide_mobile']) ? 1 : 0;

        if (isset($out['limit'])) {
            $out['limit'] = max(1, min(24, (int) $out['limit']));
        }
        if (isset($out['overlay_opacity'])) {
            $out['overlay_opacity'] = max(0, min(100, (int) $out['overlay_opacity']));
        }

        // Type-specific sanitization
        if ($sectionType === 'custom_content') {
            $out['rich_text'] = HtmlSanitizerService::sanitizeRichHtml((string) ($out['rich_text'] ?? ''));
            $out['video_url'] = HtmlSanitizerService::extractSafeVideoEmbedUrl((string) ($out['video_url'] ?? ''));
            if (isset($out['columns_items']) && is_array($out['columns_items'])) {
                $cleanCols = [];
                foreach (array_slice($out['columns_items'], 0, 8) as $ci) {
                    if (! is_array($ci)) {
                        continue;
                    }
                    $title = trim(strip_tags((string) ($ci['title'] ?? '')));
                    $text  = trim(strip_tags((string) ($ci['text'] ?? '')));
                    if ($title === '' && $text === '') {
                        continue;
                    }
                    $cleanCols[] = [
                        'icon'  => preg_replace('/[^a-zA-Z0-9\-\s]/', '', (string) ($ci['icon'] ?? 'bi-stars')) ?: 'bi-stars',
                        'title' => $title,
                        'text'  => $text,
                    ];
                }
                $out['columns_items'] = $cleanCols;
            }
        }

        if ($sectionType === 'brand_introduction' && isset($out['pillars']) && is_array($out['pillars'])) {
            $cleanPillars = [];
            foreach (array_slice($out['pillars'], 0, 6) as $pl) {
                if (! is_array($pl)) {
                    continue;
                }
                $t = trim(strip_tags((string) ($pl['title'] ?? '')));
                if ($t === '') {
                    continue;
                }
                $cleanPillars[] = [
                    'icon'     => preg_replace('/[^a-zA-Z0-9\-\s]/', '', (string) ($pl['icon'] ?? 'bi-patch-check')) ?: 'bi-patch-check',
                    'title'    => $t,
                    'subtitle' => trim(strip_tags((string) ($pl['subtitle'] ?? ''))),
                ];
            }
            $out['pillars'] = $cleanPillars;
        }

        if ($sectionType === 'fragrance_notes' && isset($out['notes']) && is_array($out['notes'])) {
            $cleanNotes = [];
            foreach (array_slice($out['notes'], 0, 12) as $nt) {
                if (! is_array($nt)) {
                    continue;
                }
                $nName = trim(strip_tags((string) ($nt['name'] ?? '')));
                if ($nName === '') {
                    continue;
                }
                $cleanNotes[] = [
                    'name'        => $nName,
                    'family'      => trim(strip_tags((string) ($nt['family'] ?? ''))),
                    'description' => trim(strip_tags((string) ($nt['description'] ?? ''))),
                    'image'       => trim((string) ($nt['image'] ?? 'uploads/products/oud-velours.webp')),
                    'query'       => trim(strip_tags((string) ($nt['query'] ?? $nName))),
                    'product_id'  => (int) ($nt['product_id'] ?? 0),
                ];
            }
            $out['notes'] = $cleanNotes;
        }

        return $out;
    }

    /**
     * Get live published sections for public visitors (cached & strictly isolated from drafts).
     */
    public function getPublishedSections(string $slug = 'home'): array
    {
        if ($slug === 'home') {
            $cached = cache(self::CACHE_PUBLISHED_HOME);
            if (is_array($cached)) {
                return $cached;
            }
        }

        $page = (new LandingPageModel())->findBySlug($slug);
        if (! $page || ($page['status'] ?? 'published') !== 'published') {
            return [];
        }

        $sections = (new LandingPageSectionModel())->getForPage((int) $page['id'], true);

        if ($slug === 'home') {
            cache()->save(self::CACHE_PUBLISHED_HOME, $sections, 3600);
        }

        return $sections;
    }

    /**
     * Get working sections for the Admin Page Builder (Draft if dirty, otherwise cloned from Published).
     */
    public function getWorkingSections(int $pageId): array
    {
        $page = (new LandingPageModel())->find($pageId);
        if (! $page) {
            return [];
        }

        if (! empty($page['has_unpublished_changes']) && ! empty($page['draft_sections_json'])) {
            $decoded = json_decode((string) $page['draft_sections_json'], true);
            if (is_array($decoded)) {
                return $this->formatWorkingList($decoded);
            }
        }

        $published = (new LandingPageSectionModel())->getForPage($pageId, false);
        return $this->formatWorkingList($published);
    }

    private function formatWorkingList(array $rows): array
    {
        $catalog = $this->getSectionCatalog();
        $out     = [];
        $idx     = 1;
        foreach ($rows as $r) {
            $type = (string) ($r['section_type'] ?? 'custom_content');
            if (! isset($catalog[$type])) {
                continue;
            }
            $rawCfg = $r['config'] ?? (isset($r['configuration_json']) ? json_decode((string) $r['configuration_json'], true) : []);
            $cfg    = $this->normalizeSectionConfig($type, is_array($rawCfg) ? $rawCfg : []);
            $key    = trim((string) ($r['section_key'] ?? ''));
            if ($key === '') {
                $key = $type . '_' . substr(md5(uniqid((string) $idx, true)), 0, 8);
            }
            $out[] = [
                'id'           => (int) ($r['id'] ?? 0),
                'section_type' => $type,
                'section_name' => trim((string) ($r['section_name'] ?? $catalog[$type]['label'])),
                'section_key'  => $key,
                'config'       => $cfg,
                'sort_order'   => $idx,
                'is_active'    => isset($r['is_active']) ? ((int) $r['is_active'] === 1 ? 1 : 0) : 1,
            ];
            $idx++;
        }
        return $out;
    }

    public function saveDraftSections(int $pageId, array $sections, int $userId): array
    {
        $clean = $this->formatWorkingList($sections);
        $json  = json_encode($clean, JSON_UNESCAPED_UNICODE);

        (new LandingPageModel())->update($pageId, [
            'has_unpublished_changes' => 1,
            'draft_sections_json'     => $json,
        ]);

        AuditService::log('save_landing_draft', 'website_cms', 'Menyimpan draft Landing Page Builder (' . count($clean) . ' section)', 'landing_page', $pageId);

        return $clean;
    }

    public function publish(int $pageId, int $userId, string $summary = ''): array
    {
        $db           = db_connect();
        $pageModel    = new LandingPageModel();
        $secModel     = new LandingPageSectionModel();
        $revModel     = new LandingPageRevisionModel();
        $themeService = new ThemeService();

        $page = $pageModel->find($pageId);
        if (! $page) {
            return ['success' => false, 'message' => 'Halaman landing tidak ditemukan.'];
        }

        $working = $this->getWorkingSections($pageId);
        $nextVer = ((int) ($page['published_version'] ?? 0)) + 1;
        $now     = date('Y-m-d H:i:s');

        $db->transStart();

        // Replace live sections atomically
        $secModel->where('landing_page_id', $pageId)->delete();

        foreach ($working as $i => $sec) {
            $secModel->insert([
                'landing_page_id'    => $pageId,
                'section_type'       => $sec['section_type'],
                'section_name'       => $sec['section_name'],
                'section_key'        => $sec['section_key'],
                'configuration_json' => json_encode($sec['config'], JSON_UNESCAPED_UNICODE),
                'sort_order'         => $i + 1,
                'is_active'          => (int) $sec['is_active'],
            ]);
        }

        // Also promote any draft theme configuration if present
        $activeThemeRow = (new \App\Models\WebsiteThemeModel())->getActiveTheme();
        if ($activeThemeRow && ! empty($activeThemeRow['draft_configuration_json'])) {
            $draftTheme = json_decode((string) $activeThemeRow['draft_configuration_json'], true);
            if (is_array($draftTheme)) {
                $themeService->saveTheme($draftTheme, $userId, false);
            }
        }

        // Store immutable revision snapshot
        $snapshot = [
            'sections' => $working,
            'theme'    => $themeService->getPublishedTheme(false),
        ];
        $revModel->insert([
            'landing_page_id' => $pageId,
            'version_number'  => $nextVer,
            'action_type'     => 'publish',
            'summary'         => $summary !== '' ? $summary : ('Publikasi versi v' . $nextVer . ' (' . count($working) . ' section)'),
            'revision_data'   => json_encode($snapshot, JSON_UNESCAPED_UNICODE),
            'created_by'      => $userId,
            'created_at'      => $now,
        ]);

        $pageModel->update($pageId, [
            'status'                  => 'published',
            'published_version'       => $nextVer,
            'has_unpublished_changes' => 0,
            'draft_sections_json'     => null,
            'published_by'            => $userId,
            'published_at'            => $now,
        ]);

        $db->transComplete();

        if (! $db->transStatus()) {
            return ['success' => false, 'message' => 'Transaksi database gagal saat mempublikasikan landing page.'];
        }

        $this->invalidateCache();
        $themeService->invalidateCache();
        (new SettingService())->invalidateCache();

        AuditService::log('publish_landing_page', 'website_cms', 'Mempublikasikan Landing Page v' . $nextVer, 'landing_page', $pageId);

        return ['success' => true, 'version' => $nextVer, 'sections' => $this->getWorkingSections($pageId)];
    }

    public function unpublish(int $pageId, int $userId): void
    {
        (new LandingPageModel())->update($pageId, [
            'status' => 'unpublished',
        ]);
        $this->invalidateCache();
        AuditService::log('unpublish_landing_page', 'website_cms', 'Mengubah status Landing Page menjadi Unpublished', 'landing_page', $pageId);
    }

    public function restoreRevision(int $pageId, int $revisionId, int $userId, bool $publishImmediately = false): array
    {
        $rev = (new LandingPageRevisionModel())
            ->where('landing_page_id', $pageId)
            ->where('id', $revisionId)
            ->first();

        if (! $rev) {
            return ['success' => false, 'message' => 'Data revisi tidak ditemukan.'];
        }

        $data     = json_decode((string) $rev['revision_data'], true);
        $sections = $data['sections'] ?? (is_array($data) ? $data : []);
        $clean    = $this->saveDraftSections($pageId, $sections, $userId);

        if (! empty($data['theme']) && is_array($data['theme'])) {
            (new ThemeService())->saveTheme($data['theme'], $userId, ! $publishImmediately);
        }

        AuditService::log('restore_landing_revision', 'website_cms', 'Memulihkan revisi v' . $rev['version_number'] . ' ke editor', 'landing_page', $pageId);

        if ($publishImmediately) {
            return $this->publish($pageId, $userId, 'Dipulihkan dari revisi v' . $rev['version_number']);
        }

        return ['success' => true, 'sections' => $clean, 'restored_version' => (int) $rev['version_number']];
    }

    public function invalidateCache(): void
    {
        cache()->delete(self::CACHE_PUBLISHED_HOME);
    }

    /**
     * Hydrate live database entities for a single section before rendering.
     */
    public function hydrateSectionData(array $section): array
    {
        $type   = $section['section_type'] ?? 'custom_content';
        $config = $this->normalizeSectionConfig($type, $section['config'] ?? []);
        $data   = [];

        switch ($type) {
            case 'hero_banner':
                $slides = [];
                if (! empty($config['sync_hero_banners'])) {
                    $dbSlides = (new BannerModel())->getActiveByPosition('hero');
                    foreach ($dbSlides as $idx => $b) {
                        if ($idx === 0) {
                            // Primary slide uses the Builder Hero config so edits reflect immediately!
                            continue;
                        }
                        $slides[] = $b;
                    }
                }
                $data['extra_slides'] = $slides;
                break;

            case 'featured_categories':
                $catModel = new CategoryModel();
                $builder  = $catModel->where('is_active', 1);
                if (! empty($config['category_ids'])) {
                    $builder->whereIn('id', $config['category_ids']);
                }
                $sort = $config['sort_by'] ?? 'sort_order';
                if ($sort === 'name_asc') {
                    $builder->orderBy('name', 'ASC');
                } elseif ($sort === 'newest') {
                    $builder->orderBy('id', 'DESC');
                } else {
                    $builder->orderBy('sort_order', 'ASC');
                }
                $data['categories'] = $builder->findAll((int) ($config['limit'] ?? 6));
                break;

            case 'product_collection':
                $data['products'] = $this->queryCollectionProducts($config);
                break;

            case 'promotional_banner':
                // Check optional schedule window
                $now   = time();
                $start = trim((string) ($config['start_date'] ?? ''));
                $end   = trim((string) ($config['end_date'] ?? ''));
                $data['within_schedule'] = true;
                if ($start !== '' && strtotime($start) > $now) {
                    $data['within_schedule'] = false;
                }
                if ($end !== '' && strtotime($end) < $now) {
                    $data['within_schedule'] = false;
                }
                break;

            case 'brand_collection':
                $bModel  = new BrandModel();
                $builder = $bModel->where('is_active', 1);
                if (! empty($config['brand_ids'])) {
                    $builder->whereIn('id', $config['brand_ids']);
                }
                $data['brands'] = $builder->orderBy('is_featured', 'DESC')
                    ->orderBy('sort_order', 'ASC')
                    ->findAll((int) ($config['limit'] ?? 8));
                break;

            case 'fragrance_notes':
                $notes    = $config['notes'] ?? [];
                $prodIds  = array_values(array_filter(array_map(static fn ($n) => (int) ($n['product_id'] ?? 0), $notes)));
                $prodMap  = [];
                if (! empty($prodIds)) {
                    $pModel = new ProductModel();
                    $rows   = $pModel->select('products.id, products.name, products.slug')
                        ->whereIn('products.id', $prodIds)
                        ->where('products.is_active', 1)
                        ->findAll();
                    foreach ($rows as $pr) {
                        $prodMap[(int) $pr['id']] = $pr;
                    }
                }
                $data['linked_products'] = $prodMap;
                break;

            case 'testimonials':
                $tModel  = new TestimonialModel();
                $builder = $tModel->where('is_active', 1);
                if (! empty($config['testimonial_ids'])) {
                    $builder->whereIn('id', $config['testimonial_ids']);
                }
                $data['testimonials'] = $builder->orderBy('sort_order', 'ASC')
                    ->findAll((int) ($config['limit'] ?? 3));
                break;

            case 'journal':
                $pModel  = new PageModel();
                $builder = $pModel->where('page_type', 'article')->where('is_published', 1);
                if (! empty($config['article_ids'])) {
                    $builder->whereIn('id', $config['article_ids']);
                }
                $data['articles'] = $builder->orderBy('published_at', 'DESC')
                    ->orderBy('id', 'DESC')
                    ->findAll((int) ($config['limit'] ?? 4));
                break;
        }

        $section['config'] = $config;
        $section['data']   = $data;

        return $section;
    }

    private function queryCollectionProducts(array $config): array
    {
        $source = (string) ($config['product_source'] ?? 'featured');
        $limit  = max(1, min(24, (int) ($config['limit'] ?? 4)));
        $sort   = (string) ($config['sort_by'] ?? 'default');
        $model  = new ProductModel();

        if ($source === 'manual') {
            $ids = $config['product_ids'] ?? [];
            if (empty($ids)) {
                return [];
            }
            $rows = $model->select('products.*, brands.name as brand_name, brands.slug as brand_slug, categories.name as category_name, categories.slug as category_slug, categories.discount_percent as category_discount_percent')
                ->join('brands', 'brands.id = products.brand_id', 'left')
                ->join('categories', 'categories.id = products.category_id', 'left')
                ->where('products.is_active', 1)
                ->whereIn('products.id', $ids)
                ->findAll($limit);
            return $model->enrichProductsPricing($rows);
        }

        if (in_array($source, ['featured', 'bestsellers', 'newest', 'discounted', 'recommended'], true) && $sort === 'default') {
            return $model->getSectionProducts($source, $limit);
        }

        $builder = $model->select('products.*, brands.name as brand_name, brands.slug as brand_slug, categories.name as category_name, categories.slug as category_slug, categories.discount_percent as category_discount_percent')
            ->join('brands', 'brands.id = products.brand_id', 'left')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.is_active', 1);

        if ($source === 'exclusive') {
            $builder->groupStart()
                ->where('products.concentration', 'Extrait de Parfum')
                ->orWhere('products.is_featured', 1)
                ->groupEnd();
        } elseif ($source === 'category' && ! empty($config['category_id'])) {
            $catId = (int) $config['category_id'];
            $builder->groupStart()
                ->where('products.category_id', $catId)
                ->orWhereIn('products.id', static function ($sub) use ($catId) {
                    $sub->select('product_id')->from('product_category')->where('category_id', $catId);
                })
                ->groupEnd();
        } elseif ($source === 'brand' && ! empty($config['brand_id'])) {
            $builder->where('products.brand_id', (int) $config['brand_id']);
        } elseif ($source === 'discounted') {
            $builder->groupStart()
                ->where('products.discount_price IS NOT NULL AND products.discount_price < products.base_price', null, false)
                ->orWhere('categories.discount_percent >', 0)
                ->groupEnd();
        } elseif ($source === 'featured') {
            $builder->where('products.is_featured', 1);
        }

        switch ($sort) {
            case 'price_asc':
                $builder->orderBy('COALESCE(products.discount_price, products.base_price)', 'ASC', false);
                break;
            case 'price_desc':
                $builder->orderBy('COALESCE(products.discount_price, products.base_price)', 'DESC', false);
                break;
            case 'bestseller':
                $builder->orderBy('products.sold_count', 'DESC');
                break;
            case 'rating':
                $builder->orderBy('products.rating_avg', 'DESC');
                break;
            default:
                $builder->orderBy('products.id', 'DESC');
                break;
        }

        return $model->enrichProductsPricing($builder->findAll($limit));
    }

    /**
     * Render an array of sections into modular HTML safely without eval().
     */
    public function renderSections(array $sections, array $sharedContext = [], bool $isPreviewMode = false): string
    {
        $html        = '';
        $allowedViews = array_keys($this->getSectionCatalog());

        foreach ($sections as $sec) {
            if (empty($sec['is_active'])) {
                continue;
            }
            $type = (string) ($sec['section_type'] ?? '');
            if (! in_array($type, $allowedViews, true)) {
                continue;
            }

            $hydrated = $this->hydrateSectionData($sec);
            if ($type === 'promotional_banner' && empty($hydrated['data']['within_schedule']) && ! $isPreviewMode) {
                continue;
            }

            $cfg = $hydrated['config'];
            $visClasses = [];
            if (! empty($cfg['hide_mobile'])) {
                $visClasses[] = 'd-none d-md-block';
            }
            if (! empty($cfg['hide_tablet'])) {
                $visClasses[] = 'lp-hide-tablet';
            }
            if (! empty($cfg['hide_desktop'])) {
                $visClasses[] = 'd-lg-none';
            }

            $html .= view('landing/sections/' . $type, array_merge($sharedContext, [
                'section'       => $hydrated,
                'cfg'           => $cfg,
                'data'          => $hydrated['data'],
                'visClass'      => implode(' ', $visClasses),
                'isPreviewMode' => $isPreviewMode,
            ]));
        }

        return $html;
    }
}
