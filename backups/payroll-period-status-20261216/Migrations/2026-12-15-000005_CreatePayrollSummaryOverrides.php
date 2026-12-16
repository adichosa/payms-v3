<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePayrollSummaryOverrides extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('payroll_summary')) {
            return;
        }

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'payroll_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'employee_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'pagibig_employer' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'pagibig_employee' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'sss_employer' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'sss_employee' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'philhealth_employer' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'philhealth_employee' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'hdmf_loan' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'sss_loan' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'withholding_tax' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['payroll_id', 'employee_id'], false, true, 'uq_payroll_summary_payroll_employee');
        $this->forge->createTable('payroll_summary');
    }

    public function down()
    {
        if ($this->db->tableExists('payroll_summary')) {
            $this->forge->dropTable('payroll_summary');
        }
    }
}
