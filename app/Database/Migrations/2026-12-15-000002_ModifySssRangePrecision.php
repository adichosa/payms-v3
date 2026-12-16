<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ModifySssRangePrecision extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('sss', [
            'salary_from' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
            ],
            'salary_to' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('sss', [
            'salary_from' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,0',
                'null'       => true,
            ],
            'salary_to' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,0',
                'null'       => true,
            ],
        ]);
    }
}
