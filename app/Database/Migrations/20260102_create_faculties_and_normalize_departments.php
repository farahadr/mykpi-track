<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Create_faculties_and_normalize_departments extends Migration
{
    public function up()
    {
        // Create faculties table
        if (! $this->db->tableExists('faculties')) {
            $this->forge->addField([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'auto_increment' => true,
                ],
                'name' => [ 'type' => 'VARCHAR', 'constraint' => 255 ],
                'code' => [ 'type' => 'VARCHAR', 'constraint' => 50, 'null' => true ],
                'created_at' => [ 'type' => 'DATETIME', 'null' => true ],
                'updated_at' => [ 'type' => 'DATETIME', 'null' => true ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('faculties', true);
        }

        // Add faculty_id to departments if not exists
        if ($this->db->tableExists('departments') && ! $this->db->fieldExists('faculty_id', 'departments')) {
            $this->forge->addColumn('departments', [
                'faculty_id' => [ 'type' => 'INT', 'constraint' => 11, 'null' => true, 'unsigned' => true ]
            ]);

            // Populate faculties table from existing departments.faculty values (if column exists)
            if ($this->db->fieldExists('faculty', 'departments')) {
                $rows = $this->db->table('departments')->select('faculty')->distinct()->where('faculty IS NOT NULL')->get()->getResultArray();
                foreach ($rows as $r) {
                    $name = trim($r['faculty'] ?? '');
                    if ($name === '') continue;
                    // Check if already exists
                    $exists = $this->db->table('faculties')->where('name', $name)->get()->getRowArray();
                    if (! $exists) {
                        $this->db->table('faculties')->insert(['name' => $name]);
                    }
                }

                // Update departments.faculty_id by joining on faculties.name
                // Use an UPDATE with a subquery where supported
                $dbDriver = $this->db->DBDriver;
                if (stripos($dbDriver, 'MySQL') !== false || stripos($dbDriver,'mysqli') !== false) {
                    $this->db->query("UPDATE departments d LEFT JOIN faculties f ON TRIM(d.faculty) = f.name SET d.faculty_id = f.id WHERE d.faculty IS NOT NULL");
                } else {
                    // Generic approach: fetch departments and update individually
                    $depts = $this->db->table('departments')->select('id,faculty')->get()->getResultArray();
                    foreach ($depts as $dept) {
                        $name = trim($dept['faculty'] ?? '');
                        if ($name === '') continue;
                        $f = $this->db->table('faculties')->where('name', $name)->get()->getRowArray();
                        if ($f) {
                            $this->db->table('departments')->where('id', $dept['id'])->update(['faculty_id' => $f['id']]);
                        }
                    }
                }

                // Finally drop the old `faculty` column
                $this->forge->dropColumn('departments', 'faculty');
            }

            // Add FK constraint if DB supports (optional)
            // Note: CodeIgniter Forge does not provide easy FK creation across all DBs; skip to avoid portability issues.
        }
    }

    public function down()
    {
        // Reverse: add faculty column back and populate from faculties, then drop faculty_id and faculties table
        if ($this->db->tableExists('departments') && ! $this->db->fieldExists('faculty', 'departments')) {
            $this->forge->addColumn('departments', [
                'faculty' => [ 'type' => 'VARCHAR', 'constraint' => 255, 'null' => true ]
            ]);

            if ($this->db->tableExists('faculties') && $this->db->fieldExists('id', 'faculties')) {
                // populate departments.faculty from faculties via faculty_id
                $depts = $this->db->table('departments')->select('id,faculty_id')->get()->getResultArray();
                foreach ($depts as $dept) {
                    if (empty($dept['faculty_id'])) continue;
                    $f = $this->db->table('faculties')->where('id', $dept['faculty_id'])->get()->getRowArray();
                    if ($f) {
                        $this->db->table('departments')->where('id', $dept['id'])->update(['faculty' => $f['name']]);
                    }
                }
                // drop faculty_id column
                if ($this->db->fieldExists('faculty_id', 'departments')) {
                    $this->forge->dropColumn('departments', 'faculty_id');
                }
            }
        }

        if ($this->db->tableExists('faculties')) {
            $this->forge->dropTable('faculties');
        }
    }
}
