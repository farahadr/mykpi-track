<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropUserDocumentsFkThenIndex extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        $database = $db->database;
        // Find all foreign keys on user_documents
        $sql = "SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'user_documents' AND REFERENCED_TABLE_NAME IS NOT NULL";
        $constraints = $db->query($sql, [$database])->getResultArray();
        foreach ($constraints as $row) {
            $name = $row['CONSTRAINT_NAME'];
            try { $db->query('ALTER TABLE `user_documents` DROP FOREIGN KEY `'.$name.'`'); } catch (\Throwable $e) {}
        }
        // Now drop the unique index on (user_id, document_type) if present
        $idxRows = $db->query('SHOW INDEX FROM user_documents')->getResultArray();
        foreach ($idxRows as $idx) {
            if ((int)$idx['Non_unique'] === 0 && $idx['Column_name'] === 'document_type') {
                // attempt to drop by Key_name
                $key = $idx['Key_name'];
                try { $db->query('DROP INDEX `'.$key.'` ON `user_documents`'); } catch (\Throwable $e) {}
            }
        }
        // Ensure a non-unique index exists
        try { $db->query('CREATE INDEX `idx_user_id_document_type` ON `user_documents`(`user_id`,`document_type`)'); } catch (\Throwable $e) {}
    }

    public function down()
    {
        // No reverse
    }
}
