<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEmployeeGovernmentLoans extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('employee_government_loans')) {
            return;
        }

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'employee_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'loan_type' => ['type' => 'VARCHAR', 'constraint' => 20],
            'opening_balance' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'effective_date' => ['type' => 'DATE'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['employee_id', 'loan_type'], false, true, 'uq_employee_government_loan');
        $this->forge->createTable('employee_government_loans');
    }

    public function down()
    {
        if ($this->db->tableExists('employee_government_loans')) {
            $this->forge->dropTable('employee_government_loans');
        }
    }
}
