<?php
// Temporary dashboard data.
// Later, we will replace these values with MySQL queries.

$staffName = "Staff";
$currentDate = date("l, d F Y");

$registeredUsers = 342;
$totalDonations = 1248;
$pendingRequests = 28;
$completedRequests = 814;

// Recent system activities
$activities = [
    [
        "icon" => "🎁",
        "title" => "New donation listed",
        "description" => "10 bags of Beras Tempatan by Ahmad Zainal",
        "time" => "8 min ago"
    ],
    [
        "icon" => "📋",
        "title" => "Request submitted",
        "description" => "Nur Imani requested 3 kg of vegetables",
        "time" => "24 min ago"
    ],
    [
        "icon" => "✓",
        "title" => "Request approved",
        "description" => "REQ-1039 approved by staff member",
        "time" => "1 hr ago"
    ],
    [
        "icon" => "👤",
        "title" => "New recipient registered",
        "description" => "Amirul Hakim joined FoodShare",
        "time" => "2 hrs ago"
    ]
];
?>
