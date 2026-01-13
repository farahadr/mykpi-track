<?php
// Direct MySQL connection to verify names
$mysqli = new mysqli('localhost', 'root', '', 'mykpi_track_db_v7');

if ($mysqli->connect_error) {
    die('Connection failed: ' . $mysqli->connect_error);
}

$result = $mysqli->query('SELECT staff_id, name, email FROM users WHERE role="lecturer" ORDER BY id LIMIT 20');

echo "Staff ID   | Name                                | Email\n";
echo str_repeat("-", 100) . "\n";

while($row = $result->fetch_assoc()) {
    printf("%-10s | %-35s | %s\n", $row['staff_id'], $row['name'], $row['email']);
}

$mysqli->close();
