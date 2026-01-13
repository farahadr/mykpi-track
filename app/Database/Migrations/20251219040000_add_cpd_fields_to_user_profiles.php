<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCpdFieldsToUserProfiles extends Migration
{
    public function up()
    {
        $fields = [
            'cpd_value' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'default'    => 0,
                'null'       => false,
                'after'      => 'year_of_admin_position',
            ],
            'cpd_field' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'after'      => 'cpd_value',
            ],
        ];

        $this->forge->addColumn('user_profiles', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('user_profiles', ['cpd_value', 'cpd_field']);
    }
}
