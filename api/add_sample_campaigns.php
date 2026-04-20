<?php
require 'db.php';

echo "<h2>Adding Sample Campaigns</h2>";

try {
    $pdo->beginTransaction();
    
    // Sample campaigns - using existing CAMPAIGN schema
    $campaigns = [
        [
            'org_name' => 'Sudan Medical Relief Foundation',
            'org_type' => 'NGO',
            'org_reg_num' => 'SMR-2023-001',
            'title' => 'Emergency Medical Supplies for Rural Areas',
            'description' => 'Providing essential medical supplies and equipment to underserved rural communities across Sudan. This campaign aims to deliver life-saving medications, first aid kits, and basic medical equipment to remote villages.',
            'target' => 500000,
            'raised' => 250000,
            'target_people' => 1500,
            'start_date' => date('Y-m-d', strtotime('-30 days')),
            'end_date' => date('Y-m-d', strtotime('+60 days')),
            'status' => 'active'
        ],
        [
            'org_name' => 'Red Crescent Sudan',
            'org_type' => 'International Organization',
            'org_reg_num' => 'RCS-2022-015',
            'title' => 'Mobile Health Clinic Initiative',
            'description' => 'Establishing mobile health clinics to reach remote communities with limited access to healthcare. Each clinic will be equipped with basic diagnostic tools, medications, and staffed by qualified medical professionals.',
            'target' => 800000,
            'raised' => 350000,
            'target_people' => 2500,
            'start_date' => date('Y-m-d', strtotime('-20 days')),
            'end_date' => date('Y-m-d', strtotime('+70 days')),
            'status' => 'active'
        ],
        [
            'org_name' => 'Sudan Medical Relief Foundation',
            'org_type' => 'NGO',
            'org_reg_num' => 'SMR-2023-001',
            'title' => 'Clean Water & Sanitation for Health Centers',
            'description' => 'Installing clean water systems and improving sanitation facilities in 10 health centers across Sudan. Clean water is essential for maintaining hygiene and preventing the spread of diseases.',
            'target' => 350000,
            'raised' => 150000,
            'target_people' => 800,
            'start_date' => date('Y-m-d', strtotime('-15 days')),
            'end_date' => date('Y-m-d', strtotime('+45 days')),
            'status' => 'active'
        ],
        [
            'org_name' => 'Red Crescent Sudan',
            'org_type' => 'International Organization',
            'org_reg_num' => 'RCS-2022-015',
            'title' => 'Maternal & Child Health Program',
            'description' => 'Supporting pregnant mothers and children under 5 with essential healthcare services, nutrition programs, and vaccination campaigns. Our goal is to reduce maternal and infant mortality rates.',
            'target' => 600000,
            'raised' => 480000,
            'target_people' => 3000,
            'start_date' => date('Y-m-d', strtotime('-45 days')),
            'end_date' => date('Y-m-d', strtotime('+15 days')),
            'status' => 'active'
        ],
        [
            'org_name' => 'Sudan Medical Relief Foundation',
            'org_type' => 'NGO',
            'org_reg_num' => 'SMR-2023-001',
            'title' => 'COVID-19 Vaccination Drive',
            'description' => 'Mass vaccination campaign to protect vulnerable communities from COVID-19. We aim to vaccinate 10,000 people in remote areas with limited access to healthcare facilities.',
            'target' => 450000,
            'raised' => 200000,
            'target_people' => 10000,
            'start_date' => date('Y-m-d', strtotime('-10 days')),
            'end_date' => date('Y-m-d', strtotime('+50 days')),
            'status' => 'active'
        ],
        [
            'org_name' => 'Red Crescent Sudan',
            'org_type' => 'International Organization',
            'org_reg_num' => 'RCS-2022-015',
            'title' => 'Mental Health Support Services',
            'description' => 'Establishing mental health support centers and training counselors to provide psychological support to communities affected by conflict and displacement.',
            'target' => 300000,
            'raised' => 120000,
            'target_people' => 600,
            'start_date' => date('Y-m-d', strtotime('-25 days')),
            'end_date' => date('Y-m-d', strtotime('+65 days')),
            'status' => 'active'
        ]
    ];
    
    foreach ($campaigns as $campaign) {
        $stmt = $pdo->prepare("
            INSERT INTO CAMPAIGN (ORG_NAME, ORG_TYPE, ORG_REG_NUM, CAMP_TITLE, CAMP_DESC, 
                                  TARGET_AMOUNT, RAISED_AMOUNT, TARGET_PEOPLE, START_DATE, END_DATE, STATUS)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $campaign['org_name'],
            $campaign['org_type'],
            $campaign['org_reg_num'],
            $campaign['title'],
            $campaign['description'],
            $campaign['target'],
            $campaign['raised'],
            $campaign['target_people'],
            $campaign['start_date'],
            $campaign['end_date'],
            $campaign['status']
        ]);
        
        echo "<p>✅ Added campaign: <strong>{$campaign['title']}</strong></p>";
    }
    
    $pdo->commit();
    
    echo "<h3 style='color: green;'>Success! Added " . count($campaigns) . " campaigns.</h3>";
    echo "<p><a href='../pages/campaigns.html'>View Campaigns Page</a></p>";
    echo "<p><a href='../index.html'>Back to Home</a></p>";
    
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
