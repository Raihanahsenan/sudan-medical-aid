<?php
session_start();
require 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Login required']);
    exit;
}

$userId = $_SESSION['user_id'];

try {
    // 1. Get User Info
    $stmt = $pdo->prepare("SELECT USER_FULL_NAME, ROLE, CREATED_AT FROM USER WHERE USER_ID = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    $userName = $user ? $user['USER_FULL_NAME'] : 'User';
    $userRole = $user ? $user['ROLE'] : 'donor';
    $joinedDate = $user ? date('F Y', strtotime($user['CREATED_AT'])) : '-';

    // 2. Dashboard Summary Stats
    // Assuming DONATION table has DONOR_ID linked to USER_ID
    // And MEDICAL_CASE table has USER_ID (the submitter)
    
    // Total Donated
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(DONATION_AMOUNT), 0) FROM DONATION WHERE DONOR_ID = ?");
    $stmt->execute([$userId]);
    $totalDonated = $stmt->fetchColumn();

    // Donation Count
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM DONATION WHERE DONOR_ID = ?");
    $stmt->execute([$userId]);
    $donationCount = $stmt->fetchColumn();

    // Cases Submitted
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM MEDICAL_CASE WHERE USER_ID = ?");
    $stmt->execute([$userId]);
    $casesSubmitted = $stmt->fetchColumn();

    // Life Impacted (Total amount raised in cases I supported? Or just my donations? INFO.md says 'same as total_donated')
    $lifeImpacted = $totalDonated; 

    // 3. My Recent Donations
    $stmt = $pdo->prepare("
        SELECT 
            d.DONATION_ID,
            d.DONATION_AMOUNT, 
            d.DONATION_DATE,
            d.DONATION_TYPE,
            COALESCE(mc.CASE_TITLE, c.CAMP_TITLE, 'General Donation') as TITLE
        FROM DONATION d
        LEFT JOIN MEDICAL_CASE mc ON d.CASE_ID = mc.CASE_ID
        LEFT JOIN CAMPAIGN c ON d.CAMP_ID = c.CAMP_ID
        WHERE d.DONOR_ID = ?
        ORDER BY d.DONATION_DATE DESC
        LIMIT 5
    ");
    $stmt->execute([$userId]);
    $recentDonations = $stmt->fetchAll();

    // 4. My Submitted Cases
    $stmt = $pdo->prepare("
        SELECT 
            CASE_ID,
            CASE_TITLE,
            CASE_STATUS,
            CASE_REQ_AMOUNT,
            CASE_COLL_AMOUNT,
            CASE_CREATED_AT
        FROM MEDICAL_CASE
        WHERE USER_ID = ?
        ORDER BY CASE_CREATED_AT DESC
    ");
    $stmt->execute([$userId]);
    $myCases = $stmt->fetchAll();

    echo json_encode([
        'user_name' => $userName,
        'user_role' => $userRole,
        'joined_date' => $joinedDate,
        'stats' => [
            'total_donated' => $totalDonated,
            'donation_count' => $donationCount,
            'cases_submitted' => $casesSubmitted,
            'life_impacted' => $lifeImpacted
        ],
        'donations' => $recentDonations,
        'cases' => $myCases
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
