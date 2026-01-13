<?php
require 'public/index.php';


try {
    // Check if column exists
    $fields = $db->getFieldData('user_documents');
    $columnExists = false;
    foreach ($fields as $field) {
        if ($field->name === 'is_active') {
            $columnExists = true;
            break;
        }
    }

    if (!$columnExists) {
        // Add the column
        $db->query("ALTER TABLE user_documents ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1 COMMENT 'Flag to mark which document is the accepted/active one for the type'");
        echo "✓ Column 'is_active' added successfully to 'user_documents' table\n";
    } else {
        echo "✓ Column 'is_active' already exists\n";
    }

    // Set all existing documents as active
    $db->query("UPDATE user_documents SET is_active = 1 WHERE is_active IS NULL OR is_active = 0");
    echo "✓ All existing documents set as active\n";

} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}
