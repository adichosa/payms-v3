<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEmployeeLoginSetupTokens extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('employee_id', 'users')) {
            $this->forge->addColumn('users', [
                'employee_id' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            ]);
        }

        if (! $this->db->tableExists('employee_login_setup_tokens')) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'user_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                'token_hash' => ['type' => 'CHAR', 'constraint' => 64],
                'expires_at' => ['type' => 'DATETIME'],
                'used_at' => ['type' => 'DATETIME', 'null' => true],
                'created_at' => ['type' => 'DATETIME'],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('user_id');
            $this->forge->addKey('token_hash', false, true);
            $this->forge->createTable('employee_login_setup_tokens');
        }
    }

    public function down()
    {
        if ($this->db->tableExists('employee_login_setup_tokens')) {
            $this->forge->dropTable('employee_login_setup_tokens');
        }
        // employee_id is retained because linked users may exist by rollback time.
    }
}
