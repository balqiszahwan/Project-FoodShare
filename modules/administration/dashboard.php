<?php
// FoodShare Staff Dashboard

$staffName = "Staff";
$currentDate = date("d M Y");

// Dashboard statistics
$registeredUsers = 84;
$totalDonations = 128;
$pendingRequests = 18;
$completedRequests = 48;

// Recent system activities
$activities = [
    [
        "icon" => "📋",
        "title" => "New request for White Rice",
        "description" => "A new food request has been submitted.",
        "time" => "8 min ago",
        "status" => "Pending"
    ],
    [
        "icon" => "🎁",
        "title" => "White Rice donation added",
        "description" => "A new donation has been added to FoodShare.",
        "time" => "24 min ago",
        "status" => "Available"
    ],
    [
        "icon" => "✓",
        "title" => "Canned Beans request approved",
        "description" => "The food request has been approved.",
        "time" => "1 hr ago",
        "status" => "Approved"
    ],
    [
        "icon" => "🍞",
        "title" => "Sliced Bread donation completed",
        "description" => "The donation process has been completed.",
        "time" => "2 hrs ago",
        "status" => "Completed"
    ]
];
?>