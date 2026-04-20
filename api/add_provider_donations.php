<?php
require 'db.php';

try {
    // Add sample provider donations to show statistics
    $stmt = $pdo->prepare("
        INSERT INTO PROVIDER_DONATION (PROVIDER_ID, CASE_ID, SERVICE_DESCRIPTION, ESTIMATED_VALUE, STATUS, CREATED_AT)
        VALUES (?, ?, ?, ?, 'completed', NOW())
    ");
    
    // Sample donations (adjust PROVIDER_ID and CASE_ID as needed)
    $donations = [
        [1, 8, 'Heart Surgery for Baby Ahmed - Full surgical procedure', 50000],
        [1, 9, 'Dialysis Treatment for Fatima - 6 months treatment', 25000],
        [2, 10, 'Medications for Youssef - Post-surgery medications', 5000],
        [2, 8, 'Pain management medications', 3000],
        [3, 9, 'Laboratory tests and scans', 8000],
        [3, 10, 'Spinal Surgery - Complete procedure', 45000]
    ];
    
    $totalAdded = 0;
    foreach ($donations as $donation) {
        try {
            $stmt->execute($donation);
            $totalAdded++;
        } catch (PDOException $e) {
            // Skip if already exists or provider/case doesn't exist
            continue;
        }
    }
    
    echo "<h2>Provider Donations Setup Complete!</h2>";
    echo "<p>Added $totalAdded sample provider donations.</p>";
    echo "<p>Total value: $" . number_format(array_sum(array_column($donations, 3))) . "</p>";
    echo "<br><a href='../pages/providers.html'>View Providers Page</a>";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
