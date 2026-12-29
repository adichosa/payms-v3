<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPayRateToEmployeeCompensation extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('pay_rate', 'employee_compensation')) {
            $this->forge->addColumn('employee_compensation', [
                'pay_rate' => [
                    'type' => 'VARCHAR',
                    'constraint' => 20,
                    'default' => 'Monthly',
                    'null' => false,
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('pay_rate', 'employee_compensation')) {
            $this->forge->dropColumn('employee_compensation', 'pay_rate');
        }
    }
}
