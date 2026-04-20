<?php
session_start();
require 'db.php';
header('Content-Type: application/json');

// Check authentication
// Assuming organization role is required? Or just any logged in user?
// For now, let's require login.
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

// Handle File Upload
$coverImage = null;
if (isset($_FILES['media']) && $_FILES['media']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
    
    $fileName = uniqid() . '_' . basename($_FILES['media']['name']);
    $uploadFile = $uploadDir . $fileName;
    
    if (move_uploaded_file($_FILES['media']['tmp_name'], $uploadFile)) {
        $coverImage = $uploadFile;
    }
}

// Extract Data
$orgName = $_POST['orgName'] ?? '';
$orgType = $_POST['orgType'] ?? '';
$orgNum = $_POST['orgNum'] ?? '';
$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$targetAmount = $_POST['targetAmount'] ?? 0;
$targetPeople = $_POST['targetPeople'] ?? 0;
$startDate = $_POST['startDate'] ?? '';
$endDate = $_POST['endDate'] ?? '';

// Validate (Basic)
if (!$orgName || !$title || !$targetAmount || !$startDate || !$endDate) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields']);
    exit;
}

try {
    // Check if organization exists and has verified campaigns before
    $orgCheckStmt = $pdo->prepare("
        SELECT COUNT(*) as verified_campaigns 
        FROM CAMPAIGN 
        WHERE ORG_REG_NUM = ? AND STATUS = 'active'
    ");
    $orgCheckStmt->execute([$orgNum]);
    $orgCheck = $orgCheckStmt->fetch();
    
    // If organization has verified campaigns before, auto-approve
    // Otherwise, set to pending for admin review
    $campaignStatus = ($orgCheck['verified_campaigns'] > 0) ? 'active' : 'pending';
    
    $stmt = $pdo->prepare("
        INSERT INTO CAMPAIGN (
            ORG_NAME, ORG_TYPE, ORG_REG_NUM, 
            CAMP_TITLE, CAMP_DESC, 
            TARGET_AMOUNT, TARGET_PEOPLE, 
            START_DATE, END_DATE, 
            COVER_IMAGE, STATUS
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $orgName, $orgType, $orgNum,
        $title, $description,
        $targetAmount, $targetPeople,
        $startDate, $endDate,
        $coverImage,
        $campaignStatus
    ]);

    $message = ($campaignStatus === 'active') 
        ? 'Campaign created and published successfully!' 
        : 'Campaign submitted for admin review. You will be notified once approved.';
    
    echo json_encode([
        'message' => $message,
        'status' => $campaignStatus
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
