<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePayrollRetroAdjustments extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('payroll_retro_adjustments')) {
            return;
        }

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'company_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'employee_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'payroll_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'affected_from' => ['type' => 'DATE'],
            'affected_to' => ['type' => 'DATE'],
            'reason' => ['type' => 'VARCHAR', 'constraint' => 255],
            'amount' => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'status' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Draft'],
            'created_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'approved_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'approved_at' => ['type' => 'DATETIME', 'null' => true],
            'paid_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['company_id', 'payroll_id', 'employee_id'], false, false, 'idx_payroll_retro_period_employee');
        $this->forge->addKey(['status', 'payroll_id'], false, false, 'idx_payroll_retro_status_period');
        $this->forge->createTable('payroll_retro_adjustments');
    }

    public function down()
    {
        if ($this->db->tableExists('payroll_retro_adjustments')) {
            $this->forge->dropTable('payroll_retro_adjustments');
        }
    }
}
