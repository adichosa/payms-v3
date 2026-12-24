<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRankingReviewLinks extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('employee_ranking_review_links')) {
            return;
        }

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'ranking_period_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'review_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['ranking_period_id', 'review_id'], false, true);
        $this->forge->addKey('review_id');
        $this->forge->createTable('employee_ranking_review_links');
    }

    public function down()
    {
        if ($this->db->tableExists('employee_ranking_review_links')) {
            $this->forge->dropTable('employee_ranking_review_links');
        }
    }
}
