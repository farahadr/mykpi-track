<?php
// Migration: Add years_in_grade to user_kpi_metrics
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddYearsInGradeToUserKpiMetrics extends Migration
{
    public function up()
    {
        $this->forge->addColumn('user_kpi_metrics', [
            'years_in_grade' => [
                'type' => 'INT',
                'constraint' => 3,
                'default' => 0,
                'after' => 'teaching_credits',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('user_kpi_metrics', 'years_in_grade');
    }
}
