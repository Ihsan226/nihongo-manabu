<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddGoogleAuthAndResetToUsers extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('google_id', 'users')) {
            $this->forge->addColumn('users', [
                'google_id' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                    'unique'     => true,
                    'after'      => 'email',
                ],
            ]);
        }

        if (! $this->db->fieldExists('avatar', 'users')) {
            $this->forge->addColumn('users', [
                'avatar' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
            ]);
        }

        if ($this->db->fieldExists('password_hash', 'users')) {
            $this->forge->modifyColumn('users', [
                'password_hash' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
            ]);
        }

        if (! $this->db->tableExists('password_resets')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'email' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 191,
                ],
                'token' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'expires_at' => [
                    'type' => 'DATETIME',
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('email');
            $this->forge->addKey('token');
            $this->forge->createTable('password_resets', true);
        }
    }

    public function down()
    {
        // Non-destructive: do not drop user data automatically
    }
}
