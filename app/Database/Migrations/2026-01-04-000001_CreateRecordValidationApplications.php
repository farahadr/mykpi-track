<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRecordValidationApplications extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'applied', // applied | endorsed | rejected
            ],
            'remarks' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'applied_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'endorsed_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'rejected_at' => [
                'type' => 'DATETIME',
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
        $this->forge->createTable('record_validation_applications', true);
    }

    public function down()
    {
        $this->forge->dropTable('record_validation_applications', true);
    }
}
