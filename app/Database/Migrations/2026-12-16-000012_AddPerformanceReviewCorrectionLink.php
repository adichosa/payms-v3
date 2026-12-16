<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPerformanceReviewCorrectionLink extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('corrects_review_id', 'performance_reviews')) {
            $this->forge->addColumn('performance_reviews', [
                'corrects_review_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'reviewer_user_id',
                ],
            ]);
            $this->forge->addKey('corrects_review_id', false, false, 'performance_reviews_corrects_review_id');
            $this->forge->processIndexes('performance_reviews');
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('corrects_review_id', 'performance_reviews')) {
            $this->forge->dropColumn('performance_reviews', 'corrects_review_id');
        }
    }
}
