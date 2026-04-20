<?php
session_start();
require 'db.php';
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Login required']);
    exit;
}

// Check if user is admin
try {
    $stmt = $pdo->prepare("SELECT ROLE FROM USER WHERE USER_ID = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    if (!$user || $user['ROLE'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Admin access required']);
        exit;
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Authentication error']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$campaignId = $data['campaign_id'] ?? null;
$action = $data['action'] ?? null; // 'approve' or 'reject'

if (!$campaignId || !in_array($action, ['approve', 'reject'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

try {
    // Get admin name
    $adminStmt = $pdo->prepare("SELECT USER_FULL_NAME FROM USER WHERE USER_ID = ?");
    $adminStmt->execute([$_SESSION['user_id']]);
    $admin = $adminStmt->fetch();
    $adminName = $admin['USER_FULL_NAME'];
    
    // Get current campaign status
    $campaignStmt = $pdo->prepare("SELECT STATUS FROM CAMPAIGN WHERE CAMP_ID = ?");
    $campaignStmt->execute([$campaignId]);
    $campaign = $campaignStmt->fetch();
    
    if (!$campaign) {
        http_response_code(404);
        echo json_encode(['error' => 'Campaign not found']);
        exit;
    }
    
    $oldStatus = $campaign['STATUS'];
    $newStatus = ($action === 'approve') ? 'active' : 'rejected';
    
    // Update campaign status
    $updateStmt = $pdo->prepare("
        UPDATE CAMPAIGN 
        SET STATUS = ? 
        WHERE CAMP_ID = ?
    ");
    $updateStmt->execute([$newStatus, $campaignId]);
    
    // Log the change in history (optional - you may want to create a CAMPAIGN_HISTORY table)
    // For now, we'll skip history logging
    
    echo json_encode([
        'message' => 'Campaign ' . ($action === 'approve' ? 'approved' : 'rejected') . ' successfully',
        'new_status' => $newStatus
    ]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
