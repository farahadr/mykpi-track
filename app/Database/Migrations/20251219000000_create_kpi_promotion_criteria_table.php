<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKpiPromotionCriteriaTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'promotion_target' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'comment' => 'e.g., DS54, VK7, DS52',
            ],
            'track' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'comment' => 'e.g., Trek 1, Trek 2, Trek 3, Trek 4',
            ],
            'track_name' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'comment' => 'e.g., Umum, Pengajaran, Penyelidikan, Kepimpinan',
            ],
            'min_grants' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'grant_types' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'min_grant_value' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
                'comment' => 'In RM',
            ],
            'min_scopus_pubs' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'min_corresponding_author' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'min_q1_q4' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'min_field_relevance' => [
                'type' => 'DECIMAL',
                'constraint' => [3, 2],
                'default' => 0,
            ],
            'min_citations' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'min_h_index' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'min_consultations' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'consultation_value' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
                'comment' => 'In RM',
            ],
            'supervision_points' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'min_phd_graduated' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'teaching_load' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'comment' => 'e.g., 18-24, 24-30, 12-15, 6',
            ],
            'admin_role_required' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
                'null' => true,
                'comment' => 'Yes/No',
            ],
            'cpd_completed' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
                'null' => true,
                'comment' => 'Yes/No',
            ],
            'years_in_grade' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'special_criteria' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['promotion_target', 'track']);
        $this->forge->createTable('kpi_promotion_criteria');
    }

    public function down()
    {
        $this->forge->dropTable('kpi_promotion_criteria');
    }
}
