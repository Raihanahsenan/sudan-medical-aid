<?php
require 'db.php';

try {
    // Create PROVIDER_DONATION table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS PROVIDER_DONATION (
            DONATION_ID INT PRIMARY KEY AUTO_INCREMENT,
            PROVIDER_ID INT NOT NULL,
            CASE_ID INT NOT NULL,
            SERVICE_DESCRIPTION TEXT,
            ESTIMATED_VALUE DECIMAL(10, 2) DEFAULT 0,
            STATUS ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
            CREATED_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (PROVIDER_ID) REFERENCES MEDICAL_PROVIDER(PROVIDER_ID) ON DELETE CASCADE,
            FOREIGN KEY (CASE_ID) REFERENCES MEDICAL_CASE(CASE_ID) ON DELETE CASCADE
        )
    ");
    
    echo "<h2>Provider Donation Table Created Successfully!</h2>";
    echo "<p>The PROVIDER_DONATION table has been created.</p>";
    echo "<br><a href='add_provider_donations.php'>Add Sample Donations</a>";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
