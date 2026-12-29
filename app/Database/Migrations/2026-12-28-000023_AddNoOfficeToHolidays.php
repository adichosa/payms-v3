<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNoOfficeToHolidays extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('holidays') || $this->db->fieldExists('no_office', 'holidays')) {
            return;
        }

        $this->forge->addColumn('holidays', [
            'no_office' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'unsigned' => true,
                'default' => 0,
                'null' => false,
                'after' => 'type',
            ],
        ]);
    }

    public function down()
    {
        if ($this->db->tableExists('holidays') && $this->db->fieldExists('no_office', 'holidays')) {
            $this->forge->dropColumn('holidays', 'no_office');
        }
    }
}
