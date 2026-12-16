<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPayrollNetTotal extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('net', 'payroll')) {
            $this->forge->addColumn('payroll', [
                'net' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '12,2',
                    'null'       => true,
                    'after'      => 'to',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('net', 'payroll')) {
            $this->forge->dropColumn('payroll', 'net');
        }
    }
}
