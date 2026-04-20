<?php
require 'db.php';
header('Content-Type: application/json');

try {
    // Basic fetch of active/approved cases
    $stmt = $pdo->query("
        SELECT 
            mc.CASE_ID, 
            mc.CASE_TITLE, 
            mc.CASE_DESCRIPTION, 
            mc.CASE_REQ_AMOUNT, 
            mc.CASE_COLL_AMOUNT, 
            mc.CASE_URGENCY,
            mc.CASE_TYPE,
            mc.CASE_STATUS,
            mc.CASE_CREATED_AT,
            p.CITY,
            p.AGE,
            p.GENDER
            -- Ideally fetch one image if exists
        FROM MEDICAL_CASE mc
        JOIN PATIENT p ON mc.PATIENT_ID = p.PATIENT_ID
        WHERE mc.CASE_STATUS = 'approved' OR mc.CASE_STATUS = 'pending' -- Show pending for demo
        ORDER BY mc.CASE_CREATED_AT DESC
    ");
    
    $cases = $stmt->fetchAll();
    
    foreach ($cases as &$case) {
        $case['percentage'] = $case['CASE_REQ_AMOUNT'] > 0 
            ? round(($case['CASE_COLL_AMOUNT'] / $case['CASE_REQ_AMOUNT']) * 100) 
            : 0;
            
        // Mock image for now if no file linked
        $case['image'] = './assets/case-child.jpg'; // Default
    }

    echo json_encode(['cases' => $cases]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
