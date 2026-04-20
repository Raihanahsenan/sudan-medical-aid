<?php
header('Content-Type: application/json');
require_once 'db.php';

try {
    // Fetch a featured campaign (preferably one with high raised amount or specific campaign)
    $sql = "SELECT 
                CAMP_ID,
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
                STATUS,
                CREATED_AT,
                DATEDIFF(END_DATE, CURDATE()) as days_left,
                ROUND((RAISED_AMOUNT / TARGET_AMOUNT) * 100, 2) as percentage
            FROM CAMPAIGN 
            WHERE STATUS = 'active'
            AND END_DATE >= CURDATE()
            ORDER BY 
                CASE 
                    WHEN CAMP_TITLE LIKE '%Cholera%' THEN 1
                    ELSE 2
                END,
                RAISED_AMOUNT DESC
            LIMIT 1";
    
    $stmt = $pdo->query($sql);
    $campaign = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($campaign) {
        // Get donor count for this campaign
        $donorStmt = $pdo->prepare("
            SELECT COUNT(DISTINCT DONOR_ID) as donor_count 
            FROM DONATION 
            WHERE CAMP_ID = ? AND DONATION_TYPE = 'campaign'
        ");
        $donorStmt->execute([$campaign['CAMP_ID']]);
        $donorData = $donorStmt->fetch(PDO::FETCH_ASSOC);
        
        $campaign['donor_count'] = $donorData['donor_count'] ?? 0;
        
        echo json_encode([
            'success' => true,
            'campaign' => $campaign
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'No active campaigns found'
        ]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>