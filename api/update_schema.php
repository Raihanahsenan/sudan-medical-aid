<?php
require 'db.php';

try {
    // Add CITY column to MEDICAL_PROVIDER if it doesn't exist
    $pdo->exec("ALTER TABLE MEDICAL_PROVIDER ADD COLUMN CITY VARCHAR(100) AFTER EMAIL");
    echo "Added CITY column to MEDICAL_PROVIDER table.\n";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "CITY column already exists.\n";
    } else {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
