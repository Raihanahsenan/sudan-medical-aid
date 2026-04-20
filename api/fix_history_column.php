<?php
require 'db.php';

try {
    // Check if column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM MED_CASE_HISTORY LIKE 'HIS_UPDATED_BY'");
    $columnExists = $stmt->rowCount() > 0;
    
    if (!$columnExists) {
        // Add the missing column
        $pdo->exec("
            ALTER TABLE MED_CASE_HISTORY 
            ADD COLUMN HIS_UPDATED_BY VARCHAR(100) NOT NULL DEFAULT 'System'
            AFTER NEW_VALUE
        ");
        echo "✅ Successfully added HIS_UPDATED_BY column to MED_CASE_HISTORY table<br>";
    } else {
        echo "✅ HIS_UPDATED_BY column already exists<br>";
    }
    
    // Update the trigger to use correct column name
    $pdo->exec("DROP TRIGGER IF EXISTS trg_med_case_audit");
    
    $pdo->exec("
        CREATE TRIGGER trg_med_case_audit
        AFTER UPDATE ON MEDICAL_CASE
        FOR EACH ROW
        BEGIN
            IF NEW.CASE_STATUS <> OLD.CASE_STATUS THEN
                INSERT INTO MED_CASE_HISTORY (
                    FIELD_UPDATED,
                    OLD_VALUE,
                    NEW_VALUE,
                    HIS_UPDATED_AT,
                    HIS_UPDATED_BY,
                    CASE_ID
                ) VALUES (
                    'CASE_STATUS',
                    OLD.CASE_STATUS,
                    NEW.CASE_STATUS,
                    NOW(),
                    'ADMIN',
                    NEW.CASE_ID
                );
            END IF;
            
            IF NEW.CASE_URGENCY <> OLD.CASE_URGENCY THEN
                INSERT INTO MED_CASE_HISTORY (
                    FIELD_UPDATED,
                    OLD_VALUE,
                    NEW_VALUE,
                    HIS_UPDATED_AT,
                    HIS_UPDATED_BY,
                    CASE_ID
                ) VALUES (
                    'CASE_URGENCY',
                    OLD.CASE_URGENCY,
                    NEW.CASE_URGENCY,
                    NOW(),
                    'ADMIN',
                    NEW.CASE_ID
                );
            END IF;
        END
    ");
    
    echo "✅ Successfully updated trigger trg_med_case_audit<br>";
    echo "<br><strong>All fixed! You can now proceed.</strong>";
    
} catch (Exception $e) {
    http_response_code(500);
    echo "❌ Error: " . $e->getMessage();
}
?>
