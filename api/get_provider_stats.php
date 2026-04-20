<?php
require 'db.php';
header('Content-Type: application/json');

try {
    // Get total value of all provider donations
    $stmt = $pdo->query("
        SELECT 
            COALESCE(SUM(ESTIMATED_VALUE), 0) as total_value,
            COUNT(DISTINCT PROVIDER_ID) as total_providers,
            COUNT(*) as total_donations
        FROM PROVIDER_DONATION
        WHERE STATUS = 'completed'
    ");
    
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'stats' => [
            'total_value' => floatval($stats['total_value']),
            'total_providers' => intval($stats['total_providers']),
            'total_donations' => intval($stats['total_donations'])
        ]
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Database error: ' . $e->getMessage()
    ]);
}
