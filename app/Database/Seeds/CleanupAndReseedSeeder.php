<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CleanupAndReseedSeeder extends Seeder
{
    public function run()
    {
        // Disable foreign key checks
        $this->db->disableForeignKeyChecks();

        // Clear existing data (respect FK order)
        $this->db->table('track_selections')->truncate();
        $this->db->table('promotion_applications')->truncate();
        $this->db->table('user_profiles')->truncate();
        $this->db->table('users')->truncate();

        // Re-enable foreign key checks
        $this->db->enableForeignKeyChecks();

        echo "✓ Cleared existing data\n";

        // Run the KPI dataset seeder
        $this->call('KPIDatasetSeeder');
    }
}
