<?php
require_once 'db.php';

try {
    $stmt = $pdo->query("SELECT * FROM CAMPAIGN WHERE STATUS='active' LIMIT 5");
    $campaigns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if ($campaigns) {
        echo "Found " . count($campaigns) . " active campaigns:\n\n";
        foreach ($campaigns as $camp) {
            echo "ID: " . $camp['CAMP_ID'] . "\n";
            echo "Title: " . $camp['CAMP_TITLE'] . "\n";
            echo "Organization: " . $camp['ORG_NAME'] . "\n";
            echo "Target: $" . $camp['TARGET_AMOUNT'] . "\n";
            echo "Raised: $" . $camp['RAISED_AMOUNT'] . "\n";
            echo "Image: " . $camp['COVER_IMAGE'] . "\n";
            echo "---\n";
        }
    } else {
        echo "No active campaigns found\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>