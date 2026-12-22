<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEmployeeRankings extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('employee_ranking_periods')) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'company_id' => ['type' => 'INT', 'constraint' => 11],
                'title' => ['type' => 'VARCHAR', 'constraint' => 120],
                'period_start' => ['type' => 'DATE'],
                'period_end' => ['type' => 'DATE'],
                'created_by' => ['type' => 'INT', 'constraint' => 11],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['company_id', 'period_start', 'period_end']);
            $this->forge->createTable('employee_ranking_periods');
        }

        if (! $this->db->tableExists('employee_ranking_items')) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'ranking_period_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                'employee_id' => ['type' => 'INT', 'constraint' => 11],
                'score' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
                'rank_position' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
                'review_count' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('ranking_period_id');
            $this->forge->addKey(['ranking_period_id', 'employee_id'], false, true);
            $this->forge->createTable('employee_ranking_items');
        }
    }

    public function down()
    {
        if ($this->db->tableExists('employee_ranking_items')) {
            $this->forge->dropTable('employee_ranking_items');
        }
        if ($this->db->tableExists('employee_ranking_periods')) {
            $this->forge->dropTable('employee_ranking_periods');
        }
    }
}
