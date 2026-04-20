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

$id = $_POST['id'] ?? null;
$action = $_POST['action'] ?? null;

if (!$id || !in_array($action, ['approve', 'reject'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid parameters. Require id and action (approve/reject)']);
    exit;
}

try {
    // Determine new status
    $status = $action === 'approve' ? 'approved' : 'rejected';
    
    // Get current status for history
    $stmt = $pdo->prepare("SELECT CASE_STATUS FROM MEDICAL_CASE WHERE CASE_ID = ?");
    $stmt->execute([$id]);
    $currentCase = $stmt->fetch();
    
    if (!$currentCase) {
        http_response_code(404);
        echo json_encode(['error' => 'Case not found']);
        exit;
    }
    
    // Update case status
    $stmt = $pdo->prepare("UPDATE MEDICAL_CASE SET CASE_STATUS = ? WHERE CASE_ID = ?");
    $stmt->execute([$status, $id]);
    
    // The trigger will automatically log to MED_CASE_HISTORY, but we can also manually insert if needed
    // Insert history record manually to ensure admin tracking
    $adminName = $_SESSION['user_name'] ?? 'Admin';
    $stmt = $pdo->prepare("
        INSERT INTO MED_CASE_HISTORY 
        (FIELD_UPDATED, OLD_VALUE, NEW_VALUE, HIS_UPDATED_BY, CASE_ID) 
        VALUES ('CASE_STATUS', ?, ?, ?, ?)
    ");
    $stmt->execute([$currentCase['CASE_STATUS'], $status, $adminName, $id]);
    
    echo json_encode([
        'success' => true,
        'message' => "Case {$action}d successfully",
        'case_id' => $id,
        'new_status' => $status
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
