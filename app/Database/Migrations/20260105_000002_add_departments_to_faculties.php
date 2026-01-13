<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDepartmentsToFaculties extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('faculties') && ! $this->db->fieldExists('departments', 'faculties')) {
            $fields = [
                'departments' => [
                    'type' => 'TEXT',
                    'null' => true,
                    'after' => 'code',
                ],
            ];

            $this->forge->addColumn('faculties', $fields);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('faculties') && $this->db->fieldExists('departments', 'faculties')) {
            $this->forge->dropColumn('faculties', 'departments');
        }
    }
}
