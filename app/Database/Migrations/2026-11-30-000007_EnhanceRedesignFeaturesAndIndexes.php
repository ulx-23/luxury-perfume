<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class EnhanceRedesignFeaturesAndIndexes extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        $db->resetDataCache();

        // 1. Additive columns on products (fragrance_family, hover_image)
        if (! $db->fieldExists('fragrance_family', 'products')) {
            $this->forge->addColumn('products', [
                'fragrance_family' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 80,
                    'null'       => true,
                    'after'      => 'gender',
                ],
                'hover_image' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'main_image',
                ],
            ]);
        }

        // 2. Additive columns on banners (secondary CTA for Hero Section 4.1)
        if (! $db->fieldExists('secondary_button_text', 'banners')) {
            $this->forge->addColumn('banners', [
                'secondary_button_text' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 80,
                    'null'       => true,
                    'after'      => 'button_url',
                ],
                'secondary_button_url' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'secondary_button_text',
                ],
            ]);
        }

        // 3. Additive column on orders for selected shipping service code
        if (! $db->fieldExists('shipping_service', 'orders')) {
            $this->forge->addColumn('orders', [
                'shipping_service' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 80,
                    'default'    => 'Reguler Berasuransi',
                    'after'      => 'shipping_cost',
                ],
            ]);
        }

        // 4. Composite Performance Indexes (Phase 7)
        $indexes = [
            'products' => [
                'idx_products_active_cat_brand' => 'CREATE INDEX idx_products_active_cat_brand ON products (is_active, category_id, brand_id)',
                'idx_products_active_sold'      => 'CREATE INDEX idx_products_active_sold ON products (is_active, sold_count)',
                'idx_products_gender_conc'      => 'CREATE INDEX idx_products_gender_conc ON products (gender, concentration)',
                'idx_products_rating'           => 'CREATE INDEX idx_products_rating ON products (is_active, rating_avg)',
            ],
            'orders' => [
                'idx_orders_created_pay_ord'    => 'CREATE INDEX idx_orders_created_pay_ord ON orders (created_at, payment_status, order_status)',
            ],
            'reviews' => [
                'idx_reviews_prod_status_rate'  => 'CREATE INDEX idx_reviews_prod_status_rate ON reviews (product_id, status, rating)',
            ],
        ];

        foreach ($indexes as $table => $idxMap) {
            $existing = $db->getIndexData($table);
            foreach ($idxMap as $idxName => $sql) {
                if (! isset($existing[$idxName])) {
                    $db->query($sql);
                }
            }
        }
    }

    public function down()
    {
        $db = \Config\Database::connect();
        $db->resetDataCache();

        if ($db->fieldExists('fragrance_family', 'products')) {
            $this->forge->dropColumn('products', ['fragrance_family', 'hover_image']);
        }
        if ($db->fieldExists('secondary_button_text', 'banners')) {
            $this->forge->dropColumn('banners', ['secondary_button_text', 'secondary_button_url']);
        }
        if ($db->fieldExists('shipping_service', 'orders')) {
            $this->forge->dropColumn('orders', 'shipping_service');
        }
    }
}
