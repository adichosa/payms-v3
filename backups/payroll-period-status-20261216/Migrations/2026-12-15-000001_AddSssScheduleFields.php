<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSssScheduleFields extends Migration
{
    public function up()
    {
        $fields = [
            'regular_ss_msc' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
                'after'      => 'salary_to',
            ],
            'mpf_msc' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
                'after'      => 'regular_ss_msc',
            ],
            'employee_regular_ss' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
                'after'      => 'mpf_msc',
            ],
            'employer_regular_ss' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
                'after'      => 'employee_regular_ss',
            ],
            'employee_mpf' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
                'after'      => 'employer_regular_ss',
            ],
            'employer_mpf' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
                'after'      => 'employee_mpf',
            ],
            'effective_from' => [
                'type'  => 'DATE',
                'null'  => true,
                'after' => 'ec',
            ],
            'effective_to' => [
                'type'  => 'DATE',
                'null'  => true,
                'after' => 'effective_from',
            ],
        ];

        foreach ($fields as $name => $definition) {
            if (! $this->db->fieldExists($name, 'sss')) {
                $this->forge->addColumn('sss', [$name => $definition]);
            }
        }
    }

    public function down()
    {
        $fields = [
            'regular_ss_msc',
            'mpf_msc',
            'employee_regular_ss',
            'employer_regular_ss',
            'employee_mpf',
            'employer_mpf',
            'effective_from',
            'effective_to',
        ];

        foreach ($fields as $field) {
            if ($this->db->fieldExists($field, 'sss')) {
                $this->forge->dropColumn('sss', $field);
            }
        }
    }
}
