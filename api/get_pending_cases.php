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
    // Get all pending cases with patient info
    $stmt = $pdo->query("
        SELECT 
            mc.CASE_ID,
            mc.CASE_TITLE,
            mc.CASE_DESCRIPTION,
            mc.CASE_TYPE,
            mc.CASE_REQ_AMOUNT,
            mc.CASE_URGENCY,
            mc.CASE_CREATED_AT,
            mc.CASE_STATUS,
            CONCAT(p.FIRST_NAME, ' ', p.LAST_NAME) AS patient_name,
            p.AGE AS PAT_AGE,
            p.GENDER AS PAT_GENDER,
            p.CITY AS PAT_CITY,
            p.PHONE AS PAT_PHONE_NO,
            u.USER_EMAIL AS submitter_email,
            t.SPECIALTY,
            t.TREATMENT_TYPE,
            m.MEDICATION_NAME
        FROM MEDICAL_CASE mc
        JOIN PATIENT p ON mc.PATIENT_ID = p.PATIENT_ID
        JOIN USER u ON mc.USER_ID = u.USER_ID
        LEFT JOIN TREATMENT t ON mc.CASE_ID = t.CASE_ID
        LEFT JOIN MEDICATION m ON mc.CASE_ID = m.CASE_ID
        WHERE mc.CASE_STATUS = 'pending'
        ORDER BY mc.CASE_CREATED_AT DESC
    ");
    
    $cases = $stmt->fetchAll();
    
    echo json_encode(['cases' => $cases]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
