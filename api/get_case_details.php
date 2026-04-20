<?php
require 'db.php';
header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'Case ID required']);
    exit;
}

$caseId = $_GET['id'];

try {
    // Fetch case details
    $stmt = $pdo->prepare("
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
            p.PATIENT_ID,
            p.FIRST_NAME,
            p.LAST_NAME,
            p.CITY,
            p.AGE,
            p.GENDER
        FROM MEDICAL_CASE mc
        JOIN PATIENT p ON mc.PATIENT_ID = p.PATIENT_ID
        WHERE mc.CASE_ID = ?
    ");
    
    $stmt->execute([$caseId]);
    $case = $stmt->fetch();
    
    if (!$case) {
        echo json_encode(['error' => 'Case not found']);
        exit;
    }
    
    // Add computed fields
    $case['PATIENT_NAME'] = $case['FIRST_NAME'] . ' ' . $case['LAST_NAME'];
    $case['LOCATION'] = $case['CITY'];
    $case['CASE_DESC'] = $case['CASE_DESCRIPTION'];
    $case['REQUESTED_AMOUNT'] = $case['CASE_REQ_AMOUNT'];
    $case['COLLECTED_AMOUNT'] = $case['CASE_COLL_AMOUNT'];
    $case['CASE_CATEGORY'] = 'Medical';
    $case['COVER_IMAGE'] = './assets/case-child.jpg'; // Default image
    
    // Calculate end date (30 days from creation for now)
    $createdDate = new DateTime($case['CASE_CREATED_AT']);
    $endDate = clone $createdDate;
    $endDate->modify('+30 days');
    $case['END_DATE'] = $endDate->format('Y-m-d H:i:s');
    $case['START_DATE'] = $case['CASE_CREATED_AT'];
    
    // Add target people (could be from database if column exists)
    $case['TARGET_PEOPLE'] = 500;
    
    // Fetch donations for this case
    $donationsStmt = $pdo->prepare("
        SELECT 
            d.DONATION_ID,
            d.DONATION_AMOUNT as AMOUNT,
            d.DONATION_DATE,
            d.DONOR_ID,
            d.IS_ANONYMOUS,
            u.USER_FULL_NAME as DONOR_NAME
        FROM DONATION d
        LEFT JOIN USER u ON d.DONOR_ID = u.USER_ID
        WHERE d.CASE_ID = ? AND d.DONATION_TYPE = 'case'
        ORDER BY d.DONATION_DATE DESC
        LIMIT 20
    ");
    $donationsStmt->execute([$caseId]);
    $donations = $donationsStmt->fetchAll();
    
    echo json_encode([
        'case' => $case,
        'donations' => $donations
    ]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
