<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCartWishlistPromotionTables extends Migration
{
    public function up()
    {
        // 12. carts
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'session_token'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'coupon_code'       => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'shipping_province' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'shipping_city'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'shipping_cost'     => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->addKey('session_token');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('carts', true);

        // 13. cart_items
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'cart_id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'product_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'product_variant_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'quantity'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 1],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('cart_id');
        $this->forge->addForeignKey('cart_id', 'carts', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('product_variant_id', 'product_variants', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('cart_items', true);

        // 14. wishlists
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'product_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['user_id', 'product_id']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('wishlists', true);

        // 23. coupons
        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'code'                 => ['type' => 'VARCHAR', 'constraint' => 50],
            'name'                 => ['type' => 'VARCHAR', 'constraint' => 120],
            'description'          => ['type' => 'TEXT', 'null' => true],
            'discount_type'        => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'percentage'], // percentage | fixed
            'discount_value'       => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'min_purchase'         => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'max_discount'         => ['type' => 'DECIMAL', 'constraint' => '15,2', 'null' => true],
            'category_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'usage_limit'          => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'usage_limit_per_user' => ['type' => 'INT', 'constraint' => 11, 'default' => 1],
            'used_count'           => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'start_date'           => ['type' => 'DATETIME'],
            'end_date'             => ['type' => 'DATETIME'],
            'is_active'            => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
            'updated_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('coupons', true);
    }

    public function down()
    {
        $this->forge->dropTable('coupons', true);
        $this->forge->dropTable('wishlists', true);
        $this->forge->dropTable('cart_items', true);
        $this->forge->dropTable('carts', true);
    }
}
