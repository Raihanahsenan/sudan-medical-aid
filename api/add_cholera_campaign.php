<?php
require_once 'db.php';

try {
    // Check if cholera campaign already exists
    $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM CAMPAIGN WHERE CAMP_TITLE LIKE '%Cholera%'");
    $checkStmt->execute();
    $exists = $checkStmt->fetchColumn();
    
    if ($exists > 0) {
        echo "Cholera campaign already exists. Updating...\n";
        $sql = "UPDATE CAMPAIGN 
                SET ORG_NAME = 'WHO Partnership',
                    ORG_TYPE = 'international_organization',
                    ORG_REG_NUM = 'WHO-2024-001',
                    CAMP_DESC = 'Sudan is facing a severe cholera outbreak affecting thousands. We urgently need medical supplies, clean water solutions, and healthcare workers to combat this crisis and save lives. Your donation will provide essential medications, water purification systems, and support for healthcare workers on the frontlines.',
                    TARGET_AMOUNT = 150000.00,
                    RAISED_AMOUNT = 87500.00,
                    TARGET_PEOPLE = 5000,
                    START_DATE = '2025-01-01',
                    END_DATE = '2025-01-31',
                    COVER_IMAGE = 'uploads/campaign-cholera.jpg',
                    STATUS = 'active'
                WHERE CAMP_TITLE LIKE '%Cholera%'";
        $pdo->exec($sql);
    } else {
        echo "Creating new Cholera Emergency Response campaign...\n";
        $sql = "INSERT INTO CAMPAIGN (
                    ORG_NAME, 
                    ORG_TYPE, 
                    ORG_REG_NUM, 
                    CAMP_TITLE, 
                    CAMP_DESC, 
                    TARGET_AMOUNT, 
                    RAISED_AMOUNT, 
                    TARGET_PEOPLE, 
                    START_DATE, 
                    END_DATE, 
                    COVER_IMAGE, 
                    STATUS
                ) VALUES (
                    'WHO Partnership',
                    'international_organization',
                    'WHO-2024-001',
                    'Cholera Outbreak Emergency Response',
                    'Sudan is facing a severe cholera outbreak affecting thousands. We urgently need medical supplies, clean water solutions, and healthcare workers to combat this crisis and save lives. Your donation will provide essential medications, water purification systems, and support for healthcare workers on the frontlines.',
                    150000.00,
                    87500.00,
                    5000,
                    '2025-01-01',
                    '2025-01-31',
                    'uploads/campaign-cholera.jpg',
                    'active'
                )";
        $pdo->exec($sql);
    }
    
    echo "Campaign created/updated successfully!\n";
    
    // Fetch the campaign to verify
    $stmt = $pdo->query("SELECT * FROM CAMPAIGN WHERE CAMP_TITLE LIKE '%Cholera%' LIMIT 1");
    $campaign = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "\nCampaign Details:\n";
    echo "ID: " . $campaign['CAMP_ID'] . "\n";
    echo "Title: " . $campaign['CAMP_TITLE'] . "\n";
    echo "Organization: " . $campaign['ORG_NAME'] . "\n";
    echo "Target: $" . number_format($campaign['TARGET_AMOUNT'], 2) . "\n";
    echo "Raised: $" . number_format($campaign['RAISED_AMOUNT'], 2) . "\n";
    echo "Image: " . $campaign['COVER_IMAGE'] . "\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>