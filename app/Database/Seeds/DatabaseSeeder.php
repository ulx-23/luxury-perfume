<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $db  = \Config\Database::connect();

        $db->query('SET FOREIGN_KEY_CHECKS = 0');
        $tables = [
            'role_permissions', 'permissions', 'customer_addresses', 'users', 'roles',
            'product_images', 'product_variants', 'product_category', 'inventory_movements',
            'inventory_reservations', 'products', 'categories', 'brands', 'coupons',
            'banners', 'website_settings', 'navigation_menus', 'pages', 'testimonials',
        ];
        foreach ($tables as $t) {
            $db->table($t)->truncate();
        }
        $db->query('SET FOREIGN_KEY_CHECKS = 1');

        // 1. Roles
        $roles = [
            ['id' => 1, 'name' => 'super_admin',     'display_name' => 'Super Administrator',    'description' => 'Akses penuh ke seluruh konfigurasi sistem, admin, role, backup, dan laporan.', 'is_system' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'admin',           'display_name' => 'Administrator Toko',     'description' => 'Mengelola operasional toko, katalog, pesanan, promosi, CMS, dan laporan.', 'is_system' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'order_staff',     'display_name' => 'Staf Pengelola Pesanan', 'description' => 'Memverifikasi pesanan, pembayaran, dan konfirmasi transaksi COD.', 'is_system' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'name' => 'warehouse_staff', 'display_name' => 'Staf Gudang',            'description' => 'Mengelola produk, persediaan stok masuk/keluar, dan pengemasan pesanan.', 'is_system' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'name' => 'shipping_staff',  'display_name' => 'Staf Pengiriman',        'description' => 'Mengelola resi pengiriman, status kurir, dan penerimaan dana COD.', 'is_system' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'name' => 'customer',        'display_name' => 'Pelanggan',              'description' => 'Pelanggan terdaftar yang dapat berbelanja, melacak pesanan, dan mengulas produk.', 'is_system' => 1, 'created_at' => $now, 'updated_at' => $now],
        ];
        $db->table('roles')->insertBatch($roles);

        // 2. Permissions
        $permissions = [
            ['id' => 1,  'name' => 'view_dashboard',     'group_name' => 'Dashboard',   'description' => 'Melihat ringkasan statistik dashboard admin'],
            ['id' => 2,  'name' => 'manage_products',    'group_name' => 'Katalog',     'description' => 'CRUD produk dan variasi ukuran parfum'],
            ['id' => 3,  'name' => 'manage_categories',  'group_name' => 'Katalog',     'description' => 'CRUD kategori parfum'],
            ['id' => 4,  'name' => 'manage_brands',      'group_name' => 'Katalog',     'description' => 'CRUD merek parfum'],
            ['id' => 5,  'name' => 'manage_inventory',   'group_name' => 'Gudang',      'description' => 'Mengelola stok masuk, keluar, penyesuaian, dan reservasi'],
            ['id' => 6,  'name' => 'manage_orders',      'group_name' => 'Transaksi',   'description' => 'Mengelola pesanan dan status transaksi'],
            ['id' => 7,  'name' => 'manage_shipments',   'group_name' => 'Pengiriman',  'description' => 'Menginput resi dan memperbarui status pengiriman & COD'],
            ['id' => 8,  'name' => 'manage_promotions',  'group_name' => 'Promosi',     'description' => 'Mengelola kupon diskon, banner, dan flash sale'],
            ['id' => 9,  'name' => 'manage_reviews',     'group_name' => 'Ulasan',      'description' => 'Moderasi ulasan dan rating pelanggan'],
            ['id' => 10, 'name' => 'manage_customers',   'group_name' => 'Pengguna',    'description' => 'Melihat dan mengelola akun pelanggan'],
            ['id' => 11, 'name' => 'manage_cms',         'group_name' => 'Konten',      'description' => 'Mengelola halaman statis, blog, menu navigasi, dan testimoni'],
            ['id' => 12, 'name' => 'manage_settings',    'group_name' => 'Pengaturan',  'description' => 'Mengatur identitas toko dan tampilan tema website'],
            ['id' => 13, 'name' => 'manage_payments',    'group_name' => 'Pembayaran',  'description' => 'Mengatur konfigurasi Midtrans dan parameter COD'],
            ['id' => 14, 'name' => 'view_reports',       'group_name' => 'Laporan',     'description' => 'Mengakses dan mengekspor laporan PDF/Excel'],
            ['id' => 15, 'name' => 'manage_admins',      'group_name' => 'Super Admin', 'description' => 'Mengelola akun staf/admin serta role & permission'],
            ['id' => 16, 'name' => 'manage_system',      'group_name' => 'Super Admin', 'description' => 'Melihat audit log dan membuat backup database'],
        ];
        foreach ($permissions as &$p) {
            $p['created_at'] = $now;
            $p['updated_at'] = $now;
        }
        unset($p);
        $db->table('permissions')->insertBatch($permissions);

        // 3. Role-Permissions Mapping
        $rolePermMap = [
            1 => range(1, 16), // super_admin: ALL
            2 => [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14], // admin
            3 => [1, 6, 10, 14], // order_staff
            4 => [1, 2, 5, 6],   // warehouse_staff
            5 => [1, 6, 7],      // shipping_staff
        ];
        $rpRows = [];
        foreach ($rolePermMap as $roleId => $permIds) {
            foreach ($permIds as $pid) {
                $rpRows[] = ['role_id' => $roleId, 'permission_id' => $pid];
            }
        }
        $db->table('role_permissions')->insertBatch($rpRows);

        // 4. Users (Staff + Registered Customer)
        $users = [
            [
                'id'                => 1,
                'role_id'           => 1,
                'full_name'         => 'Super Administrator',
                'email'             => 'superadmin@luxuryperfume.id',
                'phone'             => '081199887701',
                'password_hash'     => password_hash('SuperAdmin@123', PASSWORD_DEFAULT),
                'email_verified_at' => $now,
                'is_active'         => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'id'                => 2,
                'role_id'           => 2,
                'full_name'         => 'Aurelia Pratama (Admin)',
                'email'             => 'admin@luxuryperfume.id',
                'phone'             => '081199887702',
                'password_hash'     => password_hash('Admin@123', PASSWORD_DEFAULT),
                'email_verified_at' => $now,
                'is_active'         => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'id'                => 3,
                'role_id'           => 3,
                'full_name'         => 'Rangga Wijaya (Staf Pesanan)',
                'email'             => 'order@luxuryperfume.id',
                'phone'             => '081199887703',
                'password_hash'     => password_hash('Staff@123', PASSWORD_DEFAULT),
                'email_verified_at' => $now,
                'is_active'         => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'id'                => 4,
                'role_id'           => 4,
                'full_name'         => 'Dimas Saputra (Staf Gudang)',
                'email'             => 'warehouse@luxuryperfume.id',
                'phone'             => '081199887704',
                'password_hash'     => password_hash('Staff@123', PASSWORD_DEFAULT),
                'email_verified_at' => $now,
                'is_active'         => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'id'                => 5,
                'role_id'           => 5,
                'full_name'         => 'Bagas Nugroho (Staf Pengiriman)',
                'email'             => 'shipping@luxuryperfume.id',
                'phone'             => '081199887705',
                'password_hash'     => password_hash('Staff@123', PASSWORD_DEFAULT),
                'email_verified_at' => $now,
                'is_active'         => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'id'                => 6,
                'role_id'           => 6,
                'full_name'         => 'Nadia Kusumawardhani',
                'email'             => 'pelanggan@luxuryperfume.id',
                'phone'             => '081288776655',
                'password_hash'     => password_hash('Pelanggan@123', PASSWORD_DEFAULT),
                'email_verified_at' => $now,
                'is_active'         => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
        ];
        $db->table('users')->insertBatch($users);

        $db->table('customer_addresses')->insert([
            'user_id'        => 6,
            'label'          => 'Rumah Utama',
            'recipient_name' => 'Nadia Kusumawardhani',
            'phone'          => '081288776655',
            'province'       => 'DKI Jakarta',
            'city'           => 'Jakarta Selatan',
            'district'       => 'Kebayoran Baru',
            'subdistrict'    => 'Senopati',
            'postal_code'    => '12190',
            'full_address'   => 'Jl. Senopati Raya No. 48, Kebayoran Baru',
            'notes'          => 'Rumah pagar hitam sebelah galeri seni',
            'is_default'     => 1,
            'created_at'     => $now,
            'updated_at'     => $now,
        ]);

        // 5. Categories (All 11 categories from PRD 3.5)
        $categories = [
            ['id' => 1,  'name' => 'Parfum Pria',     'slug' => 'parfum-pria',     'image' => 'uploads/categories/parfum-pria.svg',     'description' => 'Koleksi parfum maskulin berkarakter tegas, hangat, dan berwibawa.', 'discount_percent' => 0, 'sort_order' => 1, 'is_active' => 1],
            ['id' => 2,  'name' => 'Parfum Wanita',   'slug' => 'parfum-wanita',   'image' => 'uploads/categories/parfum-wanita.svg',   'description' => 'Rangkaian aroma anggun dengan harmoni floral, gourmand, dan musky.', 'discount_percent' => 0, 'sort_order' => 2, 'is_active' => 1],
            ['id' => 3,  'name' => 'Unisex',          'slug' => 'unisex',          'image' => 'uploads/categories/unisex.svg',          'description' => 'Parfum kontemporer tanpa batas gender dengan komposisi niche.', 'discount_percent' => 0, 'sort_order' => 3, 'is_active' => 1],
            ['id' => 4,  'name' => 'Eau de Parfum',   'slug' => 'eau-de-parfum',   'image' => 'uploads/categories/eau-de-parfum.svg',   'description' => 'Konsentrasi minyak esensial tinggi (15-20%) untuk ketahanan optimal.', 'discount_percent' => 0, 'sort_order' => 4, 'is_active' => 1],
            ['id' => 5,  'name' => 'Eau de Toilette', 'slug' => 'eau-de-toilette', 'image' => 'uploads/categories/eau-de-toilette.svg', 'description' => 'Aroma ringan dan menyegarkan untuk aktivitas harian.', 'discount_percent' => 0, 'sort_order' => 5, 'is_active' => 1],
            ['id' => 6,  'name' => 'Parfum Premium',  'slug' => 'parfum-premium',  'image' => 'uploads/categories/parfum-premium.svg',  'description' => 'Koleksi haute parfumerie dengan bahan baku langka kelas dunia.', 'discount_percent' => 0, 'sort_order' => 6, 'is_active' => 1],
            ['id' => 7,  'name' => 'Parfum Lokal',    'slug' => 'parfum-lokal',    'image' => 'uploads/categories/parfum-lokal.svg',    'description' => 'Karya perfumer artisan Indonesia dengan rempah dan kayu tropis pilihan.', 'discount_percent' => 5, 'sort_order' => 7, 'is_active' => 1],
            ['id' => 8,  'name' => 'Parfum Arab',     'slug' => 'parfum-arab',     'image' => 'uploads/categories/parfum-arab.svg',     'description' => 'Kemewahan oud, saffron, rose taif, dan amber khas Timur Tengah.', 'discount_percent' => 0, 'sort_order' => 8, 'is_active' => 1],
            ['id' => 9,  'name' => 'Parfum Fresh',    'slug' => 'parfum-fresh',    'image' => 'uploads/categories/parfum-fresh.svg',    'description' => 'Nuansa citrus, neroli, marine, dan bergamot yang membangkitkan energi.', 'discount_percent' => 0, 'sort_order' => 9, 'is_active' => 1],
            ['id' => 10, 'name' => 'Parfum Floral',   'slug' => 'parfum-floral',   'image' => 'uploads/categories/parfum-floral.svg',   'description' => 'Buket bunga mawar Grasse, melati putih, peony, dan iris.', 'discount_percent' => 0, 'sort_order' => 10, 'is_active' => 1],
            ['id' => 11, 'name' => 'Parfum Woody',    'slug' => 'parfum-woody',    'image' => 'uploads/categories/parfum-woody.svg',    'description' => 'Kehangatan sandalwood, cedarwood, vetiver, dan patchouli.', 'discount_percent' => 0, 'sort_order' => 11, 'is_active' => 1],
        ];
        foreach ($categories as &$c) {
            $c['created_at'] = $now;
            $c['updated_at'] = $now;
        }
        unset($c);
        $db->table('categories')->insertBatch($categories);

        // 6. Brands
        $brands = [
            ['id' => 1, 'name' => 'Maison Royale Paris', 'slug' => 'maison-royale',      'logo' => 'uploads/brands/maison-royale.svg',      'country_origin' => 'Prancis',      'description' => 'Rumah parfum haute couture asal Paris sejak 1928 dengan warisan ekstraksi bunga Grasse.', 'is_featured' => 1, 'is_active' => 1, 'sort_order' => 1],
            ['id' => 2, 'name' => 'Al-Haramain Privé',   'slug' => 'al-haramain-prive',  'logo' => 'uploads/brands/al-haramain-prive.svg',  'country_origin' => 'Uni Emirat Arab', 'description' => 'Spesialis oud kerajaan, minyak mawar Taif, dan ambergris murni Timur Tengah.', 'is_featured' => 1, 'is_active' => 1, 'sort_order' => 2],
            ['id' => 3, 'name' => 'Nusantara Botanica',  'slug' => 'nusantara-botanica', 'logo' => 'uploads/brands/nusantara-botanica.svg', 'country_origin' => 'Indonesia',    'description' => 'Perfumeri niche kebanggaan Indonesia yang mengangkat kayu cendana Sumba dan nilam Aceh.', 'is_featured' => 1, 'is_active' => 1, 'sort_order' => 3],
            ['id' => 4, 'name' => 'Atelier Lumière',     'slug' => 'atelier-lumiere',    'logo' => 'uploads/brands/atelier-lumiere.svg',    'country_origin' => 'Prancis',      'description' => 'Eksplorasi aroma cahaya Mediterania dengan sitrus segar dan floral transparan.', 'is_featured' => 1, 'is_active' => 1, 'sort_order' => 4],
            ['id' => 5, 'name' => 'Velours Noir',        'slug' => 'velours-noir',       'logo' => 'uploads/brands/velours-noir.svg',       'country_origin' => 'Italia',       'description' => 'Komposisi avant-garde penuh misteri dengan nuansa leather, iris hitam, dan rempah malam.', 'is_featured' => 1, 'is_active' => 1, 'sort_order' => 5],
            ['id' => 6, 'name' => 'Ambre d\'Orient',     'slug' => 'ambre-dorient',      'logo' => 'uploads/brands/ambre-dorient.svg',      'country_origin' => 'Oman',         'description' => 'Harmoni frankincense Oman, myrrh, dan vanilla resinous berkualitas tinggi.', 'is_featured' => 1, 'is_active' => 1, 'sort_order' => 6],
            ['id' => 7, 'name' => 'Soraia Artisan',      'slug' => 'soraia-artisan',     'logo' => 'uploads/brands/soraia-artisan.svg',     'country_origin' => 'Indonesia',    'description' => 'Koleksi parfum modern minimalis dengan sentuhan teh putih, melati, dan musk bersih.', 'is_featured' => 0, 'is_active' => 1, 'sort_order' => 7],
            ['id' => 8, 'name' => 'Oud Impérial',        'slug' => 'oud-imperial',       'logo' => 'uploads/brands/oud-imperial.svg',       'country_origin' => 'Qatar',        'description' => 'Ekstrak gaharu tua pilihan yang diperam dalam tong kayu ek untuk sillage megah.', 'is_featured' => 0, 'is_active' => 1, 'sort_order' => 8],
        ];
        foreach ($brands as &$b) {
            $b['created_at'] = $now;
            $b['updated_at'] = $now;
        }
        unset($b);
        $db->table('brands')->insertBatch($brands);

        // 7. Products + Variants + Images + Category Links + Inventory Ledger
        $catalog = [
            [
                'id' => 1, 'brand_id' => 1, 'category_id' => 6, 'extra_cats' => [3, 11],
                'sku' => 'MRP-OUD-001', 'name' => 'Oud Velours Extrait', 'slug' => 'oud-velours-extrait',
                'short_description' => 'Perpaduan megah gaharu Kamboja, saffron merah, dan beludru mawar Damaskus.',
                'description' => '<p><strong>Oud Velours Extrait</strong> adalah mahakarya dari Maison Royale Paris yang menggabungkan kemewahan gaharu langka dengan kelembutan kelopak mawar Damaskus dan hangatnya amber resin. Dirancang dengan konsentrasi Extrait de Parfum (30%) untuk meninggalkan jejak elegan yang tak terlupakan di acara malam istimewa.</p><p>Setiap botol dikemas dalam kaca berat berlapis aksen emas champagne dengan nomor batch eksklusif.</p>',
                'base_price' => 2450000, 'discount_price' => 2150000, 'concentration' => 'Extrait de Parfum', 'gender' => 'Unisex',
                'scent_character' => 'Woody, Oud, Warm Spicy, Velvety Rose',
                'longevity_info' => '10 – 14 Jam (Sangat tahan lama pada kulit lembap & pakaian)',
                'sillage_info' => 'Kuat & Berkelas',
                'top_notes' => 'Red Saffron, Pink Pepper, Calabrian Bergamot',
                'middle_notes' => 'Damask Rose, Geranium, Incense',
                'base_notes' => 'Cambodian Oud, Ambergris, Benzoin, Leather',
                'img_key' => 'oud-velours', 'is_featured' => 1, 'is_recommended' => 1, 'is_flash_sale' => 1,
                'variants' => [
                    ['sku' => 'MRP-OUD-001-30',  'name' => '30 ml Travel Luxe', 'ml' => 30,  'price' => 980000,  'disc' => 890000,  'stock' => 18, 'weight' => 180, 'def' => 0],
                    ['sku' => 'MRP-OUD-001-50',  'name' => '50 ml Signature',   'ml' => 50,  'price' => 1550000, 'disc' => 1390000, 'stock' => 24, 'weight' => 280, 'def' => 0],
                    ['sku' => 'MRP-OUD-001-100', 'name' => '100 ml Flacon',     'ml' => 100, 'price' => 2450000, 'disc' => 2150000, 'stock' => 15, 'weight' => 420, 'def' => 1],
                ],
            ],
            [
                'id' => 2, 'brand_id' => 1, 'category_id' => 2, 'extra_cats' => [4, 6, 10],
                'sku' => 'MRP-ROS-002', 'name' => 'Rose Impériale Eau de Parfum', 'slug' => 'rose-imperiale-eau-de-parfum',
                'short_description' => 'Buket mawar Mei Grasse yang anggun berpadu peony merah muda dan white cashmere musk.',
                'description' => '<p><strong>Rose Impériale</strong> merayakan keanggunan klasik wanita modern. Dipetik saat embun pagi di perkebunan Grasse, kelopak Centifolia Rose berpadu sempurna dengan kesegaran lychee, peony, dan lapisan akhir white musk selembut kasmir.</p>',
                'base_price' => 1890000, 'discount_price' => null, 'concentration' => 'Eau de Parfum', 'gender' => 'Wanita',
                'scent_character' => 'Romantic Floral, Fresh Rose, Powdery Musk',
                'longevity_info' => '8 – 10 Jam (Jejak floral lembut sepanjang hari)',
                'sillage_info' => 'Moderat – Elegan',
                'top_notes' => 'Lychee, Mandarin Blossom, Pear',
                'middle_notes' => 'Rose de Mai Grasse, Pink Peony, Lily of the Valley',
                'base_notes' => 'White Cashmere Musk, Cedarwood, Vanilla Bean',
                'img_key' => 'rose-imperiale', 'is_featured' => 1, 'is_recommended' => 1, 'is_flash_sale' => 0,
                'variants' => [
                    ['sku' => 'MRP-ROS-002-30',  'name' => '30 ml Purse Spray', 'ml' => 30,  'price' => 790000,  'disc' => null, 'stock' => 20, 'weight' => 170, 'def' => 0],
                    ['sku' => 'MRP-ROS-002-50',  'name' => '50 ml Classic',     'ml' => 50,  'price' => 1290000, 'disc' => null, 'stock' => 25, 'weight' => 270, 'def' => 0],
                    ['sku' => 'MRP-ROS-002-100', 'name' => '100 ml Grand',      'ml' => 100, 'price' => 1890000, 'disc' => null, 'stock' => 14, 'weight' => 410, 'def' => 1],
                ],
            ],
            [
                'id' => 3, 'brand_id' => 4, 'category_id' => 9, 'extra_cats' => [3, 5],
                'sku' => 'ATL-NER-003', 'name' => 'Neroli Riviera Eau de Toilette', 'slug' => 'neroli-riviera-eau-de-toilette',
                'short_description' => 'Semilir angin pantai Riviera dengan neroli Tunisia, petitgrain, dan lemon Amalfi.',
                'description' => '<p>Segar, bersih, dan bercahaya. <strong>Neroli Riviera</strong> menghadirkan suasana liburan musim panas di pesisir Mediterania melalui perpaduan minyak bunga jeruk pahit, lemon Italia, serta dasar vetiver bersih.</p>',
                'base_price' => 1350000, 'discount_price' => 1190000, 'concentration' => 'Eau de Toilette', 'gender' => 'Unisex',
                'scent_character' => 'Crisp Citrus, White Neroli, Aromatic Marine',
                'longevity_info' => '5 – 7 Jam (Ideal untuk cuaca tropis & aktivitas siang hari)',
                'sillage_info' => 'Segar & Menyegarkan',
                'top_notes' => 'Amalfi Lemon, Bitter Orange, Mandarin',
                'middle_notes' => 'Tunisian Neroli, Orange Blossom, Lavender',
                'base_notes' => 'Haitian Vetiver, White Amber, Angelica Seed',
                'img_key' => 'neroli-riviera', 'is_featured' => 1, 'is_recommended' => 0, 'is_flash_sale' => 1,
                'variants' => [
                    ['sku' => 'ATL-NER-003-50',  'name' => '50 ml Splash',  'ml' => 50,  'price' => 920000,  'disc' => 820000,  'stock' => 30, 'weight' => 260, 'def' => 0],
                    ['sku' => 'ATL-NER-003-100', 'name' => '100 ml Flacon', 'ml' => 100, 'price' => 1350000, 'disc' => 1190000, 'stock' => 22, 'weight' => 390, 'def' => 1],
                ],
            ],
            [
                'id' => 4, 'brand_id' => 6, 'category_id' => 11, 'extra_cats' => [1, 4, 8],
                'sku' => 'AMO-AMB-004', 'name' => 'Ambre de Nuit Intense', 'slug' => 'ambre-de-nuit-intense',
                'short_description' => 'Kehangatan sensual amber emas, kapulaga panggang, dan frankincense kerajaan Oman.',
                'description' => '<p><strong>Ambre de Nuit Intense</strong> merangkum kemewahan malam gurun berbintang. Dibuka dengan kapulaga hangat dan kayu manis lembut, lalu melebur ke dalam jantung labdanum dan frankincense Oman yang menenangkan.</p>',
                'base_price' => 1950000, 'discount_price' => 1725000, 'concentration' => 'Eau de Parfum', 'gender' => 'Pria',
                'scent_character' => 'Warm Amber, Resinous, Smoky Spice',
                'longevity_info' => '9 – 12 Jam (Karakter hangat intens untuk sore & malam)',
                'sillage_info' => 'Kuat',
                'top_notes' => 'Roasted Cardamom, Cinnamon Bark, Black Pepper',
                'middle_notes' => 'Omani Frankincense, Labdanum, Myrrh',
                'base_notes' => 'Golden Amber, Patchouli, Tonka Bean, Sandalwood',
                'img_key' => 'ambre-nuit', 'is_featured' => 1, 'is_recommended' => 1, 'is_flash_sale' => 0,
                'variants' => [
                    ['sku' => 'AMO-AMB-004-50',  'name' => '50 ml',  'ml' => 50,  'price' => 1320000, 'disc' => 1180000, 'stock' => 16, 'weight' => 275, 'def' => 0],
                    ['sku' => 'AMO-AMB-004-100', 'name' => '100 ml', 'ml' => 100, 'price' => 1950000, 'disc' => 1725000, 'stock' => 12, 'weight' => 415, 'def' => 1],
                ],
            ],
            [
                'id' => 5, 'brand_id' => 5, 'category_id' => 11, 'extra_cats' => [3, 4, 6],
                'sku' => 'VLN-SAN-005', 'name' => 'Santal Sacré', 'slug' => 'santal-sacre',
                'short_description' => 'Sandalwood creamy berpadu iris Florentine, violet leaf, dan smoky papyrus.',
                'description' => '<p>Minimalis namun menghipnotis. <strong>Santal Sacré</strong> menampilkan kayu cendana bertekstur lembut dengan sentuhan kering papyrus, kapulaga hijau, dan orris butter dari Florence.</p>',
                'base_price' => 2100000, 'discount_price' => null, 'concentration' => 'Eau de Parfum', 'gender' => 'Unisex',
                'scent_character' => 'Creamy Woody, Powdery Iris, Subtle Leather',
                'longevity_info' => '8 – 11 Jam (Menyatu alami dengan kimia tubuh)',
                'sillage_info' => 'Moderat – Intimate',
                'top_notes' => 'Violet Leaf, Green Cardamom',
                'middle_notes' => 'Florentine Iris, Papyrus, Fig Milk',
                'base_notes' => 'Mysore Sandalwood, Virginia Cedar, Soft Leather',
                'img_key' => 'santal-sacre', 'is_featured' => 0, 'is_recommended' => 1, 'is_flash_sale' => 0,
                'variants' => [
                    ['sku' => 'VLN-SAN-005-30',  'name' => '30 ml',  'ml' => 30,  'price' => 880000,  'disc' => null, 'stock' => 14, 'weight' => 175, 'def' => 0],
                    ['sku' => 'VLN-SAN-005-100', 'name' => '100 ml', 'ml' => 100, 'price' => 2100000, 'disc' => null, 'stock' => 9,  'weight' => 405, 'def' => 1],
                ],
            ],
            [
                'id' => 6, 'brand_id' => 7, 'category_id' => 10, 'extra_cats' => [2, 4, 7],
                'sku' => 'SRA-JAS-006', 'name' => 'Jasmin Blanc & White Tea', 'slug' => 'jasmin-blanc-white-tea',
                'short_description' => 'Melati sambac pagi hari diselimuti seduhan teh putih Silver Needle yang menenangkan.',
                'description' => '<p>Diracik oleh perfumer artisan lokal Soraia, <strong>Jasmin Blanc & White Tea</strong> menghadirkan ketenangan spa mewah melalui ekstrak melati sambac Jawa, teh putih pegunungan, dan clean skin musk.</p>',
                'base_price' => 685000, 'discount_price' => 595000, 'concentration' => 'Eau de Parfum', 'gender' => 'Wanita',
                'scent_character' => 'Pure White Floral, Soothing Tea, Clean Musk',
                'longevity_info' => '7 – 9 Jam (Nyaman untuk ruang ber-AC maupun luar ruang)',
                'sillage_info' => 'Lembut & Anggun',
                'top_notes' => 'Silver Needle White Tea, Bergamot Zest',
                'middle_notes' => 'Java Sambac Jasmine, Freesia, Osmanthus',
                'base_notes' => 'Clean Skin Musk, White Cedar, Ambrette',
                'img_key' => 'jasmin-blanc', 'is_featured' => 1, 'is_recommended' => 1, 'is_flash_sale' => 1,
                'variants' => [
                    ['sku' => 'SRA-JAS-006-30',  'name' => '30 ml',  'ml' => 30,  'price' => 325000, 'disc' => 285000, 'stock' => 35, 'weight' => 165, 'def' => 0],
                    ['sku' => 'SRA-JAS-006-50',  'name' => '50 ml',  'ml' => 50,  'price' => 485000, 'disc' => 425000, 'stock' => 28, 'weight' => 255, 'def' => 0],
                    ['sku' => 'SRA-JAS-006-100', 'name' => '100 ml', 'ml' => 100, 'price' => 685000, 'disc' => 595000, 'stock' => 19, 'weight' => 385, 'def' => 1],
                ],
            ],
            [
                'id' => 7, 'brand_id' => 2, 'category_id' => 8, 'extra_cats' => [1, 3, 6],
                'sku' => 'AHP-LAY-007', 'name' => 'Layali Al-Haram Extrait', 'slug' => 'layali-al-haram-extrait',
                'short_description' => 'Kemegahan gaharu Hindi tua, mawar Taif, madu hitam, dan musk kerajaan.',
                'description' => '<p><strong>Layali Al-Haram</strong> merupakan penghormatan pada seni attar dan haute parfumerie Timur Tengah. Satu semprotan memancarkan wibawa mendalam dengan ketahanan luar biasa.</p>',
                'base_price' => 2650000, 'discount_price' => 2385000, 'concentration' => 'Extrait de Parfum', 'gender' => 'Unisex',
                'scent_character' => 'Opulent Oud, Honeyed Rose, Royal Musk',
                'longevity_info' => '12 – 16 Jam (Konsentrasi Extrait pekat)',
                'sillage_info' => 'Sangat Kuat',
                'top_notes' => 'Taif Rose, Nutmeg, Saffron Thread',
                'middle_notes' => 'Black Honey, Patchouli Heart, Cypriol',
                'base_notes' => 'Aged Hindi Oud, Deer Musk Accord, Madagascar Vanilla',
                'img_key' => 'layali-al-haram', 'is_featured' => 1, 'is_recommended' => 1, 'is_flash_sale' => 0,
                'variants' => [
                    ['sku' => 'AHP-LAY-007-50',  'name' => '50 ml Crystal',  'ml' => 50,  'price' => 1690000, 'disc' => 1520000, 'stock' => 4, 'weight' => 310, 'def' => 0], // Low stock showcase!
                    ['sku' => 'AHP-LAY-007-100', 'name' => '100 ml Crystal', 'ml' => 100, 'price' => 2650000, 'disc' => 2385000, 'stock' => 3, 'weight' => 460, 'def' => 1], // Low stock showcase!
                ],
            ],
            [
                'id' => 8, 'brand_id' => 3, 'category_id' => 7, 'extra_cats' => [3, 4, 11],
                'sku' => 'NSB-CEN-008', 'name' => 'Cendana Nusantara Reserve', 'slug' => 'cendana-nusantara-reserve',
                'short_description' => 'Kayu cendana Sumba, akar wangi Garut, dan pala Banda dalam harmoni kontemporer.',
                'description' => '<p>Merayakan kekayaan rempah dan kayu aromatik kepulauan Indonesia. <strong>Cendana Nusantara Reserve</strong> menyatukan minyak cendana asli NTT dengan vetiver Garut yang smoky dan cengkeh Maluku yang hangat.</p>',
                'base_price' => 890000, 'discount_price' => null, 'concentration' => 'Eau de Parfum', 'gender' => 'Unisex',
                'scent_character' => 'Indonesian Spice, Earthy Vetiver, Smooth Sandalwood',
                'longevity_info' => '8 – 10 Jam',
                'sillage_info' => 'Moderat – Berkarakter',
                'top_notes' => 'Banda Nutmeg, Kaffir Lime Leaf, Clove Bud',
                'middle_notes' => 'Garut Vetiver, Aceh Patchouli, Ylang-Ylang',
                'base_notes' => 'Sumba Sandalwood, Benzoin Sumatra, Teakwood',
                'img_key' => 'cendana-nusantara', 'is_featured' => 0, 'is_recommended' => 1, 'is_flash_sale' => 0,
                'variants' => [
                    ['sku' => 'NSB-CEN-008-50',  'name' => '50 ml',  'ml' => 50,  'price' => 580000, 'disc' => null, 'stock' => 22, 'weight' => 260, 'def' => 0],
                    ['sku' => 'NSB-CEN-008-100', 'name' => '100 ml', 'ml' => 100, 'price' => 890000, 'disc' => null, 'stock' => 17, 'weight' => 395, 'def' => 1],
                ],
            ],
            [
                'id' => 9, 'brand_id' => 4, 'category_id' => 1, 'extra_cats' => [4, 9, 11],
                'sku' => 'ATL-BLE-009', 'name' => 'Bleu Souverain Pour Homme', 'slug' => 'bleu-souverain-pour-homme',
                'short_description' => 'Grapefruit segar, jahe biru, sage aromatik, dan ambroxan maskulin modern.',
                'description' => '<p>Dirancang bagi pria pemimpin masa kini. <strong>Bleu Souverain</strong> memadukan ledakan sitrus grapefruit dengan ketajaman jahe, aromatic clary sage, dan dasar cedar-ambroxan yang bersih nan karismatik.</p>',
                'base_price' => 1650000, 'discount_price' => 1450000, 'concentration' => 'Eau de Parfum', 'gender' => 'Pria',
                'scent_character' => 'Fresh Aromatic, Blue Woody, Crisp Amber',
                'longevity_info' => '8 – 11 Jam (Serbaguna untuk kantor maupun acara formal)',
                'sillage_info' => 'Kuat & Bersih',
                'top_notes' => 'Pink Grapefruit, Sicilian Bergamot, Cool Mint',
                'middle_notes' => 'Blue Ginger, Clary Sage, Geranium Bourbon',
                'base_notes' => 'Ambroxan, Atlas Cedar, Smoky Incense, Vetiver',
                'img_key' => 'bleu-souverain', 'is_featured' => 1, 'is_recommended' => 1, 'is_flash_sale' => 1,
                'variants' => [
                    ['sku' => 'ATL-BLE-009-50',  'name' => '50 ml',  'ml' => 50,  'price' => 1120000, 'disc' => 990000,  'stock' => 26, 'weight' => 270, 'def' => 0],
                    ['sku' => 'ATL-BLE-009-100', 'name' => '100 ml', 'ml' => 100, 'price' => 1650000, 'disc' => 1450000, 'stock' => 18, 'weight' => 410, 'def' => 1],
                ],
            ],
            [
                'id' => 10, 'brand_id' => 5, 'category_id' => 2, 'extra_cats' => [6, 10],
                'sku' => 'VLN-VAN-010', 'name' => 'Vanille Orchidée Privée', 'slug' => 'vanille-orchidee-privee',
                'short_description' => 'Vanilla hitam Tahiti, anggrek beludru, praline panggang, dan tonka bean.',
                'description' => '<p>Gourmand kelas atas yang dewasa dan memikat tanpa terasa berlebihan. <strong>Vanille Orchidée Privée</strong> menggunakan biji vanilla Tahiti murni yang disempurnakan dengan bitter almond, anggrek hitam, dan kayu guaiac.</p>',
                'base_price' => 2250000, 'discount_price' => null, 'concentration' => 'Extrait de Parfum', 'gender' => 'Wanita',
                'scent_character' => 'Velvet Gourmand, Dark Vanilla, Floral Amber',
                'longevity_info' => '10 – 13 Jam',
                'sillage_info' => 'Moderat – Memikat',
                'top_notes' => 'Bitter Almond, Blood Mandarin, Rum Accord',
                'middle_notes' => 'Black Orchid, Heliotrope, Jasmine Absolute',
                'base_notes' => 'Tahitian Vanilla Pod, Roasted Tonka, Guaiac Wood',
                'img_key' => 'vanille-orchidee', 'is_featured' => 0, 'is_recommended' => 0, 'is_flash_sale' => 0,
                'variants' => [
                    ['sku' => 'VLN-VAN-010-50',  'name' => '50 ml Limited',  'ml' => 50,  'price' => 1490000, 'disc' => null, 'stock' => 0, 'weight' => 280, 'def' => 0], // Out of stock variant showcase
                    ['sku' => 'VLN-VAN-010-100', 'name' => '100 ml Limited', 'ml' => 100, 'price' => 2250000, 'disc' => null, 'stock' => 0, 'weight' => 420, 'def' => 1], // Out of stock showcase (PRD 3.1.B Produk tersedia dan habis)
                ],
            ],
        ];

        $flashEnd = date('Y-m-d H:i:s', strtotime('+14 days'));
        foreach ($catalog as $item) {
            $totalStock = array_sum(array_column($item['variants'], 'stock'));
            $mainImg    = 'uploads/products/' . $item['img_key'] . '.svg';
            $altImg     = 'uploads/products/' . $item['img_key'] . '-2.svg';

            $db->table('products')->insert([
                'id'                  => $item['id'],
                'brand_id'            => $item['brand_id'],
                'category_id'         => $item['category_id'],
                'sku'                 => $item['sku'],
                'name'                => $item['name'],
                'slug'                => $item['slug'],
                'short_description'   => $item['short_description'],
                'description'         => $item['description'],
                'base_price'          => $item['base_price'],
                'discount_price'      => $item['discount_price'],
                'stock'               => $totalStock,
                'low_stock_threshold' => 10,
                'weight_grams'        => 400,
                'volume_ml'           => 100,
                'concentration'       => $item['concentration'],
                'gender'              => $item['gender'],
                'scent_character'     => $item['scent_character'],
                'longevity_info'      => $item['longevity_info'],
                'sillage_info'        => $item['sillage_info'],
                'top_notes'           => $item['top_notes'],
                'middle_notes'        => $item['middle_notes'],
                'base_notes'          => $item['base_notes'],
                'main_image'          => $mainImg,
                'is_featured'         => $item['is_featured'],
                'is_recommended'      => $item['is_recommended'],
                'is_flash_sale'       => $item['is_flash_sale'],
                'flash_sale_end'      => $item['is_flash_sale'] ? $flashEnd : null,
                'is_active'           => 1,
                'sold_count'          => 0,
                'rating_avg'          => 0,
                'rating_count'        => 0,
                'meta_title'          => $item['name'] . ' | L\'Essence Haute Parfumerie',
                'meta_description'    => $item['short_description'],
                'created_at'          => $now,
                'updated_at'          => $now,
            ]);

            $catIds = array_unique(array_merge([$item['category_id']], $item['extra_cats']));
            foreach ($catIds as $cid) {
                $db->table('product_category')->insert([
                    'product_id'  => $item['id'],
                    'category_id' => $cid,
                ]);
            }

            $db->table('product_images')->insertBatch([
                ['product_id' => $item['id'], 'image_path' => $mainImg, 'alt_text' => $item['name'] . ' Tampak Depan', 'is_primary' => 1, 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['product_id' => $item['id'], 'image_path' => $altImg,  'alt_text' => $item['name'] . ' Kemasan Eksklusif', 'is_primary' => 0, 'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now],
            ]);

            foreach ($item['variants'] as $v) {
                $db->table('product_variants')->insert([
                    'product_id'          => $item['id'],
                    'sku'                 => $v['sku'],
                    'variant_name'        => $v['name'],
                    'volume_ml'           => $v['ml'],
                    'price'               => $v['price'],
                    'discount_price'      => $v['disc'],
                    'stock'               => $v['stock'],
                    'reserved_stock'      => 0,
                    'low_stock_threshold' => 5,
                    'weight_grams'        => $v['weight'],
                    'is_default'          => $v['def'],
                    'is_active'           => 1,
                    'created_at'          => $now,
                    'updated_at'          => $now,
                ]);
                $variantId = (int) $db->insertID();

                if ($v['stock'] > 0) {
                    $db->table('inventory_movements')->insert([
                        'product_id'         => $item['id'],
                        'product_variant_id' => $variantId,
                        'movement_type'      => 'in',
                        'quantity'           => $v['stock'],
                        'stock_before'       => 0,
                        'stock_after'        => $v['stock'],
                        'reference_code'     => 'INIT-STOCK',
                        'notes'              => 'Stok awal persediaan gudang',
                        'created_by'         => 1,
                        'created_at'         => $now,
                    ]);
                }
            }
        }

        // 8. Coupons
        $coupons = [
            [
                'code'                 => 'WELCOME15',
                'name'                 => 'Diskon Sambutan Pelanggan Baru 15%',
                'description'          => 'Potongan 15% hingga Rp 150.000 dengan minimum belanja Rp 500.000.',
                'discount_type'        => 'percentage',
                'discount_value'       => 15.00,
                'min_purchase'         => 500000,
                'max_discount'         => 150000,
                'category_id'          => null,
                'usage_limit'          => 200,
                'usage_limit_per_user' => 1,
                'used_count'           => 0,
                'start_date'           => date('Y-m-d 00:00:00', strtotime('-7 days')),
                'end_date'             => date('Y-m-d 23:59:59', strtotime('+180 days')),
                'is_active'            => 1,
                'created_at'           => $now,
                'updated_at'           => $now,
            ],
            [
                'code'                 => 'LUXURY100K',
                'name'                 => 'Voucher Belanja Rp 100.000',
                'description'          => 'Potongan langsung Rp 100.000 untuk pembelian minimum Rp 1.200.000.',
                'discount_type'        => 'fixed',
                'discount_value'       => 100000,
                'min_purchase'         => 1200000,
                'max_discount'         => 100000,
                'category_id'          => null,
                'usage_limit'          => 100,
                'usage_limit_per_user' => 2,
                'used_count'           => 0,
                'start_date'           => date('Y-m-d 00:00:00', strtotime('-7 days')),
                'end_date'             => date('Y-m-d 23:59:59', strtotime('+180 days')),
                'is_active'            => 1,
                'created_at'           => $now,
                'updated_at'           => $now,
            ],
            [
                'code'                 => 'ARABIAN10',
                'name'                 => 'Spesial Koleksi Parfum Arab 10%',
                'description'          => 'Diskon 10% khusus produk kategori Parfum Arab.',
                'discount_type'        => 'percentage',
                'discount_value'       => 10.00,
                'min_purchase'         => 750000,
                'max_discount'         => 250000,
                'category_id'          => 8,
                'usage_limit'          => 50,
                'usage_limit_per_user' => 2,
                'used_count'           => 0,
                'start_date'           => date('Y-m-d 00:00:00', strtotime('-7 days')),
                'end_date'             => date('Y-m-d 23:59:59', strtotime('+90 days')),
                'is_active'            => 1,
                'created_at'           => $now,
                'updated_at'           => $now,
            ],
        ];
        $db->table('coupons')->insertBatch($coupons);

        // 9. Banners
        $banners = [
            [
                'title'       => 'Oud Royal & Velvet Amber',
                'subtitle'    => 'COLLECTION PRIVÉE 2026',
                'badge_text'  => 'Edisi Terbatas',
                'description' => 'Temukan harmoni ekstrak oud Kamboja dan mawar Damaskus dalam konsentrasi Extrait de Parfum berketahanan tinggi.',
                'image_path'  => 'uploads/banners/hero-1.svg',
                'button_text' => 'Jelajahi Koleksi',
                'button_url'  => '/catalog?concentration=Extrait+de+Parfum',
                'position'    => 'hero',
                'sort_order'  => 1,
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'title'       => 'Rose de Mai & White Cashmere',
                'subtitle'    => 'LUMIÈRE FLORALE PARIS',
                'badge_text'  => 'Best Seller',
                'description' => 'Keanggunan kelopak mawar Grasse pilihan yang dipetik saat fajar untuk jejak aroma lembut nan berkelas.',
                'image_path'  => 'uploads/banners/hero-2.svg',
                'button_text' => 'Belanja Parfum Wanita',
                'button_url'  => '/catalog?gender=Wanita',
                'position'    => 'hero',
                'sort_order'  => 2,
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'title'       => 'Neroli Riviera & Mediterranean Citrus',
                'subtitle'    => 'ATELIER LUMIÈRE',
                'badge_text'  => 'Koleksi Segar',
                'description' => 'Kesegaran sitrus Amalfi dan neroli Tunisia untuk menemani mobilitas harian di iklim tropis.',
                'image_path'  => 'uploads/banners/hero-3.svg',
                'button_text' => 'Lihat Parfum Fresh',
                'button_url'  => '/catalog?category=parfum-fresh',
                'position'    => 'hero',
                'sort_order'  => 3,
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'title'       => 'Istimewa Pelanggan Baru: Diskon 15%',
                'subtitle'    => 'GUNAKAN VOUCHER: WELCOME15',
                'badge_text'  => 'Voucher Eksklusif',
                'description' => 'Nikmati potongan 15% hingga Rp 150.000 untuk transaksi pertama Anda di L\'Essence Haute Parfumerie.',
                'image_path'  => 'uploads/banners/promo-1.svg',
                'button_text' => 'Belanja Sekarang',
                'button_url'  => '/catalog',
                'position'    => 'promo',
                'sort_order'  => 1,
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'title'       => 'Layanan Luxury Gift Box & Kartu Personal',
                'subtitle'    => 'GIFTING ATELIER',
                'badge_text'  => 'Complimentary',
                'description' => 'Setiap pembelian dikemas dengan kotak hardbox berlapis beludru, segel pita emas, dan jaminan keaslian 100%.',
                'image_path'  => 'uploads/banners/promo-2.svg',
                'button_text' => 'Pelajari Selengkapnya',
                'button_url'  => '/page/halaman-promosi',
                'position'    => 'promo',
                'sort_order'  => 2,
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];
        $db->table('banners')->insertBatch($banners);

        // 10. Dynamic Website Settings
        $homepageSections = json_encode([
            ['key' => 'categories',   'label' => 'Kategori Pilihan',     'enabled' => true, 'limit' => 6],
            ['key' => 'featured',     'label' => 'Parfum Unggulan',      'enabled' => true, 'limit' => 4],
            ['key' => 'discounted',   'label' => 'Penawaran Spesial',    'enabled' => true, 'limit' => 4],
            ['key' => 'bestsellers',  'label' => 'Parfum Terlaris',      'enabled' => true, 'limit' => 4],
            ['key' => 'newest',       'label' => 'Koleksi Terbaru',      'enabled' => true, 'limit' => 4],
            ['key' => 'recommended',  'label' => 'Rekomendasi Kurator',  'enabled' => true, 'limit' => 4],
            ['key' => 'brands',       'label' => 'Brand Pilihan',        'enabled' => true, 'limit' => 6],
            ['key' => 'testimonials', 'label' => 'Testimoni Pelanggan',  'enabled' => true, 'limit' => 3],
            ['key' => 'newsletter',   'label' => 'Berlangganan Jurnal',  'enabled' => true, 'limit' => 1],
        ]);

        $settings = [
            // General
            ['setting_group' => 'general', 'setting_key' => 'store_name',        'setting_value' => 'L\'Essence Royale', 'setting_type' => 'text', 'is_public' => 1],
            ['setting_group' => 'general', 'setting_key' => 'store_tagline',     'setting_value' => 'Haute Parfumerie & Artisan Fragrance Boutique', 'setting_type' => 'text', 'is_public' => 1],
            ['setting_group' => 'general', 'setting_key' => 'store_description', 'setting_value' => 'Butik parfum kurasi resmi yang menghadirkan koleksi Eau de Parfum, Extrait de Parfum, parfum niche Eropa, Timur Tengah, dan artisan Nusantara 100% autentik.', 'setting_type' => 'textarea', 'is_public' => 1],
            ['setting_group' => 'general', 'setting_key' => 'store_address',     'setting_value' => 'Plaza Senayan Arcade Lt. 1 No. 18, Jl. Asia Afrika, Jakarta Pusat 10270', 'setting_type' => 'textarea', 'is_public' => 1],
            ['setting_group' => 'general', 'setting_key' => 'store_email',       'setting_value' => 'concierge@luxuryperfume.id', 'setting_type' => 'text', 'is_public' => 1],
            ['setting_group' => 'general', 'setting_key' => 'store_phone',       'setting_value' => '(021) 5790-8899', 'setting_type' => 'text', 'is_public' => 1],
            ['setting_group' => 'general', 'setting_key' => 'store_whatsapp',    'setting_value' => '6281199887700', 'setting_type' => 'text', 'is_public' => 1],
            ['setting_group' => 'general', 'setting_key' => 'whatsapp_enabled',  'setting_value' => '1', 'setting_type' => 'boolean', 'is_public' => 1],
            ['setting_group' => 'general', 'setting_key' => 'whatsapp_greeting', 'setting_value' => 'Halo Concierge L\'Essence Royale, saya ingin berkonsultasi mengenai parfum.', 'setting_type' => 'text', 'is_public' => 1],
            ['setting_group' => 'general', 'setting_key' => 'currency_code',     'setting_value' => 'IDR', 'setting_type' => 'text', 'is_public' => 1],
            ['setting_group' => 'general', 'setting_key' => 'currency_symbol',   'setting_value' => 'Rp', 'setting_type' => 'text', 'is_public' => 1],
            ['setting_group' => 'general', 'setting_key' => 'timezone',          'setting_value' => 'Asia/Jakarta', 'setting_type' => 'text', 'is_public' => 1],
            ['setting_group' => 'social',  'setting_key' => 'social_instagram',  'setting_value' => 'https://instagram.com/lessenceroyale.id', 'setting_type' => 'text', 'is_public' => 1],
            ['setting_group' => 'social',  'setting_key' => 'social_tiktok',     'setting_value' => 'https://tiktok.com/@lessenceroyale.id', 'setting_type' => 'text', 'is_public' => 1],
            ['setting_group' => 'social',  'setting_key' => 'social_facebook',   'setting_value' => 'https://facebook.com/lessenceroyale.id', 'setting_type' => 'text', 'is_public' => 1],
            ['setting_group' => 'social',  'setting_key' => 'social_youtube',    'setting_value' => 'https://youtube.com/@lessenceroyale', 'setting_type' => 'text', 'is_public' => 1],

            // Appearance
            ['setting_group' => 'appearance', 'setting_key' => 'primary_color',     'setting_value' => '#141414', 'setting_type' => 'color', 'is_public' => 1],
            ['setting_group' => 'appearance', 'setting_key' => 'secondary_color',   'setting_value' => '#FAF8F5', 'setting_type' => 'color', 'is_public' => 1],
            ['setting_group' => 'appearance', 'setting_key' => 'accent_color',      'setting_value' => '#C5A059', 'setting_type' => 'color', 'is_public' => 1],
            ['setting_group' => 'appearance', 'setting_key' => 'font_heading',      'setting_value' => 'Cormorant Garamond', 'setting_type' => 'text', 'is_public' => 1],
            ['setting_group' => 'appearance', 'setting_key' => 'font_body',         'setting_value' => 'Plus Jakarta Sans', 'setting_type' => 'text', 'is_public' => 1],
            ['setting_group' => 'appearance', 'setting_key' => 'logo_header',       'setting_value' => 'uploads/logos/logo-header.svg', 'setting_type' => 'image', 'is_public' => 1],
            ['setting_group' => 'appearance', 'setting_key' => 'logo_footer',       'setting_value' => 'uploads/logos/logo-footer.svg', 'setting_type' => 'image', 'is_public' => 1],
            ['setting_group' => 'appearance', 'setting_key' => 'favicon',           'setting_value' => 'uploads/logos/favicon.svg', 'setting_type' => 'image', 'is_public' => 1],
            ['setting_group' => 'appearance', 'setting_key' => 'footer_about',      'setting_value' => 'Menghadirkan pengalaman berbelanja parfum mewah yang terkurasi dengan garansi keaslian 100%, penyimpanan suhu terkontrol, dan pengiriman berasuransi ke seluruh Indonesia.', 'setting_type' => 'textarea', 'is_public' => 1],
            ['setting_group' => 'appearance', 'setting_key' => 'footer_copyright',  'setting_value' => '© 2026 L\'Essence Royale Haute Parfumerie. Seluruh hak cipta dilindungi.', 'setting_type' => 'text', 'is_public' => 1],
            ['setting_group' => 'homepage',   'setting_key' => 'homepage_sections', 'setting_value' => $homepageSections, 'setting_type' => 'json', 'is_public' => 1],
            ['setting_group' => 'homepage',   'setting_key' => 'products_per_row',  'setting_value' => '4', 'setting_type' => 'number', 'is_public' => 1],
            ['setting_group' => 'homepage',   'setting_key' => 'announcement_bar',  'setting_value' => 'GRATIS ONGKIR UNTUK PEMBELIAN DI ATAS RP 1.500.000 • GUNAKAN KODE WELCOME15 UNTUK DISKON 15%', 'setting_type' => 'text', 'is_public' => 1],

            // Payment & Midtrans
            ['setting_group' => 'payment', 'setting_key' => 'midtrans_enabled',          'setting_value' => '1', 'setting_type' => 'boolean', 'is_public' => 1],
            ['setting_group' => 'payment', 'setting_key' => 'midtrans_environment',      'setting_value' => 'sandbox', 'setting_type' => 'text', 'is_public' => 0],
            ['setting_group' => 'payment', 'setting_key' => 'midtrans_merchant_id',      'setting_value' => '', 'setting_type' => 'text', 'is_public' => 0],
            ['setting_group' => 'payment', 'setting_key' => 'midtrans_client_key',       'setting_value' => '', 'setting_type' => 'secret', 'is_public' => 0],
            ['setting_group' => 'payment', 'setting_key' => 'midtrans_server_key',       'setting_value' => '', 'setting_type' => 'secret', 'is_public' => 0],
            ['setting_group' => 'payment', 'setting_key' => 'midtrans_enabled_payments', 'setting_value' => 'credit_card,bca_va,bni_va,bri_va,permata_va,gopay,shopeepay,qris', 'setting_type' => 'text', 'is_public' => 0],
            ['setting_group' => 'payment', 'setting_key' => 'payment_expiry_hours',      'setting_value' => '24', 'setting_type' => 'number', 'is_public' => 1],

            // COD Configuration
            ['setting_group' => 'cod', 'setting_key' => 'cod_enabled',           'setting_value' => '1', 'setting_type' => 'boolean', 'is_public' => 1],
            ['setting_group' => 'cod', 'setting_key' => 'cod_fee',               'setting_value' => '15000', 'setting_type' => 'number', 'is_public' => 1],
            ['setting_group' => 'cod', 'setting_key' => 'cod_min_amount',        'setting_value' => '150000', 'setting_type' => 'number', 'is_public' => 1],
            ['setting_group' => 'cod', 'setting_key' => 'cod_max_amount',        'setting_value' => '5000000', 'setting_type' => 'number', 'is_public' => 1],
            ['setting_group' => 'cod', 'setting_key' => 'cod_allowed_provinces', 'setting_value' => 'DKI Jakarta,Jawa Barat,Banten,Jawa Tengah,DI Yogyakarta,Jawa Timur,Bali', 'setting_type' => 'textarea', 'is_public' => 1],

            // Shipping Configuration
            ['setting_group' => 'shipping', 'setting_key' => 'shipping_jabodetabek', 'setting_value' => '18000', 'setting_type' => 'number', 'is_public' => 1],
            ['setting_group' => 'shipping', 'setting_key' => 'shipping_jawa_bali',   'setting_value' => '28000', 'setting_type' => 'number', 'is_public' => 1],
            ['setting_group' => 'shipping', 'setting_key' => 'shipping_luar_jawa',   'setting_value' => '48000', 'setting_type' => 'number', 'is_public' => 1],
            ['setting_group' => 'shipping', 'setting_key' => 'free_shipping_min',    'setting_value' => '1500000', 'setting_type' => 'number', 'is_public' => 1],
        ];
        foreach ($settings as &$s) {
            $s['created_at'] = $now;
            $s['updated_at'] = $now;
        }
        unset($s);
        $db->table('website_settings')->insertBatch($settings);

        // 11. Navigation Menus
        $menus = [
            ['location' => 'header',      'title' => 'Beranda',             'url' => '/',                           'sort_order' => 1, 'is_active' => 1],
            ['location' => 'header',      'title' => 'Katalog Parfum',      'url' => '/catalog',                    'sort_order' => 2, 'is_active' => 1],
            ['location' => 'header',      'title' => 'Parfum Pria',         'url' => '/catalog?gender=Pria',        'sort_order' => 3, 'is_active' => 1],
            ['location' => 'header',      'title' => 'Parfum Wanita',       'url' => '/catalog?gender=Wanita',      'sort_order' => 4, 'is_active' => 1],
            ['location' => 'header',      'title' => 'Unisex & Niche',      'url' => '/catalog?gender=Unisex',      'sort_order' => 5, 'is_active' => 1],
            ['location' => 'header',      'title' => 'Promosi',             'url' => '/page/halaman-promosi',       'sort_order' => 6, 'is_active' => 1],
            ['location' => 'header',      'title' => 'Jurnal Aroma',        'url' => '/blog',                       'sort_order' => 7, 'is_active' => 1],
            ['location' => 'header',      'title' => 'Lacak Pesanan',       'url' => '/track-order',                'sort_order' => 8, 'is_active' => 1],
            ['location' => 'footer_shop', 'title' => 'Semua Parfum',        'url' => '/catalog',                    'sort_order' => 1, 'is_active' => 1],
            ['location' => 'footer_shop', 'title' => 'Extrait de Parfum',   'url' => '/catalog?concentration=Extrait+de+Parfum', 'sort_order' => 2, 'is_active' => 1],
            ['location' => 'footer_shop', 'title' => 'Koleksi Parfum Arab', 'url' => '/catalog?category=parfum-arab', 'sort_order' => 3, 'is_active' => 1],
            ['location' => 'footer_shop', 'title' => 'Artisan Lokal',       'url' => '/catalog?category=parfum-lokal', 'sort_order' => 4, 'is_active' => 1],
            ['location' => 'footer_info', 'title' => 'Tentang Kami',        'url' => '/page/tentang-kami',          'sort_order' => 1, 'is_active' => 1],
            ['location' => 'footer_info', 'title' => 'Hubungi Kami',        'url' => '/page/kontak',                'sort_order' => 2, 'is_active' => 1],
            ['location' => 'footer_info', 'title' => 'FAQ',                 'url' => '/page/faq',                   'sort_order' => 3, 'is_active' => 1],
            ['location' => 'footer_info', 'title' => 'Kebijakan Pengiriman','url' => '/page/kebijakan-pengiriman',  'sort_order' => 4, 'is_active' => 1],
            ['location' => 'footer_info', 'title' => 'Kebijakan Pengembalian','url'=> '/page/kebijakan-pengembalian','sort_order' => 5, 'is_active' => 1],
            ['location' => 'footer_info', 'title' => 'Kebijakan Privasi',   'url' => '/page/kebijakan-privasi',     'sort_order' => 6, 'is_active' => 1],
            ['location' => 'footer_info', 'title' => 'Syarat & Ketentuan',  'url' => '/page/syarat-dan-ketentuan',  'sort_order' => 7, 'is_active' => 1],
        ];
        foreach ($menus as &$m) {
            $m['target']     = '_self';
            $m['created_at'] = $now;
            $m['updated_at'] = $now;
        }
        unset($m);
        $db->table('navigation_menus')->insertBatch($menus);

        // 12. CMS Pages & Blog Articles (All required pages in PRD 3.10)
        $pages = [
            [
                'page_type' => 'page', 'title' => 'Tentang Kami', 'slug' => 'tentang-kami',
                'excerpt' => 'Mengenal filosofi kurasi wewangian mewah dan komitmen keaslian L\'Essence Royale.',
                'content' => '<h3>Warisan & Filosofi Kurasi</h3><p>L\'Essence Royale hadir sebagai destinasi utama pencinta wewangian mewah di Indonesia. Kami bekerja sama langsung dengan distributor resmi dan rumah parfum artisan dari Prancis, Italia, Timur Tengah, hingga perfumer terbaik Nusantara.</p><h3>Standar Penyimpanan Ruang Dingin</h3><p>Setiap flacon disimpan dalam ruang bersuhu terkontrol (18–20°C) bebas paparan sinar UV untuk menjaga keutuhan molekul top, middle, dan base notes hingga tiba di tangan Anda.</p>',
            ],
            [
                'page_type' => 'page', 'title' => 'Kontak Kami', 'slug' => 'kontak',
                'excerpt' => 'Layanan Fragrance Concierge kami siap mendampingi konsultasi aroma dan pesanan Anda.',
                'content' => '<h3>Butik & Layanan Pelanggan</h3><p><strong>Alamat Butik:</strong> Plaza Senayan Arcade Lt. 1 No. 18, Jakarta Pusat 10270</p><p><strong>Jam Operasional:</strong> Senin – Minggu, 10.00 – 22.00 WIB</p><p><strong>Email Concierge:</strong> concierge@luxuryperfume.id</p><p><strong>Telepon / WhatsApp:</strong> (021) 5790-8899 / +62 811-9988-7700</p>',
            ],
            [
                'page_type' => 'page', 'title' => 'Pertanyaan yang Sering Diajukan (FAQ)', 'slug' => 'faq',
                'excerpt' => 'Jawaban lengkap seputar keaslian parfum, metode pembayaran Midtrans & COD, serta pengiriman.',
                'content' => '<h4>1. Apakah seluruh parfum dijamin 100% original?</h4><p>Ya, seluruh produk di L\'Essence Royale bergaransi 100% autentik lengkap dengan batch code resmi dan segel pabrik.</p><h4>2. Metode pembayaran apa saja yang tersedia?</h4><p>Kami melayani pembayaran instan terverifikasi melalui Midtrans (Virtual Account BCA/BNI/BRI/Permata, QRIS, GoPay, ShopeePay, Kartu Kredit) serta Cash on Delivery (COD) untuk wilayah terpilih.</p><h4>3. Bagaimana perbedaan Extrait de Parfum, EDP, dan EDT?</h4><p>Extrait de Parfum memiliki konsentrasi minyak wangi 25–35% (ketahanan 10–16 jam), Eau de Parfum 15–20% (8–11 jam), dan Eau de Toilette 8–12% (5–7 jam).</p>',
            ],
            [
                'page_type' => 'page', 'title' => 'Kebijakan Privasi', 'slug' => 'kebijakan-privasi',
                'excerpt' => 'Komitmen perlindungan data pribadi pelanggan sesuai standar keamanan informasi.',
                'content' => '<h3>Perlindungan Data Pelanggan</h3><p>Kami menjaga kerahasiaan data identitas, alamat pengiriman, dan riwayat transaksi Anda. Seluruh password disimpan menggunakan algoritma enkripsi satu arah (bcrypt/argon) dan transaksi pembayaran diproses melalui koneksi terenkripsi bersama Midtrans.</p>',
            ],
            [
                'page_type' => 'page', 'title' => 'Syarat dan Ketentuan', 'slug' => 'syarat-dan-ketentuan',
                'excerpt' => 'Ketentuan penggunaan layanan belanja online di L\'Essence Royale.',
                'content' => '<h3>Ketentuan Pemesanan & Pembayaran</h3><p>Pesanan dengan metode Midtrans wajib diselesaikan sebelum batas waktu pembayaran (24 jam) agar stok yang dicadangkan tidak dilepas secara otomatis oleh sistem. Untuk pesanan COD, pembeli wajib memastikan nomor telepon aktif dan menyiapkan pembayaran sesuai total tagihan saat kurir tiba.</p>',
            ],
            [
                'page_type' => 'page', 'title' => 'Kebijakan Pengiriman', 'slug' => 'kebijakan-pengiriman',
                'excerpt' => 'Standar pengemasan ekstra aman dengan bubble wrap berlapis, hardbox, dan asuransi pengiriman.',
                'content' => '<h3>Pengemasan Khusus Botol Kaca</h3><p>Setiap botol parfum dilindungi honey-comb wrap tebal, kotak pelindung ganda, dan asuransi penuh. Pesanan yang terkonfirmasi sebelum pukul 15.00 WIB diproses pada hari kerja yang sama.</p>',
            ],
            [
                'page_type' => 'page', 'title' => 'Kebijakan Pengembalian', 'slug' => 'kebijakan-pengembalian',
                'excerpt' => 'Garansi penggantian produk baru apabila terjadi kerusakan saat pengiriman.',
                'content' => '<h3>Prosedur Klaim Garansi Pengiriman</h3><p>Apabila botol diterima dalam keadaan pecah, bocor, atau tidak sesuai pesanan, pelanggan dapat mengajukan klaim maksimal 2x24 jam sejak status paket diterima dengan melampirkan video unboxing tanpa jeda.</p>',
            ],
            [
                'page_type' => 'promo', 'title' => 'Program Promosi & Voucher Eksklusif', 'slug' => 'halaman-promosi',
                'excerpt' => 'Nikmati penawaran spesial pelanggan baru, voucher belanja, dan layanan kemasan hadiah.',
                'content' => '<h3>Voucher Aktif Bulan Ini</h3><ul><li><strong>WELCOME15</strong> — Diskon 15% (maks. Rp 150.000) dengan min. belanja Rp 500.000.</li><li><strong>LUXURY100K</strong> — Potongan Rp 100.000 untuk min. belanja Rp 1.200.000.</li><li><strong>ARABIAN10</strong> — Diskon 10% khusus koleksi Parfum Arab min. belanja Rp 750.000.</li></ul>',
            ],
            [
                'page_type' => 'article', 'title' => 'Panduan Memahami Piramida Aroma: Top, Middle, dan Base Notes', 'slug' => 'panduan-piramida-aroma-parfum',
                'excerpt' => 'Mengapa wangi parfum berubah setelah 30 menit di kulit? Pelajari rahasia arsitektur piramida aroma.',
                'content' => '<p>Setiap parfum mewah dirancang layaknya simfoni musik yang terdiri atas tiga babak. <strong>Top Notes</strong> adalah kesan pertama yang langsung tercium dalam 5–15 menit pertama—biasanya sitrus seperti bergamot atau rempah segar.</p><p>Setelah top notes menguap, <strong>Middle Notes (Heart Notes)</strong> mulai mekar selama 2–4 jam, menampilkan karakter utama seperti mawar Grasse, melati, atau lavender. Akhirnya, <strong>Base Notes</strong> seperti oud, sandalwood, vanilla, dan ambergris bertahan paling lama dan menyatu dengan kehangatan alami kulit Anda.</p>',
            ],
            [
                'page_type' => 'article', 'title' => '5 Cara Menyimpan Koleksi Parfum Agar Kualitas Aroma Tetap Sempurna', 'slug' => 'cara-menyimpan-koleksi-parfum',
                'excerpt' => 'Hindari kesalahan umum menyimpan parfum di kamar mandi atau dekat jendela agar molekul aroma tidak teroksidasi.',
                'content' => '<p>Cahaya matahari langsung, fluktuasi suhu ekstrem, dan kelembapan tinggi adalah musuh utama parfum berkualitas tinggi. Simpanlah botol parfum di dalam kotak aslinya pada lemari yang sejuk dan kering, serta selalu tutup rapat cap atomizer setelah digunakan.</p>',
            ],
            [
                'page_type' => 'article', 'title' => 'Mengenal Keistimewaan Extrait de Parfum Dibandingkan Eau de Parfum', 'slug' => 'perbedaan-extrait-dan-eau-de-parfum',
                'excerpt' => 'Ketahui konsentrasi minyak esensial dan cara pengaplikasian terbaik untuk Extrait de Parfum.',
                'content' => '<p>Extrait de Parfum mengandung konsentrasi senyawa aromatik paling murni (25% hingga 40%) dengan kadar alkohol lebih rendah. Cukup 2–3 semprotan pada titik nadi (pergelangan tangan, leher, belakang telinga) tanpa digosok agar struktur molekul top notes tidak pecah.</p>',
            ],
        ];
        foreach ($pages as &$pg) {
            $pg['author_name']      = 'Tim Kurator L\'Essence';
            $pg['featured_image']   = 'uploads/banners/hero-1.svg';
            $pg['meta_title']       = $pg['title'] . ' | L\'Essence Royale';
            $pg['meta_description'] = $pg['excerpt'];
            $pg['is_published']     = 1;
            $pg['published_at']     = $now;
            $pg['created_at']       = $now;
            $pg['updated_at']       = $now;
        }
        unset($pg);
        $db->table('pages')->insertBatch($pages);

        // 13. Testimonials
        $testimonials = [
            [
                'customer_name'  => 'Clarissa Halim',
                'customer_title' => 'Kolektor Niche Fragrance, Surabaya',
                'product_name'   => 'Oud Velours Extrait (100 ml)',
                'rating'         => 5,
                'quote'          => 'Kualitas pengemasan luar biasa mewah dan aman. Oud Velours benar-benar autentik, sekali semprot di sore hari wanginya masih tercium lembut di blazer keesokan paginya.',
                'sort_order'     => 1,
                'is_active'      => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'customer_name'  => 'dr. Hendra Mahendra',
                'customer_title' => 'Pelanggan Setia, Jakarta Selatan',
                'product_name'   => 'Bleu Souverain Pour Homme (100 ml)',
                'rating'         => 5,
                'quote'          => 'Proses checkout sangat mulus dengan Midtrans Virtual Account, status pesanan otomatis terupdate dan paket tiba keesokan harinya dalam kondisi sempurna.',
                'sort_order'     => 2,
                'is_active'      => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'customer_name'  => 'Safira Azzahra',
                'customer_title' => 'Entrepreneur, Bandung',
                'product_name'   => 'Cendana Nusantara Reserve (100 ml)',
                'rating'         => 5,
                'quote'          => 'Bangga ada butik parfum yang mengkurasi parfum artisan lokal sejajar dengan rumah parfum Eropa. Karakter kayu cendananya sangat halus dan menenangkan.',
                'sort_order'     => 3,
                'is_active'      => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ];
        $db->table('testimonials')->insertBatch($testimonials);

        $this->call('LuxuryRedesignSeeder');
        $this->call('LandingPageCmsSeeder');
    }
}
