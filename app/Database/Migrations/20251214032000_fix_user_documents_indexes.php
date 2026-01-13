<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixUserDocumentsIndexes extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        // Inspect indexes and constraints
        // Try dropping foreign key named 'user_doc_type' if present
        try {
            $db->query('ALTER TABLE `user_documents` DROP FOREIGN KEY `user_doc_type`');
        } catch (\Throwable $e) {
            // ignore if not exists
        }
        // Also try common FK names
        foreach (['fk_user_doc_type','user_documents_ibfk_1','user_documents_user_doc_type_fk'] as $fk) {
            try { $db->query('ALTER TABLE `user_documents` DROP FOREIGN KEY `'.$fk.'`'); } catch (\Throwable $e) {}
        }
        // Now drop the unique index
        foreach (['user_doc_type','user_documents_user_doc_type','uniq_user_doc_type','user_id_document_type_unique'] as $idx) {
            try { $db->query('DROP INDEX `'.$idx.'` ON `user_documents`'); } catch (\Throwable $e) {}
        }
        // Add a non-unique composite index for performance
        try {
            $db->query('CREATE INDEX `idx_user_id_document_type` ON `user_documents`(`user_id`,`document_type`)');
        } catch (\Throwable $e) {}
    }

    public function down()
    {
        // No-op: we won't recreate the unique constraint
    }
}
