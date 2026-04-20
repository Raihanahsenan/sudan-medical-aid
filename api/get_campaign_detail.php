<?php
header('Content-Type: application/json');
require_once 'db.php';

$campaignId = $_GET['id'] ?? null;

if (!$campaignId) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Campaign ID is required'
    ]);
    exit;
}

try {
    // Fetch campaign details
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
            WHERE CAMP_ID = ?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$campaignId]);
    $campaign = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$campaign) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Campaign not found'
        ]);
        exit;
    }
    
    // Get donor count
    $donorStmt = $pdo->prepare("
        SELECT COUNT(DISTINCT DONOR_ID) as donor_count 
        FROM DONATION 
        WHERE CAMP_ID = ? AND DONATION_TYPE = 'campaign'
    ");
    $donorStmt->execute([$campaignId]);
    $donorData = $donorStmt->fetch(PDO::FETCH_ASSOC);
    $campaign['donor_count'] = $donorData['donor_count'] ?? 0;
    
    // Get recent donations
    $donationsSql = "SELECT 
                        d.DONATION_ID,
                        d.DONATION_AMOUNT,
                        d.DONATION_DATE,
                        d.IS_ANONYMOUS,
                        u.USER_FULL_NAME as donor_name
                    FROM DONATION d
                    LEFT JOIN USER u ON d.DONOR_ID = u.USER_ID
                    WHERE d.CAMP_ID = ? AND d.DONATION_TYPE = 'campaign'
                    ORDER BY d.DONATION_DATE DESC
                    LIMIT 10";
    
    $donationsStmt = $pdo->prepare($donationsSql);
    $donationsStmt->execute([$campaignId]);
    $donations = $donationsStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format donations with anonymity
    foreach ($donations as &$donation) {
        if ($donation['IS_ANONYMOUS']) {
            $donation['donor_name'] = 'Anonymous';
        }
        
        // Calculate time ago
        $donationTime = strtotime($donation['DONATION_DATE']);
        $currentTime = time();
        $timeDiff = $currentTime - $donationTime;
        
        if ($timeDiff < 3600) {
            $minutes = floor($timeDiff / 60);
            $donation['time_ago'] = $minutes . ' minute' . ($minutes != 1 ? 's' : '') . ' ago';
        } elseif ($timeDiff < 86400) {
            $hours = floor($timeDiff / 3600);
            $donation['time_ago'] = $hours . ' hour' . ($hours != 1 ? 's' : '') . ' ago';
        } else {
            $days = floor($timeDiff / 86400);
            $donation['time_ago'] = $days . ' day' . ($days != 1 ? 's' : '') . ' ago';
        }
    }
    
    echo json_encode([
        'success' => true,
        'campaign' => $campaign,
        'donations' => $donations
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>