<?php
header('Content-Type: application/json');
require_once 'db.php';

try {
    // Fetch 3 featured cases for home page (urgent cases with highest need)
    $sql = "SELECT 
                mc.CASE_ID,
                mc.CASE_TITLE,
                mc.CASE_DESCRIPTION,
                mc.CASE_REQ_AMOUNT,
                mc.CASE_COLL_AMOUNT,
                mc.CASE_URGENCY,
                mc.CASE_TYPE,
                mc.CASE_STATUS,
                mc.CASE_CREATED_AT,
                p.FIRST_NAME,
                p.LAST_NAME,
                p.AGE,
                p.CITY,
                p.GENDER,
                ROUND((mc.CASE_COLL_AMOUNT / mc.CASE_REQ_AMOUNT) * 100, 2) as percentage,
                DATEDIFF(DATE_ADD(mc.CASE_CREATED_AT, INTERVAL 30 DAY), CURDATE()) as days_left
            FROM MEDICAL_CASE mc
            JOIN PATIENT p ON mc.PATIENT_ID = p.PATIENT_ID
            WHERE mc.CASE_STATUS = 'approved'
            AND mc.CASE_COLL_AMOUNT < mc.CASE_REQ_AMOUNT
            ORDER BY 
                CASE mc.CASE_URGENCY
                    WHEN 'critical' THEN 1
                    WHEN 'high' THEN 2
                    WHEN 'medium' THEN 3
                    WHEN 'low' THEN 4
                END,
                mc.CASE_CREATED_AT DESC
            LIMIT 3";
    
    $stmt = $pdo->query($sql);
    $cases = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get donor count for each case
    foreach ($cases as &$case) {
        $donorStmt = $pdo->prepare("
            SELECT COUNT(DISTINCT DONOR_ID) as donor_count 
            FROM DONATION 
            WHERE CASE_ID = ? AND DONATION_TYPE = 'case'
        ");
        $donorStmt->execute([$case['CASE_ID']]);
        $donorData = $donorStmt->fetch(PDO::FETCH_ASSOC);
        $case['donor_count'] = $donorData['donor_count'] ?? 0;
        
        // Format patient name
        $case['patient_name'] = trim($case['FIRST_NAME'] . ' ' . $case['LAST_NAME']);
        if (empty($case['patient_name'])) {
            $case['patient_name'] = $case['FIRST_NAME'];
        }
    }
    
    echo json_encode([
        'success' => true,
        'cases' => $cases
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>