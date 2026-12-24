<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPayrollContributionSelection extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('selected_contributions', 'payroll')) {
            $this->forge->addColumn('payroll', [
                'selected_contributions' => [
                    'type' => 'TEXT',
                    'null' => true,
                    'after' => 'include_contributions',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('selected_contributions', 'payroll')) {
            $this->forge->dropColumn('payroll', 'selected_contributions');
        }
    }
}
