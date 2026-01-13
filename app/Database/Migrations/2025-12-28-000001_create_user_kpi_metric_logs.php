<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUserKpiMetricLogs extends Migration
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
            'user_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false,
            ],
            'metric_key' => [
                'type' => 'VARCHAR',
                'constraint' => 64,
                'null' => false,
                // examples: research, publication, citation, hindex, supervision, teaching, consultation, lnpt, cpd
            ],
            'metric_value' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'null' => true,
            ],
            'note' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->addKey('metric_key');
        $this->forge->createTable('user_kpi_metric_logs', true);
    }

    public function down()
    {
        $this->forge->dropTable('user_kpi_metric_logs', true);
    }
}
