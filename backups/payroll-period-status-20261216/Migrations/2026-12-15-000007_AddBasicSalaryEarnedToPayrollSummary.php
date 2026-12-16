<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBasicSalaryEarnedToPayrollSummary extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('payroll_summary') && ! $this->db->fieldExists('basic_salary_earned', 'payroll_summary')) {
            $this->forge->addColumn('payroll_summary', [
                'basic_salary_earned' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '12,2',
                    'null'       => true,
                    'after'      => 'withholding_tax',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('payroll_summary') && $this->db->fieldExists('basic_salary_earned', 'payroll_summary')) {
            $this->forge->dropColumn('payroll_summary', 'basic_salary_earned');
        }
    }
}
