<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCatalogTables extends Migration
{
    public function up()
    {
        // 9. categories
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'parent_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'name'             => ['type' => 'VARCHAR', 'constraint' => 120],
            'slug'             => ['type' => 'VARCHAR', 'constraint' => 140],
            'description'      => ['type' => 'TEXT', 'null' => true],
            'image'            => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'discount_percent' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0.00],
            'sort_order'       => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'is_active'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('categories', true);

        // 10. brands
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'           => ['type' => 'VARCHAR', 'constraint' => 120],
            'slug'           => ['type' => 'VARCHAR', 'constraint' => 140],
            'logo'           => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'country_origin' => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'description'    => ['type' => 'TEXT', 'null' => true],
            'is_featured'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_active'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'sort_order'     => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('brands', true);

        // 6. products
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'brand_id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'category_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'sku'                 => ['type' => 'VARCHAR', 'constraint' => 60],
            'name'                => ['type' => 'VARCHAR', 'constraint' => 180],
            'slug'                => ['type' => 'VARCHAR', 'constraint' => 200],
            'short_description'   => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'description'         => ['type' => 'LONGTEXT', 'null' => true],
            'base_price'          => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'discount_price'      => ['type' => 'DECIMAL', 'constraint' => '15,2', 'null' => true],
            'stock'               => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'low_stock_threshold' => ['type' => 'INT', 'constraint' => 11, 'default' => 5],
            'weight_grams'        => ['type' => 'INT', 'constraint' => 11, 'default' => 350],
            'volume_ml'           => ['type' => 'INT', 'constraint' => 11, 'default' => 100],
            'concentration'       => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'Eau de Parfum'],
            'gender'              => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'Unisex'],
            'scent_character'     => ['type' => 'VARCHAR', 'constraint' => 180, 'null' => true],
            'longevity_info'      => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'sillage_info'        => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'top_notes'           => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'middle_notes'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'base_notes'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'main_image'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_featured'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_recommended'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_flash_sale'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'flash_sale_end'      => ['type' => 'DATETIME', 'null' => true],
            'is_active'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'sold_count'          => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'rating_avg'          => ['type' => 'DECIMAL', 'constraint' => '3,2', 'default' => 0.00],
            'rating_count'        => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'meta_title'          => ['type' => 'VARCHAR', 'constraint' => 180, 'null' => true],
            'meta_description'    => ['type' => 'VARCHAR', 'constraint' => 300, 'null' => true],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('sku');
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey('brand_id');
        $this->forge->addKey('category_id');
        $this->forge->addKey('is_active');
        $this->forge->addForeignKey('brand_id', 'brands', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('products', true);

        // 11. product_category
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'product_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'category_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['product_id', 'category_id']);
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('product_category', true);

        // 7. product_variants
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'product_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'sku'                 => ['type' => 'VARCHAR', 'constraint' => 80],
            'variant_name'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'volume_ml'           => ['type' => 'INT', 'constraint' => 11, 'default' => 50],
            'price'               => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'discount_price'      => ['type' => 'DECIMAL', 'constraint' => '15,2', 'null' => true],
            'stock'               => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'reserved_stock'      => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'low_stock_threshold' => ['type' => 'INT', 'constraint' => 11, 'default' => 5],
            'weight_grams'        => ['type' => 'INT', 'constraint' => 11, 'default' => 250],
            'is_default'          => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_active'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('sku');
        $this->forge->addKey('product_id');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('product_variants', true);

        // 8. product_images
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'product_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'image_path' => ['type' => 'VARCHAR', 'constraint' => 255],
            'alt_text'   => ['type' => 'VARCHAR', 'constraint' => 180, 'null' => true],
            'is_primary' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'sort_order' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('product_id');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('product_images', true);
    }

    public function down()
    {
        $this->forge->dropTable('product_images', true);
        $this->forge->dropTable('product_variants', true);
        $this->forge->dropTable('product_category', true);
        $this->forge->dropTable('products', true);
        $this->forge->dropTable('brands', true);
        $this->forge->dropTable('categories', true);
    }
}
