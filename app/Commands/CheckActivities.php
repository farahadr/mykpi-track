<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\ActivityLogModel;

class CheckActivities extends BaseCommand
{
    protected $group       = 'Database';
    protected $name        = 'activities:check';
    protected $description = 'Check activity logs and insert test data';

    public function run(array $params)
    {
        $db = \Config\Database::connect();
        
        // Check if table exists
        $tables = $db->listTables();
        if (!in_array('activity_logs', $tables)) {
            CLI::error('activity_logs table does NOT exist! Run: php spark migrate');
            return;
        }
        
        CLI::write('✓ activity_logs table exists', 'green');
        
        // Get count
        $count = $db->table('activity_logs')->countAll();
        CLI::write("Total records: $count", 'yellow');
        
        // Get all records
        $query = $db->table('activity_logs')->orderBy('created_at', 'DESC')->limit(10)->get();
        $activities = $query->getResultArray();
        
        if (!empty($activities)) {
            CLI::write("\nRecent activities:", 'cyan');
            foreach ($activities as $activity) {
                CLI::write("- [{$activity['created_at']}] User {$activity['user_id']}: {$activity['action']} - {$activity['description']}");
            }
        } else {
            CLI::write("\nNo activities found in the table.", 'red');
            
            // Ask user ID
            $userId = CLI::prompt('Enter your user ID to insert test activity (or press Enter to skip)');
            
            if (!empty($userId) && is_numeric($userId)) {
                // Insert test activity
                CLI::write("\nInserting test activity...", 'yellow');
                ActivityLogModel::log($userId, 'test_activity', 'System check - test activity');
                CLI::write("✓ Test activity inserted for user $userId! Please refresh your dashboard.", 'green');
            }
        }
    }
}
