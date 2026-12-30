<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDanaTalangSimulationsTable extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('dana_talang_simulations')) {
            return;
        }

        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'              => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'lpk_name'             => ['type' => 'VARCHAR', 'constraint' => 160, 'default' => 'Simulasi LPK'],
            'total_loan_idr'       => ['type' => 'BIGINT', 'unsigned' => true, 'default' => 35000000],
            'monthly_interest_pct' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => '0.00'],
            'sim_mode'             => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'installment'],
            'installment_currency' => ['type' => 'VARCHAR', 'constraint' => 5, 'default' => 'IDR'],
            'target_installment'   => ['type' => 'BIGINT', 'unsigned' => true, 'default' => 3000000],
            'target_tenor'         => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 12],
            'living_cost_jpy'      => ['type' => 'INT', 'unsigned' => true, 'default' => 40000],
            'net_salary_jpy'       => ['type' => 'INT', 'unsigned' => true, 'default' => 140000],
            'exchange_rate'        => ['type' => 'DECIMAL', 'constraint' => '8,2', 'default' => '106.00'],
            'start_month'          => ['type' => 'VARCHAR', 'constraint' => 7, 'null' => true],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
            'updated_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id', false, false, 'idx_talang_user_id');
        $this->forge->createTable('dana_talang_simulations', true, [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ]);
    }

    public function down(): void
    {
        $this->forge->dropTable('dana_talang_simulations', true);
    }
}
