<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDisciplineColumns extends Migration
{
    public function up()
    {
        // kpi_promotion_criteria: add discipline (S&T or SS)
        if (!$this->forge->fieldExists('discipline', 'kpi_promotion_criteria')) {
            $this->forge->addColumn('kpi_promotion_criteria', [
                'discipline' => [
                    'type' => 'VARCHAR',
                    'constraint' => 10,
                    'null' => true,
                    'after' => 'track'
                ],
            ]);
        }

        // promotion_applications: store applicant discipline selection
        if (!$this->forge->fieldExists('discipline', 'promotion_applications')) {
            $this->forge->addColumn('promotion_applications', [
                'discipline' => [
                    'type' => 'VARCHAR',
                    'constraint' => 10,
                    'null' => true,
                    'after' => 'gred'
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->forge->fieldExists('discipline', 'kpi_promotion_criteria')) {
            $this->forge->dropColumn('kpi_promotion_criteria', 'discipline');
        }
        if ($this->forge->fieldExists('discipline', 'promotion_applications')) {
            $this->forge->dropColumn('promotion_applications', 'discipline');
        }
    }
}
