<?php
$db = \Config\Database::connect();
$db->query("TRUNCATE TABLE external_evaluators");
$db->query("TRUNCATE TABLE hr_evaluator_selections");
$db->query("TRUNCATE TABLE promotion_applications");
$db->query("TRUNCATE TABLE user_documents");
$db->query("TRUNCATE TABLE activity_logs");
$db->query("TRUNCATE TABLE track_selections");
echo "Tables truncated successfully\n";
