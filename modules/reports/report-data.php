<?php

header("Content-Type: application/json");

// Temporary report summary
$totalDonations = 1248;
$totalRequests = 950;
$completedRequests = 814;
$pendingRequests = 28;

// Monthly donation reports
$monthlyReports = [

    [
        "month" => "January",
        "donations" => 120,
        "requests" => 95,
        "status" => "Completed"
    ],

    [
        "month" => "February",
        "donations" => 150,
        "requests" => 110,
        "status" => "Completed"
    ],

    [
        "month" => "March",
        "donations" => 180,
        "requests" => 140,
        "status" => "Completed"
    ],

    [
        "month" => "April",
        "donations" => 200,
        "requests" => 160,
        "status" => "Completed"
    ],

    [
        "month" => "May",
        "donations" => 160,
        "requests" => 130,
        "status" => "Completed"
    ],

    [
        "month" => "June",
        "donations" => 210,
        "requests" => 180,
        "status" => "Completed"
    ]

];

// Combine data
$response = [
    "totalDonations" => $totalDonations,
    "totalRequests" => $totalRequests,
    "completedRequests" => $completedRequests,
    "pendingRequests" => $pendingRequests,
    "monthlyReports" => $monthlyReports
];

// Send data to JavaScript
echo json_encode($response);

?>
