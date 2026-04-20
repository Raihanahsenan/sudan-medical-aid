<?php
session_start();
require 'db.php';
header('Content-Type: application/json');

// Check admin auth
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Admin access required']);
    exit;
}

try {
    // Get counts by status
    $stmt = $pdo->query("
        SELECT 
            SUM(CASE WHEN CASE_STATUS = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN CASE_STATUS = 'approved' THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN CASE_STATUS = 'rejected' THEN 1 ELSE 0 END) as rejected,
            SUM(CASE WHEN CASE_STATUS = 'completed' THEN 1 ELSE 0 END) as completed
        FROM MEDICAL_CASE
    ");
    $stats = $stmt->fetch();
    
    echo json_encode(['stats' => $stats]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
