<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class CleanupTeachingSupervisionDocs extends BaseCommand
{
    protected $group       = 'Maintenance';
    protected $name        = 'cleanup:teaching_supervision_docs';
    protected $description = 'Remove teaching and supervision dummy documents from user_documents table.';

    public function run(array $params)
    {
        $db = db_connect();

        try {
            $builder = $db->table('user_documents');
            $builder->whereIn('document_type', ['teaching', 'supervision']);
            $count = $builder->countAllResults(false); // false to keep where clause

            if ($count === 0) {
                CLI::write('No teaching/supervision documents found to delete.', 'yellow');
                return;
            }

            $deleted = $builder->delete();

            if ($deleted) {
                CLI::write("Deleted {$count} teaching/supervision document records.", 'green');
            } else {
                CLI::error('Delete operation returned false; no rows removed.');
            }
        } catch (\Throwable $e) {
            CLI::error('Failed to cleanup teaching/supervision documents: ' . $e->getMessage());
        } finally {
            if (isset($db)) {
                $db->close();
            }
        }
    }
}
