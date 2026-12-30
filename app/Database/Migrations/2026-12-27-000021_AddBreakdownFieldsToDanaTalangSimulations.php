<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBreakdownFieldsToDanaTalangSimulations extends Migration
{
    public function up(): void
    {
        $table = 'dana_talang_simulations';
        if (! $this->db->tableExists($table)) {
            return;
        }

        $fieldsToAdd = [];

        if (! $this->db->fieldExists('down_payment_idr', $table)) {
            $fieldsToAdd['down_payment_idr'] = [
                'type'       => 'BIGINT',
                'unsigned'   => true,
                'default'    => 0,
                'after'      => 'total_loan_idr',
            ];
        }

        if (! $this->db->fieldExists('interest_method', $table)) {
            $fieldsToAdd['interest_method'] = [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'none',
                'after'      => 'down_payment_idr',
            ];
        }

        if (! $this->db->fieldExists('admin_fee_type', $table)) {
            $fieldsToAdd['admin_fee_type'] = [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'none',
                'after'      => 'monthly_interest_pct',
            ];
        }

        if (! $this->db->fieldExists('admin_fee_value', $table)) {
            $fieldsToAdd['admin_fee_value'] = [
                'type'       => 'DECIMAL',
                'constraint' => '14,2',
                'default'    => '0.00',
                'after'      => 'admin_fee_type',
            ];
        }

        if (! $this->db->fieldExists('admin_monthly_basis', $table)) {
            $fieldsToAdd['admin_monthly_basis'] = [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'initial',
                'after'      => 'admin_fee_value',
            ];
        }

        if ($fieldsToAdd !== []) {
            $this->forge->addColumn($table, $fieldsToAdd);
        }
    }

    public function down(): void
    {
        // Non-destructive: keep existing user simulation data intact.
    }
}
