<?php
// Load CodeIgniter environment
defined('FCPATH') || define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
require_once FCPATH . 'vendor/autoload.php';
require_once FCPATH . 'app/Config/Constants.php';

// Get the environment
$_ENV['CI_ENVIRONMENT'] = 'development';

// Create the app
$app = require_once FCPATH . 'app/Config/Paths.php';
$bootstrap = FCPATH . 'vendor/codeigniter4/framework/system/Bootstrap.php';
require_once $bootstrap;

// Initialize database
$db = \Config\Database::connect();

try {
    // Add the column
    $sql = "ALTER TABLE user_documents ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1 COMMENT 'Flag to mark which document is the accepted/active one for the type'";
    $db->query($sql);
    echo "✓ Column 'is_active' added successfully to 'user_documents' table\n";
} catch (\Exception $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "✓ Column 'is_active' already exists\n";
    } else {
        echo "✗ Error: " . $e->getMessage() . "\n";
    }
}
