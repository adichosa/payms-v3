<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDocumentFieldsToCa extends Migration
{
    public function up()
    {
        $columns = [];
        if (! $this->db->fieldExists('doc_no', 'ca')) {
            $columns['doc_no'] = ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true];
        }
        if (! $this->db->fieldExists('rev_no', 'ca')) {
            $columns['rev_no'] = ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true];
        }
        if (! $this->db->fieldExists('effectivity_date', 'ca')) {
            $columns['effectivity_date'] = ['type' => 'DATE', 'null' => true];
        }
        if ($columns !== []) {
            $this->forge->addColumn('ca', $columns);
        }
    }

    public function down()
    {
        $columns = [];
        foreach (['doc_no', 'rev_no', 'effectivity_date'] as $column) {
            if ($this->db->fieldExists($column, 'ca')) {
                $columns[] = $column;
            }
        }
        if ($columns !== []) {
            $this->forge->dropColumn('ca', $columns);
        }
    }
}
