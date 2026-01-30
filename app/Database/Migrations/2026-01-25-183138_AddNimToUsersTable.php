<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNimToUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'nim' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'unique' => true,
                'null' => true,
                'after' => 'username'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'nim');
    }
}