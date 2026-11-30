<?php

namespace App\Database\Seeds;

use App\Services\SettingService;
use CodeIgniter\Database\Seeder;

class LuxuryRedesignSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $db  = \Config\Database::connect();

        // 1. Sync Studio WebP Product Photography, Hover Angles & Fragrance Families
        $prodUpdates = [
            1  => ['oud-velours',       'Oriental Oud & Rose'],
            2  => ['rose-imperiale',    'Floral Centifolia'],
            3  => ['neroli-riviera',    'Citrus Mediterranean'],
            4  => ['ambre-nuit',        'Amber Resinous'],
            5  => ['santal-sacre',      'Woody Floral Musk'],
            6  => ['jasmin-blanc',      'White Floral & Tea'],
            7  => ['layali-al-haram',   'Royal Arabian Oud'],
            8  => ['cendana-nusantara', 'Woody Botanical Spice'],
            9  => ['bleu-souverain',    'Woody Aromatic'],
            10 => ['vanille-orchidee',  'Amber Vanilla Gourmand'],
        ];

        foreach ($prodUpdates as $id => [$key, $family]) {
            $main  = "uploads/products/{$key}.webp";
            $hover = "uploads/products/{$key}-hover.webp";
            $db->table('products')->where('id', $id)->update([
                'main_image'       => $main,
                'hover_image'      => $hover,
                'fragrance_family' => $family,
                'updated_at'       => $now,
            ]);

            $prod = $db->table('products')->select('name')->where('id', $id)->get()->getRowArray();
            if ($prod) {
                $db->table('product_images')->where('product_id', $id)->delete();
                $imgs = [
                    ['product_id' => $id, 'image_path' => $main,  'alt_text' => $prod['name'] . ' — Studio Flacon', 'is_primary' => 1, 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now],
                    ['product_id' => $id, 'image_path' => $hover, 'alt_text' => $prod['name'] . ' — Close-Up Detail', 'is_primary' => 0, 'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now],
                ];
                if ($id === 1 || $id === 7) {
                    $imgs[] = ['product_id' => $id, 'image_path' => 'uploads/products/oud-velours-editorial.webp', 'alt_text' => $prod['name'] . ' — Editorial Noir', 'is_primary' => 0, 'sort_order' => 3, 'created_at' => $now, 'updated_at' => $now];
                }
                $db->table('product_images')->insertBatch($imgs);
            }
        }

        // 2. Sync Categories to WebP Studio Photography
        $cats = $db->table('categories')->select('id, slug')->get()->getResultArray();
        foreach ($cats as $c) {
            $db->table('categories')->where('id', (int) $c['id'])->update([
                'image'      => 'uploads/categories/' . $c['slug'] . '.webp',
                'updated_at' => $now,
            ]);
        }

        // 3. Sync Hero & Promo Banners with Secondary Editorial CTA
        $banners = [
            1 => ['uploads/banners/hero-1.webp', 'COLLECTION PRIVÉE • HAUTE PARFUMERIE', 'Oud Velours & Rose Damascena', 'Komposisi gaharu langka dan kelopak mawar senja yang diracik dalam konsentrasi Extrait de Parfum untuk jejak berwibawa.', 'Jelajahi Koleksi', '/catalog', 'Lihat Koleksi Eksklusif', '/catalog?category=parfum-premium'],
            2 => ['uploads/banners/hero-2.webp', 'ATELIER DE GRASSE', 'Lumière de Rose Impériale', 'Kelembutan kelopak mawar Mei Grasse yang dipetik saat fajar, berpadu white cashmere musk dalam siluet botol Prancis modern.', 'Jelajahi Koleksi', '/catalog?gender=Wanita', 'Lihat Koleksi Eksklusif', '/catalog?category=parfum-floral'],
            3 => ['uploads/banners/hero-3.webp', 'RIVIERA MÉDITERRANÉE', 'Neroli & Bergamote d\'Amalfi', 'Kesegaran sitrus Italia dan bunga jeruk Tunisia yang jernih, elegan, dan menyegarkan sepanjang hari.', 'Jelajahi Koleksi', '/catalog?category=parfum-fresh', 'Lihat Koleksi Eksklusif', '/catalog?gender=Unisex'],
            4 => ['uploads/banners/promo-1.webp', 'PRIVILÈGE BIENVENUE', 'Keistimewaan Pelanggan Baru — Potongan 15%', 'Gunakan kode voucher WELCOME15 pada pesanan pertama Anda. Berlaku untuk koleksi Eau de Parfum & Extrait pilihan.', 'Klaim Penawaran', '/catalog', null, null],
            5 => ['uploads/banners/brand-story.webp', 'L\'ART DU CADEAU', 'Kemasan Kotak Linen Eksklusif & Kartu Personal', 'Setiap flacon dikemas dalam kotak pelindung berlapis beludru dengan segel emas L\'ESSENCE dan pengiriman berasuransi penuh.', 'Pelajari Layanan', '/page/halaman-promosi', null, null],
        ];
        foreach ($banners as $bid => $bd) {
            $db->table('banners')->where('id', $bid)->update([
                'image_path'            => $bd[0],
                'subtitle'              => $bd[1],
                'title'                 => $bd[2],
                'description'           => $bd[3],
                'button_text'           => $bd[4],
                'button_url'            => $bd[5],
                'secondary_button_text' => $bd[6],
                'secondary_button_url'  => $bd[7],
                'updated_at'            => $now,
            ]);
        }

        // 4. Sync Header Navigation Menu (including Brand -> /brands)
        $db->table('navigation_menus')->where('location', 'header')->delete();
        $headerMenus = [
            ['Beranda',        '/',                      1],
            ['Katalog Parfum', '/catalog',               2],
            ['Parfum Pria',    '/catalog?gender=Pria',   3],
            ['Parfum Wanita',  '/catalog?gender=Wanita', 4],
            ['Unisex & Niche', '/catalog?gender=Unisex', 5],
            ['Brand',          '/brands',                6],
            ['Promosi',        '/page/halaman-promosi',  7],
            ['Jurnal Aroma',   '/blog',                  8],
            ['Lacak Pesanan',  '/track-order',           9],
        ];
        foreach ($headerMenus as [$title, $url, $ord]) {
            $db->table('navigation_menus')->insert([
                'location'   => 'header',
                'title'      => $title,
                'url'        => $url,
                'target'     => '_self',
                'sort_order' => $ord,
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 5. Sync L'ESSENCE Brand Identity, Palette, Announcement, Brand Intro, SEO & Express Shipping Settings
        $homepageSections = json_encode([
            ['key' => 'brand_intro',  'label' => 'Discover Your Signature Scent', 'enabled' => true, 'limit' => 1],
            ['key' => 'categories',   'label' => 'Featured Collections',          'enabled' => true, 'limit' => 6],
            ['key' => 'featured',     'label' => 'Signature Collection',          'enabled' => true, 'limit' => 4],
            ['key' => 'bestsellers',  'label' => 'Best Sellers',                  'enabled' => true, 'limit' => 4],
            ['key' => 'newest',       'label' => 'New Arrivals',                  'enabled' => true, 'limit' => 4],
            ['key' => 'recommended',  'label' => 'Exclusive Selection',           'enabled' => true, 'limit' => 4],
            ['key' => 'discounted',   'label' => 'Special Offers',                'enabled' => true, 'limit' => 4],
            ['key' => 'brands',       'label' => 'Maison & Brand Partners',       'enabled' => true, 'limit' => 8],
            ['key' => 'testimonials', 'label' => 'Client Reflections',            'enabled' => true, 'limit' => 3],
            ['key' => 'newsletter',   'label' => 'The Private Journal',           'enabled' => true, 'limit' => 1],
        ], JSON_UNESCAPED_UNICODE);

        $settings = [
            ['general',    'store_name',                  'L\'ESSENCE', 'text', 1],
            ['general',    'store_tagline',               'HAUTE PARFUMERIE', 'text', 1],
            ['general',    'store_description',           'Butik parfum mewah modern berkonsep French Haute Parfumerie. Menghadirkan koleksi Extrait de Parfum, Eau de Parfum, parfum niche Eropa, Timur Tengah, dan artisan Nusantara 100% autentik.', 'textarea', 1],
            ['appearance', 'primary_color',               '#151515', 'color', 1],
            ['appearance', 'secondary_color',             '#F8F6F2', 'color', 1],
            ['appearance', 'accent_color',                '#C6A36B', 'color', 1],
            ['appearance', 'font_heading',                'Cormorant Garamond', 'text', 1],
            ['appearance', 'font_body',                   'Inter', 'text', 1],
            ['appearance', 'footer_copyright',            '© 2026 L\'ESSENCE — HAUTE PARFUMERIE. Seluruh hak cipta dilindungi.', 'text', 1],
            ['homepage',   'homepage_sections',           $homepageSections, 'json', 1],
            ['homepage',   'announcement_enabled',        '1', 'boolean', 1],
            ['homepage',   'announcement_bar',            'COMPLIMENTARY INSURED SHIPPING DI ATAS RP 1.500.000  •  VOUCHER EKSKLUSIF 15%: WELCOME15', 'text', 1],
            ['homepage',   'announcement_bg_color',       '#151515', 'color', 1],
            ['homepage',   'announcement_text_color',     '#F8F6F2', 'color', 1],
            ['homepage',   'announcement_url',            '/page/halaman-promosi', 'text', 1],
            ['homepage',   'announcement_start_date',     '', 'text', 1],
            ['homepage',   'announcement_end_date',       '', 'text', 1],
            ['homepage',   'brand_intro_eyebrow',         'L\'ESSENCE — HAUTE PARFUMERIE', 'text', 1],
            ['homepage',   'brand_intro_title',           'Discover Your Signature Scent', 'text', 1],
            ['homepage',   'brand_intro_body',            'Setiap tetes parfum adalah pernyataan karakter yang tak terlihat namun tak terlupakan. Di L\'ESSENCE, kami mengkurasi komposisi olfaktori terbaik dari Grasse, Milan, Muscat, hingga Nusantara—disimpan dalam ruang bersuhu terkontrol demi menjaga kemurnian setiap lapisan top, heart, dan base notes.', 'textarea', 1],
            ['homepage',   'brand_intro_image',           'uploads/banners/brand-story.webp', 'image', 1],
            ['homepage',   'brand_intro_cta_text',        'Eksplorasi Koleksi Signature', 'text', 1],
            ['homepage',   'brand_intro_cta_url',         '/catalog', 'text', 1],
            ['shipping',   'shipping_express_multiplier', '1.6', 'number', 1],
            ['seo',        'seo_default_title',           'L\'ESSENCE — Haute Parfumerie | Butik Parfum Niche & Luxury Original', 'text', 1],
            ['seo',        'seo_default_description',     'Temukan parfum signature Anda di L\'ESSENCE Haute Parfumerie. Koleksi Extrait de Parfum, Eau de Parfum, dan Niche Fragrance 100% original dengan pembayaran Midtrans & COD.', 'textarea', 1],
            ['seo',        'seo_keywords',                'parfum mewah, luxury perfume indonesia, extrait de parfum, niche perfume, eau de parfum original, l\'essence haute parfumerie', 'text', 1],
        ];

        foreach ($settings as [$grp, $key, $val, $type, $pub]) {
            $exists = $db->table('website_settings')->where('setting_key', $key)->get()->getRowArray();
            if ($exists) {
                $db->table('website_settings')->where('id', (int) $exists['id'])->update([
                    'setting_group' => $grp,
                    'setting_value' => $val,
                    'setting_type'  => $type,
                    'is_public'     => $pub,
                    'updated_at'    => $now,
                ]);
            } else {
                $db->table('website_settings')->insert([
                    'setting_group' => $grp,
                    'setting_key'   => $key,
                    'setting_value' => $val,
                    'setting_type'  => $type,
                    'is_public'     => $pub,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
            }
        }

        // 6. Sync Editorial Journal Articles & WebP Featured Images
        $db->table('pages')->where('page_type', 'article')->update(['featured_image' => 'uploads/banners/hero-1.webp']);

        $extraArticles = [
            [
                'slug'    => 'tips-penggunaan-parfum-agar-tahan-seharian',
                'title'   => 'Seni Mengaplikasikan Parfum: Tips Agar Jejak Aroma Bertahan Seharian',
                'excerpt' => 'Teknik titik nadi, kelembapan kulit, dan jarak semprot ideal yang diterapkan para perfumer Prancis.',
                'img'     => 'uploads/banners/hero-2.webp',
                'content' => '<p>Ketahanan sebuah parfum tidak hanya ditentukan oleh konsentrasi minyak esensial, tetapi juga bagaimana molekul aroma berinteraksi dengan kulit Anda. Aplikasikan pelembap tanpa pewangi sebelum menyemprotkan parfum agar molekul volatil memiliki lapisan pengikat alami.</p><p>Semprotkan dari jarak 15–20 cm pada titik nadi hangat seperti belakang telinga, tulang selangka, dan bagian dalam siku. Hindari menggosok kedua pergelangan tangan karena gesekan panas dapat merusak harmoni <em>top notes</em> yang halus.</p>',
            ],
            [
                'slug'    => 'rekomendasi-aroma-parfum-berdasarkan-aktivitas',
                'title'   => 'Kurasi Aroma Berdasarkan Aktivitas: Dari Ruang Eksekutif hingga Gala Malam',
                'excerpt' => 'Panduan memilih keluarga olfaktori Citrus, Floral, Woody, hingga Extrait Oud sesuai momen dan suasana.',
                'img'     => 'uploads/banners/hero-3.webp',
                'content' => '<p>Memilih parfum layaknya memilih busana yang tepat untuk setiap kesempatan. Untuk pertemuan bisnis dan aktivitas siang hari di iklim tropis, komposisi <strong>Citrus Mediterranean</strong> seperti <em>Neroli</em> dan <em>Bergamot</em> atau <strong>Woody Aromatic</strong> memberikan kesan segar, rapi, dan profesional.</p><p>Sementara untuk jamuan makan malam atau acara formal, pilihlah konsentrasi <strong>Extrait de Parfum</strong> dengan karakter <em>Oud</em>, <em>Amber</em>, <em>Damask Rose</em>, atau <em>Tahitian Vanilla</em> yang memancarkan kedalaman dan keanggunan memikat.</p>',
            ],
        ];

        foreach ($extraArticles as $art) {
            if (! $db->table('pages')->where('slug', $art['slug'])->get()->getRowArray()) {
                $db->table('pages')->insert([
                    'page_type'        => 'article',
                    'title'            => $art['title'],
                    'slug'             => $art['slug'],
                    'excerpt'          => $art['excerpt'],
                    'content'          => $art['content'],
                    'featured_image'   => $art['img'],
                    'author_name'      => 'Atelier L\'ESSENCE',
                    'meta_title'       => $art['title'] . ' | L\'ESSENCE',
                    'meta_description' => $art['excerpt'],
                    'is_published'     => 1,
                    'published_at'     => $now,
                    'created_at'       => $now,
                    'updated_at'       => $now,
                ]);
            }
        }

        (new SettingService())->invalidateCache();
    }
}
