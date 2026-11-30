<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDynamicLandingPageCms extends Migration
{
    public function up()
    {
        $this->db->resetDataCache();

        // 1. landing_pages
        if (! $this->db->tableExists('landing_pages')) {
            $this->forge->addField([
                'id'                      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'name'                    => ['type' => 'VARCHAR', 'constraint' => 150],
                'slug'                    => ['type' => 'VARCHAR', 'constraint' => 100],
                'status'                  => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'published'],
                'published_version'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 1],
                'has_unpublished_changes' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'draft_sections_json'     => ['type' => 'LONGTEXT', 'null' => true],
                'published_by'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'published_at'            => ['type' => 'DATETIME', 'null' => true],
                'created_at'              => ['type' => 'DATETIME', 'null' => true],
                'updated_at'              => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('slug');
            $this->forge->addKey('status');
            $this->forge->createTable('landing_pages', true);
        }

        // 2. landing_page_sections
        if (! $this->db->tableExists('landing_page_sections')) {
            $this->forge->addField([
                'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'landing_page_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                'section_type'       => ['type' => 'VARCHAR', 'constraint' => 60],
                'section_name'       => ['type' => 'VARCHAR', 'constraint' => 150],
                'section_key'        => ['type' => 'VARCHAR', 'constraint' => 80],
                'configuration_json' => ['type' => 'LONGTEXT'],
                'sort_order'         => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
                'is_active'          => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'created_at'         => ['type' => 'DATETIME', 'null' => true],
                'updated_at'         => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['landing_page_id', 'is_active', 'sort_order'], false, false, 'idx_lps_page_active_sort');
            $this->forge->addKey('section_type');
            $this->forge->addKey('section_key');
            $this->forge->addForeignKey('landing_page_id', 'landing_pages', 'id', 'CASCADE', 'CASCADE');
            $this->forge->createTable('landing_page_sections', true);
        }

        // 3. website_themes
        if (! $this->db->tableExists('website_themes')) {
            $this->forge->addField([
                'id'                       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'theme_name'               => ['type' => 'VARCHAR', 'constraint' => 120],
                'theme_slug'               => ['type' => 'VARCHAR', 'constraint' => 80],
                'configuration_json'       => ['type' => 'LONGTEXT'],
                'draft_configuration_json' => ['type' => 'LONGTEXT', 'null' => true],
                'is_active'                => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'updated_by'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'created_at'               => ['type' => 'DATETIME', 'null' => true],
                'updated_at'               => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('theme_slug');
            $this->forge->addKey('is_active');
            $this->forge->createTable('website_themes', true);
        }

        // 4. landing_page_revisions
        if (! $this->db->tableExists('landing_page_revisions')) {
            $this->forge->addField([
                'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'landing_page_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                'version_number'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                'action_type'     => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'publish'],
                'summary'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'revision_data'   => ['type' => 'LONGTEXT'],
                'created_by'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'created_at'      => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['landing_page_id', 'version_number'], false, false, 'idx_lpr_page_ver');
            $this->forge->addForeignKey('landing_page_id', 'landing_pages', 'id', 'CASCADE', 'CASCADE');
            $this->forge->createTable('landing_page_revisions', true);
        }

        // 5. media_library
        if (! $this->db->tableExists('media_library')) {
            $this->forge->addField([
                'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'file_name'     => ['type' => 'VARCHAR', 'constraint' => 190],
                'original_name' => ['type' => 'VARCHAR', 'constraint' => 190, 'null' => true],
                'file_path'     => ['type' => 'VARCHAR', 'constraint' => 255],
                'webp_path'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'file_type'     => ['type' => 'VARCHAR', 'constraint' => 80],
                'file_ext'      => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => ''],
                'file_size'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
                'width'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'height'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'alt_text'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'folder'        => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'media'],
                'uploaded_by'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'created_at'    => ['type' => 'DATETIME', 'null' => true],
                'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('file_path');
            $this->forge->addKey('file_type');
            $this->forge->addKey('folder');
            $this->forge->createTable('media_library', true);
        }

        // 6. announcements (Multi-Announcement Rotation & Schedule — Section 6.1)
        if (! $this->db->tableExists('announcements')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'message'    => ['type' => 'VARCHAR', 'constraint' => 255],
                'link_url'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'bg_color'   => ['type' => 'VARCHAR', 'constraint' => 25, 'default' => '#151515'],
                'text_color' => ['type' => 'VARCHAR', 'constraint' => 25, 'default' => '#F8F6F2'],
                'start_date' => ['type' => 'DATETIME', 'null' => true],
                'end_date'   => ['type' => 'DATETIME', 'null' => true],
                'sort_order' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
                'is_active'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['is_active', 'sort_order']);
            $this->forge->createTable('announcements', true);
        }

        // 7. promotional_popups (Scheduled Campaign & Welcome Popups — Section 8)
        if (! $this->db->tableExists('promotional_popups')) {
            $this->forge->addField([
                'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'title'           => ['type' => 'VARCHAR', 'constraint' => 180],
                'subtitle'        => ['type' => 'VARCHAR', 'constraint' => 140, 'null' => true],
                'description'     => ['type' => 'TEXT', 'null' => true],
                'popup_type'      => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'campaign'],
                'image_path'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'cta_text'        => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
                'cta_url'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'coupon_code'     => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
                'bg_color'        => ['type' => 'VARCHAR', 'constraint' => 25, 'default' => '#F8F6F2'],
                'text_color'      => ['type' => 'VARCHAR', 'constraint' => 25, 'default' => '#151515'],
                'delay_seconds'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 4],
                'frequency'       => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'once_per_day'],
                'target_audience' => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'all'],
                'show_desktop'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'show_mobile'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'start_date'      => ['type' => 'DATETIME', 'null' => true],
                'end_date'        => ['type' => 'DATETIME', 'null' => true],
                'is_active'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'created_at'      => ['type' => 'DATETIME', 'null' => true],
                'updated_at'      => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('is_active');
            $this->forge->createTable('promotional_popups', true);
        }

        // 8. RBAC Permission for Website Management / Landing Page Builder
        if ($this->db->tableExists('permissions')) {
            $exists = $this->db->table('permissions')->where('name', 'manage_landing_page')->get()->getRowArray();
            if (! $exists) {
                $now = date('Y-m-d H:i:s');
                $this->db->table('permissions')->insert([
                    'name'        => 'manage_landing_page',
                    'group_name'  => 'Website Management',
                    'description' => 'Mengelola Landing Page Builder, Tema Global, Header, Footer, Popup, dan Media Library',
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
                $permId = (int) $this->db->insertID();
                if ($permId > 0 && $this->db->tableExists('role_permissions') && $this->db->tableExists('roles')) {
                    $adminRoles = $this->db->table('roles')->whereIn('name', ['super_admin', 'admin'])->get()->getResultArray();
                    foreach ($adminRoles as $r) {
                        $this->db->table('role_permissions')->ignore(true)->insert([
                            'role_id'       => (int) $r['id'],
                            'permission_id' => $permId,
                        ]);
                    }
                }
            }
        }
    }

    public function down()
    {
        $this->db->resetDataCache();

        if ($this->db->tableExists('permissions')) {
            $perm = $this->db->table('permissions')->where('name', 'manage_landing_page')->get()->getRowArray();
            if ($perm) {
                if ($this->db->tableExists('role_permissions')) {
                    $this->db->table('role_permissions')->where('permission_id', (int) $perm['id'])->delete();
                }
                $this->db->table('permissions')->where('id', (int) $perm['id'])->delete();
            }
        }

        $this->forge->dropTable('promotional_popups', true);
        $this->forge->dropTable('announcements', true);
        $this->forge->dropTable('media_library', true);
        $this->forge->dropTable('landing_page_revisions', true);
        $this->forge->dropTable('website_themes', true);
        $this->forge->dropTable('landing_page_sections', true);
        $this->forge->dropTable('landing_pages', true);
    }
}
