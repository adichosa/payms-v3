<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCaPaymentToPayrollSummary extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('ca_payment', 'payroll_summary')) {
            $this->forge->addColumn('payroll_summary', [
                'ca_payment' => [
                    'type' => 'DECIMAL',
                    'constraint' => '12,2',
                    'default' => 0,
                    'null' => false,
                    'after' => 'sss_loan',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('ca_payment', 'payroll_summary')) {
            $this->forge->dropColumn('payroll_summary', 'ca_payment');
        }
    }
}
