<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDepartmentToUserProfiles extends Migration
{
    public function up()
    {
        $fields = [
            'department' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'after'      => 'lecturer_field',
            ],
        ];
        $this->forge->addColumn('user_profiles', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('user_profiles', ['department']);
    }
}
