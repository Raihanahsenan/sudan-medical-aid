<?php
session_start();
require 'db.php';
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Login required']);
    exit;
}

// Check if user is admin
try {
    $stmt = $pdo->prepare("SELECT ROLE FROM USER WHERE USER_ID = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    if (!$user || $user['ROLE'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Admin access required']);
        exit;
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Authentication error']);
    exit;
}

try {
    $stmt = $pdo->prepare("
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
            CREATED_AT,
            DATEDIFF(END_DATE, START_DATE) as duration_days
        FROM CAMPAIGN
        WHERE STATUS = 'pending'
        ORDER BY CREATED_AT DESC
    ");
    
    $stmt->execute();
    $campaigns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['campaigns' => $campaigns]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
