<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOtpVerificationsTable extends Migration
{
    public function up()
    {
        $this->db->resetDataCache();

        if (! $this->db->tableExists('user_otps')) {
            $this->forge->addField([
                'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'user_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                'email'       => ['type' => 'VARCHAR', 'constraint' => 150],
                'purpose'     => ['type' => 'VARCHAR', 'constraint' => 30], // register | reset_password
                'otp_hash'    => ['type' => 'VARCHAR', 'constraint' => 255],
                'attempts'    => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true, 'default' => 0],
                'expires_at'  => ['type' => 'DATETIME'],
                'verified_at' => ['type' => 'DATETIME', 'null' => true],
                'ip_address'  => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
                'created_at'  => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['email', 'purpose', 'verified_at'], false, false, 'idx_otp_email_purpose');
            $this->forge->addKey('user_id');
            $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
            $this->forge->createTable('user_otps', true);
        }
    }

    public function down()
    {
        $this->db->resetDataCache();
        $this->forge->dropTable('user_otps', true);
    }
}
