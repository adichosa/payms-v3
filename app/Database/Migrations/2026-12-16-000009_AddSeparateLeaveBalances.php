<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSeparateLeaveBalances extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('total_leaves_sl', 'leave_balances')) {
            $this->forge->addColumn('leave_balances', [
                'total_leaves_sl' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '7,2',
                    'default'    => 5.00,
                    'null'       => false,
                    'after'      => 'total_leaves',
                ],
            ]);
        }

        if (! $this->db->fieldExists('total_leaves_vl', 'leave_balances')) {
            $this->forge->addColumn('leave_balances', [
                'total_leaves_vl' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '7,2',
                    'default'    => 5.00,
                    'null'       => false,
                    'after'      => 'total_leaves_sl',
                ],
            ]);
        }

        $this->db->query("\n            UPDATE leave_balances AS lb\n            LEFT JOIN (\n                SELECT\n                    employee_id,\n                    YEAR(start_date) AS leave_year,\n                    SUM(CASE WHEN leave_type = 'sl' THEN COALESCE(ndays, 0) ELSE 0 END) AS used_sl,\n                    SUM(CASE WHEN leave_type = 'vl' THEN COALESCE(ndays, 0) ELSE 0 END) AS used_vl\n                FROM leaves\n                WHERE leave_status = 'approved'\n                GROUP BY employee_id, YEAR(start_date)\n            ) AS used ON used.employee_id = lb.employee_id AND used.leave_year = lb.year\n            SET\n                lb.total_leaves_sl = GREATEST(0, 5 - COALESCE(used.used_sl, 0)),\n                lb.total_leaves_vl = GREATEST(0, 5 - COALESCE(used.used_vl, 0))\n        ");
    }

    public function down()
    {
        foreach (['total_leaves_vl', 'total_leaves_sl'] as $field) {
            if ($this->db->fieldExists($field, 'leave_balances')) {
                $this->forge->dropColumn('leave_balances', $field);
            }
        }
    }
}
