<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePerformanceEvalThresholds extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('performance_eval_thresholds')) {
            return;
        }

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'company_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'criterion_code' => ['type' => 'VARCHAR', 'constraint' => 40],
            'rating' => ['type' => 'TINYINT', 'constraint' => 1],
            'threshold_value' => ['type' => 'DECIMAL', 'constraint' => '8,2'],
            'updated_by' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['company_id', 'criterion_code', 'rating'], false, true);
        $this->forge->createTable('performance_eval_thresholds');
    }

    public function down()
    {
        if ($this->db->tableExists('performance_eval_thresholds')) {
            $this->forge->dropTable('performance_eval_thresholds');
        }
    }
}
