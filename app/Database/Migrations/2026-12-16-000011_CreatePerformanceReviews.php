<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePerformanceReviews extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('performance_reviews')) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'company_id' => ['type' => 'INT', 'constraint' => 11],
                'employee_id' => ['type' => 'INT', 'constraint' => 11],
                'reviewer_user_id' => ['type' => 'INT', 'constraint' => 11],
                'period_start' => ['type' => 'DATE'],
                'period_end' => ['type' => 'DATE'],
                'review_date' => ['type' => 'DATE', 'null' => true],
                'next_review_date' => ['type' => 'DATE', 'null' => true],
                'status' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Draft'],
                'overall_score' => ['type' => 'DECIMAL', 'constraint' => '4,2', 'null' => true],
                'overall_rating' => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
                'reviewer_summary' => ['type' => 'TEXT', 'null' => true],
                'employee_comments' => ['type' => 'TEXT', 'null' => true],
                'submitted_at' => ['type' => 'DATETIME', 'null' => true],
                'acknowledged_at' => ['type' => 'DATETIME', 'null' => true],
                'acknowledged_by' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
                'closed_at' => ['type' => 'DATETIME', 'null' => true],
                'created_by' => ['type' => 'INT', 'constraint' => 11],
                'updated_by' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['company_id', 'employee_id']);
            $this->forge->addKey('reviewer_user_id');
            $this->forge->addKey('status');
            $this->forge->createTable('performance_reviews');
        }

        if (! $this->db->tableExists('performance_review_items')) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'review_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                'criterion_code' => ['type' => 'VARCHAR', 'constraint' => 60],
                'criterion_label' => ['type' => 'VARCHAR', 'constraint' => 120],
                'rating' => ['type' => 'TINYINT', 'constraint' => 1],
                'evidence' => ['type' => 'TEXT', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('review_id');
            $this->forge->addKey(['review_id', 'criterion_code'], false, true);
            $this->forge->createTable('performance_review_items');
        }

        if ($this->db->tableExists('forms') && $this->db->table('forms')->where('name', 'Performance Eval')->countAllResults() === 0) {
            $this->db->table('forms')->insert(['name' => 'Performance Eval']);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('performance_review_items')) {
            $this->forge->dropTable('performance_review_items');
        }
        if ($this->db->tableExists('performance_reviews')) {
            $this->forge->dropTable('performance_reviews');
        }
        if ($this->db->tableExists('forms')) {
            $this->db->table('forms')->where('name', 'Performance Eval')->delete();
        }
    }
}
