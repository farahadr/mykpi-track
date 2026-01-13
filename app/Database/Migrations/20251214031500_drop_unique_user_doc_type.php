<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropUniqueUserDocType extends Migration
{
    public function up()
    {
        // No-op: superseded by a later migration that handles FK + index safely
        return;
    }

    public function down()
    {
        // Optionally recreate a non-unique index for performance
        $this->forge->addKey(['user_id', 'document_type'], false, false, 'idx_user_id_document_type');
        $this->forge->addKey('user_id');
        $this->forge->addKey('document_type');
    }
}
