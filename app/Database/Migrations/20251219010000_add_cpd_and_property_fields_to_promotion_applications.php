<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCpdAndPropertyFieldsToPromotionApplications extends Migration
{
    public function up()
    {
        $fields = [
            'cpd_value' => [
                'type' => 'DECIMAL',
                'constraint' => '5,2',
                'null' => true,
                'after' => 'lnpt_scores',
            ],
            'cpd_field' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'after' => 'cpd_value',
            ],
            'property_value' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
                'after' => 'passed_property_declaration',
            ],
            'property_year' => [
                'type' => 'INT',
                'constraint' => 4,
                'null' => true,
                'after' => 'property_value',
            ],
        ];

        $this->forge->addColumn('promotion_applications', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('promotion_applications', 'cpd_value');
        $this->forge->dropColumn('promotion_applications', 'cpd_field');
        $this->forge->dropColumn('promotion_applications', 'property_value');
        $this->forge->dropColumn('promotion_applications', 'property_year');
    }
}
