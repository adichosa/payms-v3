<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPayrollCreationOptions extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('include_contributions', 'payroll')) {
            $this->forge->addColumn('payroll', [
                'include_contributions' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                    'null'       => false,
                    'after'      => 'payroll_type',
                ],
            ]);
        }

        if (! $this->db->fieldExists('selected_employee_ids', 'payroll')) {
            $this->forge->addColumn('payroll', [
                'selected_employee_ids' => [
                    'type'  => 'TEXT',
                    'null'  => true,
                    'after' => 'include_contributions',
                ],
            ]);
        }

        if (! $this->db->fieldExists('dtr_generated', 'payroll')) {
            $this->forge->addColumn('payroll', [
                'dtr_generated' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                    'null'       => false,
                    'after'      => 'selected_employee_ids',
                ],
            ]);
        }
    }

    public function down()
    {
        foreach (['dtr_generated', 'selected_employee_ids', 'include_contributions'] as $field) {
            if ($this->db->fieldExists($field, 'payroll')) {
                $this->forge->dropColumn('payroll', $field);
            }
        }
    }
}
