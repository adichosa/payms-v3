<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAbsentMarkerToPayrollDtr extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('payroll_dtr') || $this->db->fieldExists('is_absent', 'payroll_dtr')) {
            return;
        }

        $this->forge->addColumn('payroll_dtr', [
            'is_absent' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'unsigned' => true,
                'default' => 0,
                'null' => false,
                'after' => 'undertime',
            ],
        ]);
    }

    public function down()
    {
        if ($this->db->tableExists('payroll_dtr') && $this->db->fieldExists('is_absent', 'payroll_dtr')) {
            $this->forge->dropColumn('payroll_dtr', 'is_absent');
        }
    }
}
