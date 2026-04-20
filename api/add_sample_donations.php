<?php
require_once 'db.php';

try {
    // Get the Cholera campaign ID
    $stmt = $pdo->query("SELECT CAMP_ID FROM CAMPAIGN WHERE CAMP_TITLE LIKE '%Cholera%' LIMIT 1");
    $campaign = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$campaign) {
        echo "Cholera campaign not found!\n";
        exit;
    }
    
    $campaignId = $campaign['CAMP_ID'];
    echo "Adding sample donations to Campaign ID: $campaignId\n\n";
    
    // Get some user IDs to use as donors
    $usersStmt = $pdo->query("SELECT USER_ID FROM USER LIMIT 5");
    $users = $usersStmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($users) === 0) {
        echo "No users found. Creating sample users...\n";
        
        // Create sample users
        $sampleUsers = [
            ['Ahmed M.', 'ahmed@example.com'],
            ['Sarah K.', 'sarah@example.com'],
            ['Omar H.', 'omar@example.com'],
            ['Fatima A.', 'fatima@example.com']
        ];
        
        foreach ($sampleUsers as $user) {
            $insertUser = $pdo->prepare("INSERT INTO USER (USER_FULL_NAME, USER_EMAIL, USER_PASSWORD, ROLE) VALUES (?, ?, ?, 'donor')");
            $insertUser->execute([$user[0], $user[1], password_hash('password123', PASSWORD_DEFAULT)]);
        }
        
        // Fetch the new users
        $usersStmt = $pdo->query("SELECT USER_ID FROM USER LIMIT 5");
        $users = $usersStmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Sample donations
    $donations = [
        ['amount' => 500, 'hours_ago' => 2, 'anonymous' => 0],
        ['amount' => 250, 'hours_ago' => 5, 'anonymous' => 0],
        ['amount' => 1000, 'hours_ago' => 24, 'anonymous' => 1],
        ['amount' => 100, 'hours_ago' => 48, 'anonymous' => 0],
        ['amount' => 350, 'hours_ago' => 72, 'anonymous' => 0],
    ];
    
    foreach ($donations as $index => $donation) {
        if ($index >= count($users)) break;
        
        $donorId = $users[$index]['USER_ID'];
        $donationDate = date('Y-m-d H:i:s', time() - ($donation['hours_ago'] * 3600));
        
        $insertDonation = $pdo->prepare("
            INSERT INTO DONATION (DONOR_ID, CAMP_ID, DONATION_TYPE, DONATION_AMOUNT, DONATION_DATE, IS_ANONYMOUS)
            VALUES (?, ?, 'campaign', ?, ?, ?)
        ");
        
        $insertDonation->execute([
            $donorId,
            $campaignId,
            $donation['amount'],
            $donationDate,
            $donation['anonymous']
        ]);
        
        echo "Added donation: $" . $donation['amount'] . " from " . ($donation['anonymous'] ? 'Anonymous' : 'User ' . $donorId) . "\n";
    }
    
    echo "\nSuccessfully added " . count($donations) . " sample donations!\n";
    
    // Update campaign raised amount
    $totalRaised = 87500; // Keep the original amount
    $updateCampaign = $pdo->prepare("UPDATE CAMPAIGN SET RAISED_AMOUNT = ? WHERE CAMP_ID = ?");
    $updateCampaign->execute([$totalRaised, $campaignId]);
    
    echo "Updated campaign raised amount to: $" . number_format($totalRaised, 2) . "\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>