<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIsActiveToUserDocuments extends Migration
{
    public function up()
    {
        // Check if is_active column doesn't already exist
        $fields = $this->db->getFieldData('user_documents');
        $columnExists = false;
        foreach ($fields as $field) {
            if ($field->name === 'is_active') {
                $columnExists = true;
                break;
            }
        }

        if (!$columnExists) {
            $this->forge->addColumn('user_documents', [
                'is_active' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                    'null'       => false,
                    'comment'    => 'Flag to mark which document is the accepted/active one for the type',
                ],
            ]);
        }
    }

    public function down()
    {
        // Check if is_active column exists before dropping
        $fields = $this->db->getFieldData('user_documents');
        $columnExists = false;
        foreach ($fields as $field) {
            if ($field->name === 'is_active') {
                $columnExists = true;
                break;
            }
        }

        if ($columnExists) {
            $this->forge->dropColumn('user_documents', 'is_active');
        }
    }
}
