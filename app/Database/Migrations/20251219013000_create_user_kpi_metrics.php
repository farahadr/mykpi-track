<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUserKpiMetrics extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT','constraint' => 11,'unsigned' => true,'auto_increment' => true],
            'user_id' => ['type' => 'INT','constraint' => 11,'unsigned' => true],
            'num_external_grants' => ['type' => 'INT','default' => 0],
            'num_internal_grants' => ['type' => 'INT','default' => 0],
            'total_grant_value' => ['type' => 'INT','default' => 0],
            'num_scopus' => ['type' => 'INT','default' => 0],
            'num_mycite' => ['type' => 'INT','default' => 0],
            'num_corresponding' => ['type' => 'INT','default' => 0],
            'num_q1_q4' => ['type' => 'INT','default' => 0],
            'field_relevance_ratio' => ['type' => 'DECIMAL','constraint' => '4,2','default' => 0],
            'scopus_citations' => ['type' => 'INT','default' => 0],
            'scopus_h_index' => ['type' => 'INT','default' => 0],
            'num_consultation' => ['type' => 'INT','default' => 0],
            'consultation_value' => ['type' => 'INT','default' => 0],
            'supervision_points' => ['type' => 'INT','default' => 0],
            'num_phd_graduated' => ['type' => 'INT','default' => 0],
            'teaching_credits' => ['type' => 'INT','default' => 0],
            'created_at' => ['type' => 'TIMESTAMP','default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP')],
            'updated_at' => ['type' => 'TIMESTAMP','default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('user_id');
        $this->forge->createTable('user_kpi_metrics');
    }

    public function down()
    {
        $this->forge->dropTable('user_kpi_metrics');
    }
}
