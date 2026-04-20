<?php
require 'db.php';
header('Content-Type: application/json');

try {
    // Fetch all active campaigns
    $stmt = $pdo->query("
        SELECT 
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
            CREATED_AT
        FROM CAMPAIGN
        WHERE STATUS = 'active'
        ORDER BY CREATED_AT DESC
    ");
    
    $campaigns = $stmt->fetchAll();
    
    // Add calculated fields
    foreach ($campaigns as &$camp) {
        // Days left
        $end = new DateTime($camp['END_DATE']);
        $now = new DateTime();
        $interval = $now->diff($end);
        $camp['days_left'] = $interval->invert ? 0 : $interval->days;
        
        // Progress percentage
        $camp['percentage'] = $camp['TARGET_AMOUNT'] > 0 
            ? round(($camp['RAISED_AMOUNT'] / $camp['TARGET_AMOUNT']) * 100) 
            : 0;
    }

    echo json_encode(['campaigns' => $campaigns]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}

