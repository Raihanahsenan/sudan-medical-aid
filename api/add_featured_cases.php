<?php
require_once 'db.php';

try {
    // Get a default user ID for patients (use first available user or admin)
    $userStmt = $pdo->query("SELECT USER_ID FROM USER LIMIT 1");
    $user = $userStmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        echo "No users found in database. Please create a user first.\n";
        exit;
    }
    
    $defaultUserId = $user['USER_ID'];
    echo "Using USER_ID: $defaultUserId for patients\n";
    
    // Add 3 urgent medical cases for home page
    
    // Check if they already exist
    $checkStmt = $pdo->query("SELECT COUNT(*) FROM MEDICAL_CASE WHERE CASE_TITLE LIKE '%Baby Ahmed%' OR CASE_TITLE LIKE '%Fatima%' OR CASE_TITLE LIKE '%Youssef%'");
    $existingCount = $checkStmt->fetchColumn();
    
    if ($existingCount >= 3) {
        echo "Featured cases already exist. Updating...\n";
        
        // Update existing cases
        $cases = [
            [
                'title' => 'Heart Surgery for Baby Ahmed',
                'description' => 'Baby Ahmed needs urgent heart surgery to correct a congenital defect. Your support can give him a chance at a healthy life.',
                'required' => 15000,
                'collected' => 8750,
                'urgency' => 'urgent',
                'type' => 'cardiac',
                'patient_name' => 'Ahmed',
                'age' => 1,
                'city' => 'Khartoum',
                'gender' => 'Male'
            ],
            [
                'title' => 'Dialysis Treatment for Fatima',
                'description' => 'Fatima is a mother of three who requires ongoing dialysis treatment. Help her continue receiving life-saving care.',
                'required' => 8000,
                'collected' => 5200,
                'urgency' => 'moderate',
                'type' => 'nephrology',
                'patient_name' => 'Fatima',
                'age' => 45,
                'city' => 'Omdurman',
                'gender' => 'Female'
            ],
            [
                'title' => 'Spinal Surgery for Youssef',
                'description' => 'Youssef was injured in an accident and needs spinal surgery. Help him walk again and return to his family.',
                'required' => 12000,
                'collected' => 3600,
                'urgency' => 'urgent',
                'type' => 'orthopedic',
                'patient_name' => 'Youssef',
                'age' => 28,
                'city' => 'Khartoum',
                'gender' => 'Male'
            ]
        ];
        
        foreach ($cases as $case) {
            // Check if patient exists
            $patientStmt = $pdo->prepare("SELECT PATIENT_ID FROM PATIENT WHERE FIRST_NAME = ? AND AGE = ? AND CITY = ?");
            $patientStmt->execute([$case['patient_name'], $case['age'], $case['city']]);
            $patient = $patientStmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$patient) {
                // Create patient
                $insertPatient = $pdo->prepare("INSERT INTO PATIENT (USER_ID, FIRST_NAME, LAST_NAME, AGE, GENDER, CITY, PHONE) VALUES (?, ?, '', ?, ?, ?, '')");
                $insertPatient->execute([$defaultUserId, $case['patient_name'], $case['age'], $case['gender'], $case['city']]);
                $patientId = $pdo->lastInsertId();
            } else {
                $patientId = $patient['PATIENT_ID'];
            }
            
            // Update or insert case
            $checkCase = $pdo->prepare("SELECT CASE_ID FROM MEDICAL_CASE WHERE CASE_TITLE = ?");
            $checkCase->execute([$case['title']]);
            $existingCase = $checkCase->fetch(PDO::FETCH_ASSOC);
            
            if ($existingCase) {
                $updateCase = $pdo->prepare("
                    UPDATE MEDICAL_CASE 
                    SET CASE_DESCRIPTION = ?, 
                        CASE_REQ_AMOUNT = ?, 
                        CASE_COLL_AMOUNT = ?,
                        CASE_URGENCY = ?,
                        CASE_TYPE = 'treatment',
                        PATIENT_ID = ?,
                        CASE_STATUS = 'approved'
                    WHERE CASE_ID = ?
                ");
                $updateCase->execute([
                    $case['description'],
                    $case['required'],
                    $case['collected'],
                    $case['urgency'],
                    $patientId,
                    $existingCase['CASE_ID']
                ]);
                echo "Updated case: " . $case['title'] . "\n";
            } else {
                $insertCase = $pdo->prepare("
                    INSERT INTO MEDICAL_CASE (
                        PATIENT_ID,
                        USER_ID,
                        CASE_TITLE,
                        CASE_DESCRIPTION,
                        CASE_REQ_AMOUNT,
                        CASE_COLL_AMOUNT,
                        CASE_URGENCY,
                        CASE_TYPE,
                        CASE_STATUS
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, 'treatment', 'approved')
                ");
                $insertCase->execute([
                    $patientId,
                    $defaultUserId,
                    $case['title'],
                    $case['description'],
                    $case['required'],
                    $case['collected'],
                    $case['urgency']
                ]);
                echo "Created case: " . $case['title'] . "\n";
            }
        }
    } else {
        echo "Creating new featured cases...\n";
        
        // Create cases (same logic as update)
        $cases = [
            [
                'title' => 'Heart Surgery for Baby Ahmed',
                'description' => 'Baby Ahmed needs urgent heart surgery to correct a congenital defect. Your support can give him a chance at a healthy life.',
                'required' => 15000,
                'collected' => 8750,
                'urgency' => 'urgent',
                'type' => 'cardiac',
                'patient_name' => 'Ahmed',
                'age' => 1,
                'city' => 'Khartoum',
                'gender' => 'Male'
            ],
            [
                'title' => 'Dialysis Treatment for Fatima',
                'description' => 'Fatima is a mother of three who requires ongoing dialysis treatment. Help her continue receiving life-saving care.',
                'required' => 8000,
                'collected' => 5200,
                'urgency' => 'moderate',
                'type' => 'nephrology',
                'patient_name' => 'Fatima',
                'age' => 45,
                'city' => 'Omdurman',
                'gender' => 'Female'
            ],
            [
                'title' => 'Spinal Surgery for Youssef',
                'description' => 'Youssef was injured in an accident and needs spinal surgery. Help him walk again and return to his family.',
                'required' => 12000,
                'collected' => 3600,
                'urgency' => 'urgent',
                'type' => 'orthopedic',
                'patient_name' => 'Youssef',
                'age' => 28,
                'city' => 'Khartoum',
                'gender' => 'Male'
            ]
        ];
        
        foreach ($cases as $case) {
            // Create patient
            $insertPatient = $pdo->prepare("INSERT INTO PATIENT (USER_ID, FIRST_NAME, LAST_NAME, AGE, GENDER, CITY, PHONE) VALUES (?, ?, '', ?, ?, ?, '')");
            $insertPatient->execute([$defaultUserId, $case['patient_name'], $case['age'], $case['gender'], $case['city']]);
            $patientId = $pdo->lastInsertId();
            
            // Create case
            $insertCase = $pdo->prepare("
                INSERT INTO MEDICAL_CASE (
                    PATIENT_ID,
                    USER_ID,
                    CASE_TITLE,
                    CASE_DESCRIPTION,
                    CASE_REQ_AMOUNT,
                    CASE_COLL_AMOUNT,
                    CASE_URGENCY,
                    CASE_TYPE,
                    CASE_STATUS
                ) VALUES (?, ?, ?, ?, ?, ?, ?, 'treatment', 'approved')
            ");
            $insertCase->execute([
                $patientId,
                $defaultUserId,
                $case['title'],
                $case['description'],
                $case['required'],
                $case['collected'],
                $case['urgency']
            ]);
            echo "Created case: " . $case['title'] . " (ID: " . $pdo->lastInsertId() . ")\n";
        }
    }
    
    echo "\nFeatured cases setup complete!\n";
    
    // Display cases
    $stmt = $pdo->query("
        SELECT mc.*, p.FIRST_NAME, p.AGE, p.CITY
        FROM MEDICAL_CASE mc
        JOIN PATIENT p ON mc.PATIENT_ID = p.PATIENT_ID
        WHERE mc.CASE_TITLE IN (
            'Heart Surgery for Baby Ahmed',
            'Dialysis Treatment for Fatima',
            'Spinal Surgery for Youssef'
        )
        ORDER BY mc.CASE_ID
    ");
    $cases = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "\nCreated/Updated Cases:\n";
    foreach ($cases as $case) {
        echo "ID: " . $case['CASE_ID'] . " - " . $case['CASE_TITLE'] . "\n";
        echo "  Patient: " . $case['FIRST_NAME'] . ", " . $case['AGE'] . " years, " . $case['CITY'] . "\n";
        echo "  Required: $" . number_format($case['CASE_REQ_AMOUNT'], 2) . "\n";
        echo "  Collected: $" . number_format($case['CASE_COLL_AMOUNT'], 2) . "\n";
        echo "  Type: " . $case['CASE_TYPE'] . " | Urgency: " . $case['CASE_URGENCY'] . "\n";
        echo "---\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>