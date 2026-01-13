<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddModFieldsToUserKpiMetrics extends Migration
{
    public function up()
    {
        $fields = [
            'mod_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 5,
                'null'       => true,
                'default'    => null,
                'after'      => 'supervision_points',
            ],
            'mod_points' => [
                'type'       => 'DECIMAL',
                'constraint' => '6,2',
                'default'    => 0,
                'after'      => 'mod_type',
            ],
        ];

        $this->forge->addColumn('user_kpi_metrics', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('user_kpi_metrics', ['mod_type', 'mod_points']);
    }
}
