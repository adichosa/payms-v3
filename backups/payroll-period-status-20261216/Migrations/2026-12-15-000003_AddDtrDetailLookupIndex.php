<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDtrDetailLookupIndex extends Migration
{
    private string $indexName = 'idx_dtr_detail_upload_employee_time';

    public function up()
    {
        $indexes = $this->db->getIndexData('dtr_detail');
        if (! array_key_exists($this->indexName, $indexes)) {
            $this->forge->addKey(['dtr_id', 'bio_emp_no', 'timestamp'], false, false, $this->indexName);
            $this->forge->processIndexes('dtr_detail');
        }
    }

    public function down()
    {
        $indexes = $this->db->getIndexData('dtr_detail');
        if (array_key_exists($this->indexName, $indexes)) {
            $this->forge->dropKey('dtr_detail', $this->indexName);
        }
    }
}
