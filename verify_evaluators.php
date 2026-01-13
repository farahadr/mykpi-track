<?php
// Quick verification script
require 'vendor/autoload.php';

$db = \Config\Database::connect();

// Count external evaluators
$count = $db->table('external_evaluators')->countAllResults();
echo "Total external evaluators in DB: {$count}\n";

// Count per user (should be 10 each for 50 approved users = 500 total)
$rows = $db->table('external_evaluators')
    ->select('user_id, COUNT(*) as count')
    ->groupBy('user_id')
    ->get()
    ->getResultArray();

echo "\nEvaluators per user (first 10):\n";
$approved = 0;
foreach (array_slice($rows, 0, 10) as $row) {
    echo "User {$row['user_id']}: {$row['count']} evaluators\n";
    if ($row['count'] == 10) $approved++;
}

// Count HR-selected
$hrCount = $db->table('external_evaluators')->where('hr_selected', 1)->countAllResults();
echo "\nTotal HR-selected evaluators: {$hrCount} (should be 150 = 50 users * 3)\n";

// Sample one user's evaluators
echo "\nSample: User 2 evaluators:\n";
$evals = $db->table('external_evaluators')
    ->where('user_id', 2)
    ->orderBy('id', 'ASC')
    ->get()
    ->getResultArray();
    
foreach ($evals as $i => $ev) {
    $selected = $ev['hr_selected'] ? "✓ HR Selected" : "";
    echo ($i+1) . ". {$ev['evaluator_name']} - {$ev['cv_filename']} {$selected}\n";
}
