<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Add_special_criteria_to_promotion_applications extends Migration
{
    public function up()
    {
        // Ensure table exists before altering
        if (! $this->db->tableExists('promotion_applications')) {
            return;
        }

        // Add columns if they do not exist
        if (! $this->db->fieldExists('special_criteria_codes', 'promotion_applications')) {
            $fields = [
                'special_criteria_codes' => [
                    'type' => 'TEXT',
                    'null' => true,
                    'after' => 'applicant_date',
                ],
            ];
            $this->forge->addColumn('promotion_applications', $fields);
        }

        if (! $this->db->fieldExists('special_criteria_profile', 'promotion_applications')) {
            $fields = [
                'special_criteria_profile' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => true,
                    'after' => 'special_criteria_codes',
                ],
            ];
            $this->forge->addColumn('promotion_applications', $fields);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('promotion_applications')) {
            if ($this->db->fieldExists('special_criteria_profile', 'promotion_applications')) {
                $this->forge->dropColumn('promotion_applications', 'special_criteria_profile');
            }
            if ($this->db->fieldExists('special_criteria_codes', 'promotion_applications')) {
                $this->forge->dropColumn('promotion_applications', 'special_criteria_codes');
            }
        }
    }
}
