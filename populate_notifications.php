<?php

// Simple direct database connection
$mysqli = new mysqli('localhost', 'root', '', 'mykpi_track_db_v7');

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

echo "=== Populating Dummy Notifications ===\n\n";

// Get all applications approved by both dean and hr
$result = $mysqli->query("SELECT user_id FROM promotion_applications WHERE status = 'approved'");
$approvedApps = [];
while ($row = $result->fetch_assoc()) {
    $approvedApps[] = $row;
}

echo "Found " . count($approvedApps) . " approved applications.\n\n";

if (empty($approvedApps)) {
    echo "No approved applications found. Please ensure applications are approved first.\n";
    $mysqli->close();
    exit;
}

$notificationTypes = [
    "Your promotion application has been approved by the Dean.",
    "Your promotion application has been approved by HR.",
    "Your application is now under review.",
    "Please update your CPD records for promotion evaluation.",
    "Your documents have been verified successfully.",
    "Action required: Upload missing documents for promotion.",
    "Congratulations! Your promotion application has been fully approved.",
    "Your external evaluator selection has been confirmed.",
    "Reminder: Complete your acknowledgement form.",
    "Your promotion application status has been updated."
];

$totalNotifications = 0;

foreach ($approvedApps as $app) {
    $userId = $app['user_id'];
    
    // Generate 3-5 random notifications per user
    $numNotifications = rand(3, 5);
    
    echo "Creating {$numNotifications} notifications for user: {$userId}\n";
    
    for ($i = 0; $i < $numNotifications; $i++) {
        // Select random notification message
        $message = $notificationTypes[array_rand($notificationTypes)];
        
        // Random read status (some read, some unread)
        $isRead = rand(0, 1);
        
        // Random date in the past 30 days
        $createdAt = date('Y-m-d H:i:s', strtotime('-' . rand(1, 30) . ' days'));
        
        // Escape message for SQL
        $messageSafe = $mysqli->real_escape_string($message);
        
        // Insert notification
        $sql = "INSERT INTO notifications (user_id, message, is_read, created_at, updated_at) 
                VALUES ('{$userId}', '{$messageSafe}', {$isRead}, '{$createdAt}', '{$createdAt}')";
        
        $mysqli->query($sql);
        
        $totalNotifications++;
    }
}

echo "\n=== DONE ===\n";
echo "Total notifications created: {$totalNotifications}\n";
echo "Average per user: " . round($totalNotifications / count($approvedApps), 2) . "\n";

$mysqli->close();
