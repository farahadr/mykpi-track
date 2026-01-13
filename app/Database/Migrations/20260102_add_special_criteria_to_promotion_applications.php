<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSpecialCriteriaToPromotionApplications extends Migration
{
    public function up()
    {
        $fields = [
            'special_criteria_codes' => [
                'type'       => 'TEXT',
                'null'       => true,
                'after'      => 'applicant_date',
            ],
            'special_criteria_profile' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'special_criteria_codes',
            ],
        ];

        $this->forge->addColumn('promotion_applications', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('promotion_applications', 'special_criteria_profile');
        $this->forge->dropColumn('promotion_applications', 'special_criteria_codes');
    }
}
