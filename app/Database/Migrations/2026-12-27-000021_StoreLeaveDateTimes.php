<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class StoreLeaveDateTimes extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('leaves', [
            'start_date' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'end_date' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('leaves', [
            'start_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'end_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
        ]);
    }
}
