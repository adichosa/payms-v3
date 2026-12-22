<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCompanyScopeToSelfies extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('selfies')) {
            return;
        }

        if (! $this->db->fieldExists('company_id', 'selfies')) {
            $this->forge->addColumn('selfies', [
                'company_id' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            ]);
        }

        if ($this->db->tableExists('employees')) {
            $this->db->query("UPDATE selfies AS s
                INNER JOIN (
                    SELECT normalized_name, MIN(company_id) AS company_id
                    FROM (
                        SELECT LOWER(TRIM(CONCAT(
                            TRIM(COALESCE(last_name, '')), ', ',
                            TRIM(COALESCE(first_name, '')), ' ',
                            TRIM(COALESCE(middle_name, ''))
                        ))) AS normalized_name, company_id
                        FROM employees
                    ) AS employee_names
                    GROUP BY normalized_name
                    HAVING COUNT(DISTINCT company_id) = 1
                ) AS matched_employee ON matched_employee.normalized_name = LOWER(TRIM(s.employee_name))
                SET s.company_id = matched_employee.company_id
                WHERE s.company_id IS NULL");
        }
    }

    public function down()
    {
        if ($this->db->tableExists('selfies') && $this->db->fieldExists('company_id', 'selfies')) {
            $this->forge->dropColumn('selfies', 'company_id');
        }
    }
}
