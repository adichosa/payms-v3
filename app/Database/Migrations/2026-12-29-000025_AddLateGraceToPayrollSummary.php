<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLateGraceToPayrollSummary extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('payroll_summary')) {
            return;
        }

        $columns = [];
        if (! $this->db->fieldExists('late_grace_minutes', 'payroll_summary')) {
            $columns['late_grace_minutes'] = [
                'type' => 'INT',
                'constraint' => 10,
                'unsigned' => true,
                'default' => 0,
                'null' => false,
            ];
        }
        if (! $this->db->fieldExists('late_grace_reason', 'payroll_summary')) {
            $columns['late_grace_reason'] = [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'default' => '',
                'null' => false,
            ];
        }
        if (! $this->db->fieldExists('late_grace_updated_by', 'payroll_summary')) {
            $columns['late_grace_updated_by'] = [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ];
        }

        if ($columns !== []) {
            $this->forge->addColumn('payroll_summary', $columns);
        }
    }

    public function down()
    {
        if (! $this->db->tableExists('payroll_summary')) {
            return;
        }

        foreach (['late_grace_updated_by', 'late_grace_reason', 'late_grace_minutes'] as $field) {
            if ($this->db->fieldExists($field, 'payroll_summary')) {
                $this->forge->dropColumn('payroll_summary', $field);
            }
        }
    }
}
