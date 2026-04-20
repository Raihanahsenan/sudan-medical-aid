<?php
session_start();
require 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Login required']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$userId = $_SESSION['user_id'];
$amount = $_POST['amount'] ?? 0;
// Type: 'case', 'campaign', 'general'
// For general, type might be inferred or explicit.
// The form might send specific case_id or camp_id.

$caseId = $_POST['case_id'] ?? null;
$campId = $_POST['camp_id'] ?? null;

$type = 'general';
if ($caseId) $type = 'case';
elseif ($campId) $type = 'campaign';

if ($amount <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid amount']);
    exit;
}

try {
    $pdo->beginTransaction();

    // 1. Insert Donation
    $stmt = $pdo->prepare("
        INSERT INTO DONATION (DONOR_ID, CASE_ID, CAMP_ID, DONATION_TYPE, DONATION_AMOUNT)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$userId, $caseId, $campId, $type, $amount]);
    $donationId = $pdo->lastInsertId();

    // 2. Update Case/Campaign Funds
    if ($type === 'case') {
        $stmt = $pdo->prepare("UPDATE MEDICAL_CASE SET CASE_COLL_AMOUNT = CASE_COLL_AMOUNT + ? WHERE CASE_ID = ?");
        $stmt->execute([$amount, $caseId]);
        
        // Check if fully funded?
        // Logic to update status to 'funded' if goal reached could go here.
        // For now, let's keep it simple.

    } elseif ($type === 'campaign') {
        $stmt = $pdo->prepare("UPDATE CAMPAIGN SET RAISED_AMOUNT = RAISED_AMOUNT + ? WHERE CAMP_ID = ?");
        $stmt->execute([$amount, $campId]);
    }

    $pdo->commit();
    echo json_encode(['message' => 'Donation successful', 'donation_id' => $donationId]);

} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
