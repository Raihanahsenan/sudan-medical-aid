<?php
require 'db.php';
header('Content-Type: application/json');

try {
    // Fetch approved providers with their donation statistics
    $stmt = $pdo->query("
        SELECT 
            p.PROVIDER_ID,
            p.NAME, 
            p.TYPE, 
            p.CITY,
            p.SPECIALTY,
            p.STATUS,
            COALESCE(COUNT(DISTINCT pd.CASE_ID), 0) as cases,
            COALESCE(SUM(pd.ESTIMATED_VALUE), 0) as value
        FROM MEDICAL_PROVIDER p
        LEFT JOIN PROVIDER_DONATION pd ON p.PROVIDER_ID = pd.PROVIDER_ID AND pd.STATUS = 'completed'
        WHERE p.STATUS = 'approved'
        GROUP BY p.PROVIDER_ID
        ORDER BY p.CREATED_AT DESC
    ");
    
    $providers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get individual services for each provider
    foreach ($providers as &$provider) {
        $servicesStmt = $pdo->prepare("
            SELECT DISTINCT SERVICE_DESCRIPTION 
            FROM PROVIDER_DONATION 
            WHERE PROVIDER_ID = ? AND STATUS = 'completed'
            LIMIT 3
        ");
        $servicesStmt->execute([$provider['PROVIDER_ID']]);
        $services = $servicesStmt->fetchAll(PDO::FETCH_COLUMN);
        
        $provider['services'] = !empty($services) ? $services : [$provider['SPECIALTY']];
        $provider['city'] = $provider['CITY'] ?? '';
    }

    echo json_encode(['providers' => $providers]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
