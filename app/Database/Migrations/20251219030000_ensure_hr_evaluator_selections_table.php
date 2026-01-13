<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class EnsureHrEvaluatorSelectionsTable extends Migration
{
    public function up()
    {
        // Only create if table doesn't exist
        if (!$this->db->tableExists('hr_evaluator_selections')) {
            $this->forge->addField([
                'id' => [ 'type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true ],
                'user_id' => [ 'type' => 'INT', 'constraint' => 11, 'unsigned' => true ],
                'slot_index' => [ 'type' => 'INT', 'constraint' => 4, 'default' => 0 ],
                'evaluator_name' => [ 'type' => 'VARCHAR', 'constraint' => 255, 'null' => true ],
                'evaluator_cv_filename' => [ 'type' => 'VARCHAR', 'constraint' => 255, 'null' => true ],
                'selected_by' => [ 'type' => 'VARCHAR', 'constraint' => 255, 'null' => true ],
                'created_at' => [ 'type' => 'DATETIME', 'null' => true ],
                'updated_at' => [ 'type' => 'DATETIME', 'null' => true ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('user_id');
            $this->forge->createTable('hr_evaluator_selections', true);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('hr_evaluator_selections')) {
            $this->forge->dropTable('hr_evaluator_selections');
        }
    }
}
