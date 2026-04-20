<?php
require 'db.php';

try {
    echo "<h2>Updating Provider Donations to Completed</h2>";
    
    // Check current pending donations
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM PROVIDER_DONATION WHERE STATUS='pending'");
    $pendingCount = $stmt->fetchColumn();
    
    echo "<p>Found <strong>{$pendingCount}</strong> pending donations</p>";
    
    if ($pendingCount > 0) {
        // Update all pending to completed
        $stmt = $pdo->exec("UPDATE PROVIDER_DONATION SET STATUS='completed' WHERE STATUS='pending'");
        
        echo "<p style='color:green;'>✅ Successfully updated <strong>{$stmt}</strong> donations to 'completed' status</p>";
        
        // Show updated data
        $stmt = $pdo->query("
            SELECT 
                pd.DONATION_ID,
                mp.NAME as provider_name,
                pd.SERVICE_DESCRIPTION,
                pd.ESTIMATED_VALUE,
                pd.STATUS
            FROM PROVIDER_DONATION pd
            JOIN MEDICAL_PROVIDER mp ON pd.PROVIDER_ID = mp.PROVIDER_ID
            ORDER BY pd.DONATION_ID
        ");
        $donations = $stmt->fetchAll();
        
        echo "<h3>Updated Donations:</h3>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Provider</th><th>Service</th><th>Value</th><th>Status</th></tr>";
        foreach ($donations as $d) {
            echo "<tr><td>{$d['DONATION_ID']}</td><td>{$d['provider_name']}</td><td>{$d['SERVICE_DESCRIPTION']}</td><td>\${$d['ESTIMATED_VALUE']}</td><td style='color:green;font-weight:bold;'>{$d['STATUS']}</td></tr>";
        }
        echo "</table>";
        
        echo "<br><p><strong>✅ All done! Refresh the providers page to see the updated values.</strong></p>";
        echo "<p><a href='../pages/providers.html'>Go to Providers Page</a></p>";
    } else {
        echo "<p>No pending donations to update.</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color:red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>
