<?php
require 'db.php';

echo "<h2>Adding Sample Medical Cases</h2>";

try {
    $pdo->beginTransaction();
    
    // First, we need a user and patient
    // Check if we have users
    $stmt = $pdo->query("SELECT USER_ID FROM USER LIMIT 1");
    $user = $stmt->fetch();
    
    if (!$user) {
        throw new Exception("No users found. Please run create_admin.php first.");
    }
    
    $userId = $user['USER_ID'];
    
    // Create sample patients and cases
    $cases = [
        [
            'first_name' => 'Ahmed',
            'last_name' => 'Mohamed',
            'age' => 45,
            'city' => 'Khartoum',
            'gender' => 'male',
            'phone' => '+249912345678',
            'case_title' => 'Urgent Kidney Dialysis Treatment',
            'case_description' => 'Patient needs regular dialysis treatment for chronic kidney disease. Currently undergoing treatment twice a week but struggling to afford the costs.',
            'case_req_amount' => 150000,
            'case_urgency' => 'high',
            'case_type' => 'treatment',
            'treatment_type' => 'Dialysis',
            'specialty' => 'Nephrology',
            'requires_hosp' => 1,
            'estimated_duration' => '6 months'
        ],
        [
            'first_name' => 'Fatima',
            'last_name' => 'Ibrahim',
            'age' => 8,
            'city' => 'Omdurman',
            'gender' => 'female',
            'phone' => '+249923456789',
            'case_title' => 'Heart Surgery for Young Child',
            'case_description' => 'Young girl diagnosed with congenital heart defect requiring urgent surgical intervention. Family cannot afford the procedure costs.',
            'case_req_amount' => 350000,
            'case_urgency' => 'critical',
            'case_type' => 'treatment',
            'treatment_type' => 'Cardiac Surgery',
            'specialty' => 'Cardiology',
            'requires_hosp' => 1,
            'estimated_duration' => '2 months'
        ],
        [
            'first_name' => 'Omar',
            'last_name' => 'Hassan',
            'age' => 62,
            'city' => 'Port Sudan',
            'gender' => 'male',
            'phone' => '+249934567890',
            'case_title' => 'Cancer Medication Supply',
            'case_description' => 'Patient diagnosed with stage 2 cancer requires continuous medication. Needs help covering the medication costs for the next 3 months.',
            'case_req_amount' => 120000,
            'case_urgency' => 'medium',
            'case_type' => 'medication',
            'medication_name' => 'Chemotherapy drugs',
            'dosage' => 'As prescribed by oncologist',
            'duration' => '3 months',
            'has_prescription' => 1,
            'hospital_name' => 'Port Sudan Hospital'
        ],
        [
            'first_name' => 'Aisha',
            'last_name' => 'Ali',
            'age' => 35,
            'city' => 'Kassala',
            'gender' => 'female',
            'phone' => '+249945678901',
            'case_title' => 'Diabetes Medication and Insulin',
            'case_description' => 'Patient with type 1 diabetes needs regular insulin supply and monitoring equipment. Cannot afford the monthly medication costs.',
            'case_req_amount' => 80000,
            'case_urgency' => 'medium',
            'case_type' => 'medication',
            'medication_name' => 'Insulin and diabetes medication',
            'dosage' => 'Daily as prescribed',
            'duration' => '6 months',
            'has_prescription' => 1,
            'hospital_name' => 'Kassala Teaching Hospital'
        ],
        [
            'first_name' => 'Mahmoud',
            'last_name' => 'Ahmed',
            'age' => 28,
            'city' => 'Khartoum',
            'gender' => 'male',
            'phone' => '+249956789012',
            'case_title' => 'Orthopedic Surgery After Accident',
            'case_description' => 'Patient suffered severe leg fracture in an accident and requires orthopedic surgery. Currently unable to work and needs financial assistance.',
            'case_req_amount' => 200000,
            'case_urgency' => 'high',
            'case_type' => 'treatment',
            'treatment_type' => 'Orthopedic Surgery',
            'specialty' => 'Orthopedics',
            'requires_hosp' => 1,
            'estimated_duration' => '1 month'
        ]
    ];
    
    foreach ($cases as $case) {
        // Insert patient
        $stmt = $pdo->prepare("
            INSERT INTO PATIENT (USER_ID, FIRST_NAME, LAST_NAME, AGE, CITY, GENDER, PHONE)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $userId,
            $case['first_name'],
            $case['last_name'],
            $case['age'],
            $case['city'],
            $case['gender'],
            $case['phone']
        ]);
        $patientId = $pdo->lastInsertId();
        
        // Insert medical case
        $stmt = $pdo->prepare("
            INSERT INTO MEDICAL_CASE (PATIENT_ID, USER_ID, CASE_TYPE, CASE_TITLE, CASE_DESCRIPTION, 
                                      CASE_REQ_AMOUNT, CASE_URGENCY, CASE_STATUS)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'approved')
        ");
        $stmt->execute([
            $patientId,
            $userId,
            $case['case_type'],
            $case['case_title'],
            $case['case_description'],
            $case['case_req_amount'],
            $case['case_urgency']
        ]);
        $caseId = $pdo->lastInsertId();
        
        // Insert subtype (treatment or medication)
        if ($case['case_type'] === 'treatment') {
            $stmt = $pdo->prepare("
                INSERT INTO TREATMENT (CASE_ID, TREATMENT_TYPE, SPECIALTY, REQUIRES_HOSPITALIZATION, ESTIMATED_DURATION)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $caseId,
                $case['treatment_type'],
                $case['specialty'],
                $case['requires_hosp'],
                $case['estimated_duration']
            ]);
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO MEDICATION (CASE_ID, MEDICATION_NAME, DOSAGE, DURATION, HAS_PRESCRIPTION, HOSPITAL_NAME)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $caseId,
                $case['medication_name'],
                $case['dosage'],
                $case['duration'],
                $case['has_prescription'],
                $case['hospital_name']
            ]);
        }
        
        echo "<p>✅ Added case: <strong>{$case['case_title']}</strong> for {$case['first_name']} {$case['last_name']}</p>";
    }
    
    $pdo->commit();
    
    echo "<h3 style='color: green;'>Success! Added " . count($cases) . " medical cases.</h3>";
    echo "<p><a href='../pages/cases.html'>View Cases Page</a></p>";
    echo "<p><a href='../index.html'>Back to Home</a></p>";
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
