<?php
// Bootstrap CodeIgniter
require __DIR__ . '/app/Config/Paths.php';
$paths = new Config\Paths();
define('APPPATH', realpath($paths->appDirectory) . DIRECTORY_SEPARATOR);
define('VENDORPATH', realpath(__DIR__ . '/vendor/') . DIRECTORY_SEPARATOR);
require VENDORPATH . 'autoload.php';
require APPPATH . 'Config/Database.php';

$db = \Config\Database::connect();
$query = $db->query('SELECT staff_id, name, email FROM users WHERE role="lecturer" ORDER BY id LIMIT 20');

echo "Staff ID | Name | Email\n";
echo str_repeat("-", 80) . "\n";

foreach($query->getResult() as $r) {
    echo str_pad($r->staff_id, 10) . " | " . str_pad($r->name, 35) . " | " . $r->email . "\n";
}
