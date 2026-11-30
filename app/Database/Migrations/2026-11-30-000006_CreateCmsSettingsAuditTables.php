<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCmsSettingsAuditTables extends Migration
{
    public function up()
    {
        // 26. banners
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'title'       => ['type' => 'VARCHAR', 'constraint' => 180],
            'subtitle'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'badge_text'  => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'description' => ['type' => 'TEXT', 'null' => true],
            'image_path'  => ['type' => 'VARCHAR', 'constraint' => 255],
            'button_text' => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'button_url'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'position'    => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'hero'], // hero | promo
            'sort_order'  => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'start_date'  => ['type' => 'DATETIME', 'null' => true],
            'end_date'    => ['type' => 'DATETIME', 'null' => true],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['position', 'is_active']);
        $this->forge->createTable('banners', true);

        // 27. website_settings
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'setting_group' => ['type' => 'VARCHAR', 'constraint' => 50],
            'setting_key'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'setting_value' => ['type' => 'LONGTEXT', 'null' => true],
            'setting_type'  => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'text'],
            'is_public'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'updated_by'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('setting_key');
        $this->forge->addKey('setting_group');
        $this->forge->createTable('website_settings', true);

        // 28. navigation_menus
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'parent_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'location'   => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'header'], // header | footer_shop | footer_info
            'title'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'url'        => ['type' => 'VARCHAR', 'constraint' => 255],
            'target'     => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => '_self'],
            'icon'       => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'sort_order' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'is_active'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['location', 'is_active']);
        $this->forge->createTable('navigation_menus', true);

        // 29. pages
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'page_type'        => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'page'], // page | article | promo
            'title'            => ['type' => 'VARCHAR', 'constraint' => 200],
            'slug'             => ['type' => 'VARCHAR', 'constraint' => 220],
            'excerpt'          => ['type' => 'TEXT', 'null' => true],
            'content'          => ['type' => 'LONGTEXT'],
            'featured_image'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'author_name'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'meta_title'       => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'meta_description' => ['type' => 'VARCHAR', 'constraint' => 300, 'null' => true],
            'is_published'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'published_at'     => ['type' => 'DATETIME', 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey(['page_type', 'is_published']);
        $this->forge->createTable('pages', true);

        // 30. notifications
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'target_role' => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'type'        => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'system'],
            'title'       => ['type' => 'VARCHAR', 'constraint' => 180],
            'message'     => ['type' => 'TEXT'],
            'action_url'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_read'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'read_at'     => ['type' => 'DATETIME', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['user_id', 'is_read']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('notifications', true);

        // 31. audit_logs
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'user_name'   => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'user_role'   => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'action'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'module'      => ['type' => 'VARCHAR', 'constraint' => 60],
            'target_type' => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'target_id'   => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'description' => ['type' => 'TEXT', 'null' => true],
            'old_values'  => ['type' => 'LONGTEXT', 'null' => true],
            'new_values'  => ['type' => 'LONGTEXT', 'null' => true],
            'ip_address'  => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'user_agent'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->addKey('module');
        $this->forge->createTable('audit_logs', true);

        // 32. testimonials (Homepage dynamic testimonials)
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'customer_name'  => ['type' => 'VARCHAR', 'constraint' => 120],
            'customer_title' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'avatar'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'product_name'   => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'rating'         => ['type' => 'TINYINT', 'constraint' => 1, 'unsigned' => true, 'default' => 5],
            'quote'          => ['type' => 'TEXT'],
            'sort_order'     => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'is_active'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('testimonials', true);

        // 33. newsletter_subscribers
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'is_active'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'subscribed_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('newsletter_subscribers', true);
    }

    public function down()
    {
        $this->forge->dropTable('newsletter_subscribers', true);
        $this->forge->dropTable('testimonials', true);
        $this->forge->dropTable('audit_logs', true);
        $this->forge->dropTable('notifications', true);
        $this->forge->dropTable('pages', true);
        $this->forge->dropTable('navigation_menus', true);
        $this->forge->dropTable('website_settings', true);
        $this->forge->dropTable('banners', true);
    }
}
