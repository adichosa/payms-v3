<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPayrollStatus extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('status', 'payroll')) {
            $this->forge->addColumn('payroll', [
                'status' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'Draft',
                    'null'       => false,
                    'after'      => 'payroll_type',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('status', 'payroll')) {
            $this->forge->dropColumn('payroll', 'status');
        }
    }
}
