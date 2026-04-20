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

// Extract Data
$firstName = $_POST['firstName'] ?? '';
$lastName = $_POST['lastName'] ?? '';
$age = $_POST['age'] ?? 0;
$city = $_POST['city'] ?? '';
$gender = $_POST['gender'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phoneNumber'] ?? '';

$caseType = $_POST['caseType'] ?? '';
$title = $_POST['caseTitle'] ?? '';
$description = $_POST['caseDescription'] ?? '';
$urgency = $_POST['caseUrgency'] ?? '';
$reqAmount = $_POST['requiredAmount'] ?? 0;

if (!$firstName || !$title || !$reqAmount || !$caseType) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields']);
    exit;
}

try {
    $pdo->beginTransaction();

    // 1. Create Patient
    // In a real app, we might check if patient exists for this user.
    // For now, always create a new patient record for the case.
    $stmt = $pdo->prepare("
        INSERT INTO PATIENT (USER_ID, FIRST_NAME, LAST_NAME, AGE, CITY, GENDER, PHONE)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$userId, $firstName, $lastName, $age, $city, $gender, $phone]);
    $patientId = $pdo->lastInsertId();

    // 2. Create Medical Case
    $stmt = $pdo->prepare("
        INSERT INTO MEDICAL_CASE (
            PATIENT_ID, USER_ID, CASE_TYPE, 
            CASE_TITLE, CASE_DESCRIPTION, 
            CASE_REQ_AMOUNT, CASE_URGENCY, 
            CASE_STATUS
        ) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')
    ");
    $stmt->execute([
        $patientId, $userId, $caseType,
        $title, $description,
        $reqAmount, $urgency
    ]);
    $caseId = $pdo->lastInsertId();

    // 3. Create Subtype Record
    if ($caseType === 'treatment') {
        $tType = $_POST['treatmentType'] ?? '';
        $specialty = $_POST['specialty'] ?? '';
        $hospitalization = isset($_POST['hospitalization']) ? 1 : 0; // Check checkbox handling
        $duration = $_POST['duration'] ?? '';

        $stmt = $pdo->prepare("
            INSERT INTO TREATMENT (CASE_ID, TREATMENT_TYPE, SPECIALTY, REQUIRES_HOSPITALIZATION, ESTIMATED_DURATION)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$caseId, $tType, $specialty, $hospitalization, $duration]);

    } elseif ($caseType === 'medication') {
        $medName = $_POST['medicationName'] ?? '';
        $dosage = $_POST['dosage'] ?? '';
        $duration = $_POST['medDuration'] ?? ''; // Distinct name to avoid conflict?
        $prescription = isset($_POST['prescription']) ? 1 : 0;
        $hospital = $_POST['hospital'] ?? '';

        $stmt = $pdo->prepare("
            INSERT INTO MEDICATION (CASE_ID, MEDICATION_NAME, DOSAGE, DURATION, HAS_PRESCRIPTION, HOSPITAL_NAME)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$caseId, $medName, $dosage, $duration, $prescription, $hospital]);
    }

    // 4. Handle File Uploads
    // Assuming 'documents' is the file input name
    if (isset($_FILES['documents'])) {
        $uploadDir = 'uploads/cases/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        // Normalize $_FILES array if multiple files
        // But for simplicity let's handle single file or expect simplified array
        // If 'documents' is single file:
        if (!is_array($_FILES['documents']['name'])) {
            $fName = $_FILES['documents']['name'];
            $fTmp = $_FILES['documents']['tmp_name'];
            $fErr = $_FILES['documents']['error'];
            
            if ($fErr === UPLOAD_ERR_OK) {
                $dest = $uploadDir . uniqid() . '_' . basename($fName);
                if (move_uploaded_file($fTmp, $dest)) {
                    $stmt = $pdo->prepare("INSERT INTO MEDICAL_FILE (CASE_ID, FILE_NAME, FILE_PATH, FILE_TYPE) VALUES (?, ?, ?, 'document')");
                    $stmt->execute([$caseId, $fName, $dest]);
                }
            }
        } else {
             // Handle multiple files loop if needed
             // For this MVP, let's assume single file for now or extend logic
        }
    }

    $pdo->commit();
    echo json_encode(['message' => 'Case submitted successfully', 'case_id' => $caseId]);

} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
