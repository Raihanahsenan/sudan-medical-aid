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
    // Get counts by status
    $stmt = $pdo->query("
        SELECT 
            COUNT(CASE WHEN STATUS = 'pending' THEN 1 END) as pending,
            COUNT(CASE WHEN STATUS = 'active' THEN 1 END) as active,
            COUNT(CASE WHEN STATUS = 'rejected' THEN 1 END) as rejected,
            COUNT(CASE WHEN STATUS = 'completed' THEN 1 END) as completed,
            COUNT(*) as total
        FROM CAMPAIGN
    ");
    
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode($stats);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
