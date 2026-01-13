<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLecturerFieldToUserProfiles extends Migration
{
    public function up()
    {
        $fields = [
            'lecturer_field' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'after'      => 'current_position_grade',
            ],
            'years_of_service' => [
                'type'  => 'INT',
                'null'  => true,
                'after' => 'lecturer_field',
            ],
            'administrative_position' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'after'      => 'years_of_service',
            ],
            'year_of_admin_position' => [
                'type'  => 'INT',
                'null'  => true,
                'after' => 'administrative_position',
            ],
        ];

        $this->forge->addColumn('user_profiles', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('user_profiles', ['lecturer_field', 'years_of_service', 'administrative_position', 'year_of_admin_position']);
    }
}
