<?php namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDeanFieldsToUserDocuments extends Migration
{
    public function up()
    {
        $fields = [
            'dean_status' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'default' => 'pending',
                'null' => false,
            ],
            'dean_remark' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'dean_decision_date' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ];

        $this->forge->addColumn('user_documents', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('user_documents', ['dean_status', 'dean_remark', 'dean_decision_date']);
    }
}
