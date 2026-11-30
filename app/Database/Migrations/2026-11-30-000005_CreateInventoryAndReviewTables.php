<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInventoryAndReviewTables extends Migration
{
    public function up()
    {
        // 21. inventory_movements
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'product_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'product_variant_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'order_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'movement_type'      => ['type' => 'VARCHAR', 'constraint' => 30], // in | out | adjustment | reserve | release | return
            'quantity'           => ['type' => 'INT', 'constraint' => 11],
            'stock_before'       => ['type' => 'INT', 'constraint' => 11],
            'stock_after'        => ['type' => 'INT', 'constraint' => 11],
            'reference_code'     => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'notes'              => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_by'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('product_id');
        $this->forge->addKey('product_variant_id');
        $this->forge->addKey('order_id');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('product_variant_id', 'product_variants', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('inventory_movements', true);

        // 22. inventory_reservations
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'product_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'product_variant_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'quantity'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'status'             => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'active'], // active | committed | released | expired
            'expires_at'         => ['type' => 'DATETIME'],
            'released_at'        => ['type' => 'DATETIME', 'null' => true],
            'committed_at'       => ['type' => 'DATETIME', 'null' => true],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('order_id');
        $this->forge->addKey(['status', 'expires_at']);
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('product_variant_id', 'product_variants', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('inventory_reservations', true);

        // 25. reviews
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'product_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'order_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'order_item_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'rating'        => ['type' => 'TINYINT', 'constraint' => 1, 'unsigned' => true],
            'title'         => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'review_text'   => ['type' => 'TEXT'],
            'photo_path'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'        => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'approved'], // pending | approved | rejected | reported
            'is_reported'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'report_reason' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'admin_reply'   => ['type' => 'TEXT', 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('product_id');
        $this->forge->addKey('user_id');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('reviews', true);
    }

    public function down()
    {
        $this->forge->dropTable('reviews', true);
        $this->forge->dropTable('inventory_reservations', true);
        $this->forge->dropTable('inventory_movements', true);
    }
}
