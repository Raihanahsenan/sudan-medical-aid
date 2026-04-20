<?php
require_once 'db.php';

// Update the urgency for the featured cases
$updates = [
    ['id' => 8, 'urgency' => 'high', 'title' => 'Heart Surgery for Baby Ahmed'],
    ['id' => 9, 'urgency' => 'medium', 'title' => 'Dialysis Treatment for Fatima'],
    ['id' => 10, 'urgency' => 'high', 'title' => 'Spinal Surgery for Youssef']
];

echo "Updating case urgency values...\n\n";

foreach ($updates as $update) {
    $stmt = $pdo->prepare("UPDATE MEDICAL_CASE SET CASE_URGENCY = ? WHERE CASE_ID = ?");
    $stmt->execute([$update['urgency'], $update['id']]);
    echo "Updated Case #{$update['id']} ({$update['title']}) -> {$update['urgency']}\n";
}

echo "\nVerifying updates:\n";
$stmt = $pdo->query("SELECT CASE_ID, CASE_TITLE, CASE_URGENCY FROM MEDICAL_CASE WHERE CASE_ID IN (8,9,10)");
$cases = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($cases as $case) {
    echo "Case #{$case['CASE_ID']}: {$case['CASE_TITLE']} - Urgency: {$case['CASE_URGENCY']}\n";
}
?>