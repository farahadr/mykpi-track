<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddGradeToTracks extends Migration
{
    public function up()
    {
        $fields = [
            'grade' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'after'      => 'code',
            ],
        ];

        $this->forge->addColumn('tracks', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('tracks', 'grade');
    }
}
