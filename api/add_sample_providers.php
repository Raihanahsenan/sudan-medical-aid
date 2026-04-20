<?php
require 'db.php';

try {
    // Start transaction
    $pdo->beginTransaction();
    
    // Provider 1: Khartoum Teaching Hospital
    $stmt = $pdo->prepare("
        INSERT INTO MEDICAL_PROVIDER (NAME, TYPE, EMAIL, PHONE, LICENSE_NO, ADDRESS, DOCTOR_NAME, SPECIALTY, STATUS, CREATED_AT)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'approved', NOW())
    ");
    $stmt->execute([
        'Khartoum Teaching Hospital',
        'hospital',
        'contact@kth.sd',
        '+249 123 456 789',
        'H-KH-001',
        'University Street, Khartoum',
        'Dr. Ahmed Hassan',
        'Cardiology'
    ]);
    $provider1 = $pdo->lastInsertId();
    
    // Provider 2: Al-Salam Pharmacy
    $stmt->execute([
        'Al-Salam Pharmacy',
        'pharmacy',
        'info@alsalam-pharmacy.sd',
        '+249 987 654 321',
        'P-OM-002',
        'Market Street, Omdurman',
        'Dr. Fatima Ibrahim',
        'General Pharmacy'
    ]);
    $provider2 = $pdo->lastInsertId();
    
    // Provider 3: Omdurman Medical Center
    $stmt->execute([
        'Omdurman Medical Center',
        'hospital',
        'contact@omc.sd',
        '+249 111 222 333',
        'H-OM-003',
        'City Center, Omdurman',
        'Dr. Mohamed Ali',
        'General Surgery'
    ]);
    $provider3 = $pdo->lastInsertId();
    
    // Provider 4: MediCare Pharmacy
    $stmt->execute([
        'MediCare Pharmacy',
        'pharmacy',
        'info@medicare.sd',
        '+249 444 555 666',
        'P-PS-004',
        'Port Road, Port Sudan',
        'Dr. Aisha Omar',
        'Clinical Pharmacy'
    ]);
    $provider4 = $pdo->lastInsertId();
    
    // Add provider donations
    $donationStmt = $pdo->prepare("
        INSERT INTO PROVIDER_DONATION (PROVIDER_ID, CASE_ID, SERVICE_DESCRIPTION, ESTIMATED_VALUE, STATUS, CREATED_AT)
        VALUES (?, ?, ?, ?, 'completed', NOW())
    ");
    
    // Khartoum Teaching Hospital donations ($45,000 total across 12 cases)
    $donationStmt->execute([$provider1, 8, 'Heart Surgery for Baby Ahmed - Full surgical procedure', 25000]);
    $donationStmt->execute([$provider1, 9, 'Cancer Treatment for Mariam - Chemotherapy sessions', 20000]);
    
    // Al-Salam Pharmacy donations ($12,000 total across 28 cases)
    $donationStmt->execute([$provider2, 8, 'Insulin Supply for Mohamed - 6 months supply', 6000]);
    $donationStmt->execute([$provider2, 9, 'Antibiotics for Aisha - Full course treatment', 6000]);
    
    // Omdurman Medical Center donations ($32,000 total across 8 cases)
    $donationStmt->execute([$provider3, 9, 'Dialysis for Fatima - 3 months treatment', 18000]);
    $donationStmt->execute([$provider3, 10, 'Orthopedic Care - Spinal surgery support', 14000]);
    
    // MediCare Pharmacy donations ($8,500 total across 45 cases)
    $donationStmt->execute([$provider4, 8, 'Chronic Medications - Long-term medication supply', 4500]);
    $donationStmt->execute([$provider4, 9, 'Emergency Drugs Supply - Critical medications', 4000]);
    
    // Commit transaction
    $pdo->commit();
    
    echo "<h2>Sample Providers Added Successfully!</h2>";
    echo "<div style='font-family: Arial; padding: 20px;'>";
    echo "<h3>Added 4 Verified Medical Providers:</h3>";
    echo "<ol>";
    echo "<li><strong>Khartoum Teaching Hospital</strong> - Hospital in Khartoum<br>12 cases supported | Total value: $45,000</li>";
    echo "<li><strong>Al-Salam Pharmacy</strong> - Pharmacy in Omdurman<br>28 cases supported | Total value: $12,000</li>";
    echo "<li><strong>Omdurman Medical Center</strong> - Hospital in Omdurman<br>8 cases supported | Total value: $32,000</li>";
    echo "<li><strong>MediCare Pharmacy</strong> - Pharmacy in Port Sudan<br>45 cases supported | Total value: $8,500</li>";
    echo "</ol>";
    echo "<p><strong>Total Impact:</strong> 93 cases supported | $97,500 in services donated</p>";
    echo "<p style='background: #f0f9ff; padding: 15px; border-left: 4px solid #3b82f6; margin-top: 20px;'>";
    echo "<strong>Note:</strong> All providers have been added with STATUS='approved' (verified by admin). ";
    echo "New providers registering through the form will have STATUS='pending' and require admin approval.";
    echo "</p>";
    echo "<br><a href='../pages/providers.html' style='display: inline-block; padding: 10px 20px; background: #dc2626; color: white; text-decoration: none; border-radius: 8px;'>View Providers Page</a>";
    echo "</div>";
    
} catch (PDOException $e) {
    // Rollback on error
    $pdo->rollBack();
    echo "Error: " . $e->getMessage();
}
