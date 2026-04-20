<?php
require 'db.php';

try {
    echo "<h2>Provider Donation Diagnosis</h2>";
    
    // Check providers
    $stmt = $pdo->query("SELECT PROVIDER_ID, NAME, TYPE, STATUS FROM MEDICAL_PROVIDER ORDER BY PROVIDER_ID");
    $providers = $stmt->fetchAll();
    
    echo "<h3>All Providers:</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Name</th><th>Type</th><th>Status</th></tr>";
    foreach ($providers as $p) {
        echo "<tr><td>{$p['PROVIDER_ID']}</td><td>{$p['NAME']}</td><td>{$p['TYPE']}</td><td>{$p['STATUS']}</td></tr>";
    }
    echo "</table>";
    
    // Check donations
    $stmt = $pdo->query("SELECT * FROM PROVIDER_DONATION ORDER BY PROVIDER_ID");
    $donations = $stmt->fetchAll();
    
    echo "<h3>Provider Donations:</h3>";
    if (count($donations) > 0) {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Donation ID</th><th>Provider ID</th><th>Case ID</th><th>Service</th><th>Value</th><th>Status</th></tr>";
        foreach ($donations as $d) {
            echo "<tr><td>{$d['DONATION_ID']}</td><td>{$d['PROVIDER_ID']}</td><td>{$d['CASE_ID']}</td><td>{$d['SERVICE_DESCRIPTION']}</td><td>\${$d['ESTIMATED_VALUE']}</td><td>{$d['STATUS']}</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color:red;'>⚠️ No provider donations found in database!</p>";
        echo "<p>This is why all providers show $0.</p>";
    }
    
    // Check cases
    $stmt = $pdo->query("SELECT CASE_ID, CASE_TITLE, CASE_TYPE FROM MEDICAL_CASE WHERE CASE_STATUS='approved' LIMIT 5");
    $cases = $stmt->fetchAll();
    
    echo "<h3>Approved Cases (for reference):</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Case ID</th><th>Title</th><th>Type</th></tr>";
    foreach ($cases as $c) {
        echo "<tr><td>{$c['CASE_ID']}</td><td>{$c['CASE_TITLE']}</td><td>{$c['CASE_TYPE']}</td></tr>";
    }
    echo "</table>";
    
    echo "<br><hr><br>";
    echo "<h3>💡 Solution:</h3>";
    echo "<p>Run this script to add sample donations: <a href='add_provider_donations.php'>add_provider_donations.php</a></p>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
