<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrderPaymentShipmentTables extends Migration
{
    public function up()
    {
        // 15. orders
        $this->forge->addField([
            'id'                     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_number'           => ['type' => 'VARCHAR', 'constraint' => 40],
            'user_id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'coupon_id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'coupon_code'            => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'recipient_name'         => ['type' => 'VARCHAR', 'constraint' => 120],
            'recipient_phone'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'recipient_email'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'province'               => ['type' => 'VARCHAR', 'constraint' => 100],
            'city'                   => ['type' => 'VARCHAR', 'constraint' => 100],
            'district'               => ['type' => 'VARCHAR', 'constraint' => 100],
            'subdistrict'            => ['type' => 'VARCHAR', 'constraint' => 100],
            'postal_code'            => ['type' => 'VARCHAR', 'constraint' => 15],
            'full_address'           => ['type' => 'TEXT'],
            'order_notes'            => ['type' => 'TEXT', 'null' => true],
            'subtotal'               => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'product_discount_total' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'coupon_discount'        => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'shipping_cost'          => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'cod_fee'                => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'grand_total'            => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'payment_method'         => ['type' => 'VARCHAR', 'constraint' => 30], // midtrans | cod
            'payment_status'         => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'unpaid'],
            'order_status'           => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'awaiting_payment'],
            'payment_deadline'       => ['type' => 'DATETIME', 'null' => true],
            'cancel_reason'          => ['type' => 'TEXT', 'null' => true],
            'cancelled_by'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'cancelled_at'           => ['type' => 'DATETIME', 'null' => true],
            'completed_at'           => ['type' => 'DATETIME', 'null' => true],
            'created_at'             => ['type' => 'DATETIME', 'null' => true],
            'updated_at'             => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('order_number');
        $this->forge->addKey('user_id');
        $this->forge->addKey('order_status');
        $this->forge->addKey('payment_status');
        $this->forge->addKey('payment_method');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('coupon_id', 'coupons', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('orders', true);

        // 16. order_items
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'product_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'product_variant_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'product_name'       => ['type' => 'VARCHAR', 'constraint' => 180],
            'brand_name'         => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'variant_name'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'sku'                => ['type' => 'VARCHAR', 'constraint' => 80],
            'volume_ml'          => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'weight_grams'       => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'original_price'     => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'unit_price'         => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'quantity'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 1],
            'subtotal'           => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'product_image'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_reviewed'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('order_id');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('product_variant_id', 'product_variants', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('order_items', true);

        // 17. order_status_histories
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'status'         => ['type' => 'VARCHAR', 'constraint' => 40],
            'payment_status' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'title'          => ['type' => 'VARCHAR', 'constraint' => 120],
            'notes'          => ['type' => 'TEXT', 'null' => true],
            'changed_by'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'actor_role'     => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('order_id');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('order_status_histories', true);

        // 18. payments
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'payment_method'    => ['type' => 'VARCHAR', 'constraint' => 30], // midtrans | cod
            'gateway'           => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'snap_token'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'snap_redirect_url' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'midtrans_order_id' => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'transaction_id'    => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'payment_type'      => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'va_number'         => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'bank'              => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'gross_amount'      => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'status'            => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'unpaid'],
            'fraud_status'      => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'paid_at'           => ['type' => 'DATETIME', 'null' => true],
            'expired_at'        => ['type' => 'DATETIME', 'null' => true],
            'cod_collected_by'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'cod_collected_at'  => ['type' => 'DATETIME', 'null' => true],
            'cod_notes'         => ['type' => 'TEXT', 'null' => true],
            'raw_response'      => ['type' => 'LONGTEXT', 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('order_id');
        $this->forge->addKey('midtrans_order_id');
        $this->forge->addKey('transaction_id');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('payments', true);

        // 19. payment_notifications
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'payment_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'idempotency_key'    => ['type' => 'VARCHAR', 'constraint' => 160],
            'midtrans_order_id'  => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'transaction_id'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'transaction_status' => ['type' => 'VARCHAR', 'constraint' => 40],
            'payment_type'       => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'status_code'        => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'gross_amount'       => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'signature_key'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_signature_valid' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_processed'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'payload'            => ['type' => 'LONGTEXT'],
            'ip_address'         => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'processed_at'       => ['type' => 'DATETIME', 'null' => true],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('idempotency_key');
        $this->forge->addKey('order_id');
        $this->forge->createTable('payment_notifications', true);

        // 20. shipments
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'courier_name'       => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'Luxury Express'],
            'service_name'       => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'Reguler Asuransi'],
            'tracking_number'    => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'shipping_cost'      => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'weight_total_grams' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'status'             => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'pending'],
            'shipped_at'         => ['type' => 'DATETIME', 'null' => true],
            'delivered_at'       => ['type' => 'DATETIME', 'null' => true],
            'received_by'        => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'shipping_notes'     => ['type' => 'TEXT', 'null' => true],
            'updated_by'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('order_id');
        $this->forge->addKey('tracking_number');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('shipments', true);

        // 24. coupon_usages
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'coupon_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'user_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'order_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'discount_amount' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'used_at'         => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['coupon_id', 'user_id']);
        $this->forge->addForeignKey('coupon_id', 'coupons', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('coupon_usages', true);
    }

    public function down()
    {
        $this->forge->dropTable('coupon_usages', true);
        $this->forge->dropTable('shipments', true);
        $this->forge->dropTable('payment_notifications', true);
        $this->forge->dropTable('payments', true);
        $this->forge->dropTable('order_status_histories', true);
        $this->forge->dropTable('order_items', true);
        $this->forge->dropTable('orders', true);
    }
}
