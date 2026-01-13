<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class VerifyDataSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        
        echo "\n=== VERIFICATION REPORT ===\n\n";
        
        // 1. Check grade differences
        echo "1. Grade Verification (Current vs Target):\n";
        echo str_repeat('-', 80) . "\n";
        $query = $db->query("
            SELECT u.staff_id, u.name, p.current_position_grade as current, a.gred as target, 
                   a.position_applied_for, a.status
            FROM users u 
            JOIN user_profiles p ON u.id=p.user_id 
            JOIN promotion_applications a ON u.id=a.user_id 
            WHERE u.role='lecturer' 
            ORDER BY u.id LIMIT 5
        ");
        foreach ($query->getResult() as $row) {
            echo sprintf("%-12s | %-30s | Current: %-6s | Target: %-6s | Position: %-25s | Status: %s\n",
                $row->staff_id, substr($row->name, 0, 30), $row->current, $row->target, 
                substr($row->position_applied_for, 0, 25), $row->status);
        }
        
        // 2. Check approval status split
        echo "\n2. Application Status Distribution:\n";
        echo str_repeat('-', 80) . "\n";
        $statuses = $db->query("
            SELECT status, COUNT(*) as count 
            FROM promotion_applications 
            WHERE user_id IN (SELECT id FROM users WHERE role='lecturer')
            GROUP BY status
        ")->getResult();
        foreach ($statuses as $stat) {
            echo "{$stat->status}: {$stat->count} applications\n";
        }
        
        // 3. Check agreement flags
        echo "\n3. Agreement Flags (should be 0 for draft, 1 for approved):\n";
        echo str_repeat('-', 80) . "\n";
        $agreements = $db->query("
            SELECT a.status, 
                   AVG(a.applicant_agree_final) as avg_final,
                   AVG(ts.applicant_agree) as avg_track
            FROM promotion_applications a
            LEFT JOIN track_selections ts ON a.user_id = ts.user_id
            WHERE a.user_id IN (SELECT id FROM users WHERE role='lecturer')
            GROUP BY a.status
        ")->getResult();
        foreach ($agreements as $ag) {
            echo "{$ag->status}: applicant_agree_final={$ag->avg_final}, track_agree={$ag->avg_track}\n";
        }
        
        // 4. Check dean approval data
        echo "\n4. Dean Approval Data (for approved applications):\n";
        echo str_repeat('-', 80) . "\n";
        $deanApprovals = $db->query("
            SELECT COUNT(*) as count,
                   COUNT(dean_decision_date) as with_dean_date,
                   COUNT(hr_decision_date) as with_hr_date
            FROM promotion_applications 
            WHERE status='approved'
        ")->getRow();
        echo "Approved applications: {$deanApprovals->count}\n";
        echo "With dean_decision_date: {$deanApprovals->with_dean_date}\n";
        echo "With hr_decision_date: {$deanApprovals->with_hr_date}\n";
        
        // 5. Check dean names
        echo "\n5. Dean Accounts:\n";
        echo str_repeat('-', 80) . "\n";
        $deans = $db->query("SELECT name, email, faculty FROM users WHERE role='dean' ORDER BY id")->getResult();
        foreach ($deans as $dean) {
            $faculty = substr($dean->faculty ?? '', 0, 50);
            echo sprintf("%-40s | %-30s | %s\n", $dean->name, $dean->email, $faculty);
        }
        
        // 6. Check HR account
        echo "\n6. HR Account:\n";
        echo str_repeat('-', 80) . "\n";
        $hr = $db->query("SELECT name, email, staff_id FROM users WHERE role='hr' LIMIT 1")->getRow();
        if ($hr) {
            echo "{$hr->name} ({$hr->email}) - Staff ID: {$hr->staff_id}\n";
        }
        
        echo "\n=== VERIFICATION COMPLETE ===\n\n";
    }
}
