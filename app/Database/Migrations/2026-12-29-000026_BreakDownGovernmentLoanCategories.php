<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class BreakDownGovernmentLoanCategories extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('employee_government_loans')) {
            $this->db->table('employee_government_loans')
                ->where('loan_type', 'hdmf')->update(['loan_type' => 'hdmf_multi_purpose']);
            $this->db->table('employee_government_loans')
                ->where('loan_type', 'sss')->update(['loan_type' => 'sss_salary']);
        }

        if ($this->db->tableExists('employee_government_loan_allocations')) {
            return;
        }

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'payroll_summary_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'employee_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'loan_type' => ['type' => 'VARCHAR', 'constraint' => 30],
            'amount' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['payroll_summary_id', 'loan_type'], false, true, 'uq_payroll_loan_category');
        $this->forge->addKey(['employee_id', 'loan_type'], false, false, 'idx_employee_loan_category');
        $this->forge->createTable('employee_government_loan_allocations');
    }

    public function down()
    {
        if ($this->db->tableExists('employee_government_loan_allocations')) {
            $this->forge->dropTable('employee_government_loan_allocations');
        }

        if (! $this->db->tableExists('employee_government_loans')) {
            return;
        }

        $accounts = $this->db->table('employee_government_loans')->get()->getResultArray();
        $grouped = [];
        foreach ($accounts as $account) {
            $type = (string) $account['loan_type'];
            if (! str_starts_with($type, 'hdmf') && ! str_starts_with($type, 'sss')) continue;
            $agency = str_starts_with($type, 'hdmf') ? 'hdmf' : 'sss';
            $key = (int) $account['employee_id'] . '|' . $agency;
            $grouped[$key] ??= [
                'employee_id' => (int) $account['employee_id'],
                'loan_type' => $agency,
                'opening_balance' => 0.0,
                'effective_date' => $account['effective_date'],
            ];
            $grouped[$key]['opening_balance'] += (float) $account['opening_balance'];
            if ($account['effective_date'] < $grouped[$key]['effective_date']) {
                $grouped[$key]['effective_date'] = $account['effective_date'];
            }
        }
        $this->db->table('employee_government_loans')->emptyTable();
        foreach ($grouped as $row) {
            $this->db->table('employee_government_loans')->insert([
                'employee_id' => (int) $row['employee_id'],
                'loan_type' => $row['loan_type'],
                'opening_balance' => (float) $row['opening_balance'],
                'effective_date' => $row['effective_date'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
