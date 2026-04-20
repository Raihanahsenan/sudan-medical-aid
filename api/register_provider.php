<?php
require 'db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Extract Provider Data
$name = $_POST['name'] ?? '';
$type = $_POST['type'] ?? '';
$license = $_POST['license'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$address = $_POST['address'] ?? '';

// Extract Service Donation Data
$caseId = $_POST['caseId'] ?? '';
$serviceName = $_POST['serviceName'] ?? '';
$serviceType = $_POST['serviceType'] ?? '';
$donationType = $_POST['donationType'] ?? '';
$value = $_POST['value'] ?? 0;

// Extract Doctor Data
$doctorName = $_POST['doctorName'] ?? '';
$specialty = $_POST['specialty'] ?? '';

// Validate required fields
if (!$name || !$type || !$license || !$phone || !$email || !$address || !$doctorName || !$specialty) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required provider information']);
    exit;
}

if (!$caseId || !$serviceName || !$serviceType || !$donationType || !$value) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required service donation details']);
    exit;
}

try {
    // Start transaction
    $pdo->beginTransaction();
    
    // Insert provider
    $stmt = $pdo->prepare("
        INSERT INTO MEDICAL_PROVIDER (NAME, TYPE, EMAIL, PHONE, LICENSE_NO, ADDRESS, DOCTOR_NAME, SPECIALTY, STATUS, CREATED_AT)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())
    ");
    
    $stmt->execute([$name, $type, $email, $phone, $license, $address, $doctorName, $specialty]);
    $providerId = $pdo->lastInsertId();
    
    // Insert provider donation pledge
    $serviceDescription = "$serviceName ($serviceType) - $donationType";
    $stmt = $pdo->prepare("
        INSERT INTO PROVIDER_DONATION (PROVIDER_ID, CASE_ID, SERVICE_DESCRIPTION, ESTIMATED_VALUE, STATUS, CREATED_AT)
        VALUES (?, ?, ?, ?, 'pending', NOW())
    ");
    
    $stmt->execute([$providerId, $caseId, $serviceDescription, $value]);
    
    // Commit transaction
    $pdo->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Application submitted successfully',
        'provider_id' => $providerId
    ]);

} catch (PDOException $e) {
    // Rollback on error
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
