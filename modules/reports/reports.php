<?php
session_start();

// Only Staff and Administrator can open the reports (SRS 5.3: Generate PDF Reports).
$allowedRoles = ['staff', 'admin', 'administrator'];
$role = strtolower($_SESSION['role'] ?? '');

if (!isset($_SESSION['user_id']) || !in_array($role, $allowedRoles, true)) {
    header("Location: ../authentication/login.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reports | FoodShare</title>
<link rel="stylesheet" href="../../css/report.css">
</head>
<body>

<!-- HEADER -->
<header class="header">
    <h1>FoodShare</h1>
    <p>Food Surplus Sharing System · Staff Portal</p>
</header>

<!-- NAVIGATION -->
<nav class="navbar">
    <a href="../administration/dashboard.php">Dashboard</a>
    <a href="../administration/manage_users.php">Manage Users</a>
    <a href="../administration/manage_donations.php">Manage Donations</a>
    <a href="../administration/manage_requests.php">Manage Requests</a>
    <a href="reports.php" class="active">Reports</a>
    <a href="../authentication/logout.php">Log out</a>
</nav>

<main class="container">

    <!-- PAGE HEADING -->
    <div class="page-heading">
        <div>
            <h2>Reports</h2>
            <p>Summaries of donations and requests. Generate a PDF to save or print.</p>
        </div>
        <button type="button" onclick="window.print()">Generate PDF Report</button>
    </div>

    <!-- SUMMARY CARDS -->
    <section class="report-cards">
        <div class="card">
            <h3>Total Donations</h3>
            <p id="totalDonations">0</p>
        </div>
        <div class="card">
            <h3>Total Requests</h3>
            <p id="totalRequests">0</p>
        </div>
        <div class="card">
            <h3>Completed Requests</h3>
            <p id="completedRequests">0</p>
        </div>
        <div class="card">
            <h3>Pending Requests</h3>
            <p id="pendingRequests">0</p>
        </div>
    </section>

    <!-- MONTHLY CHART -->
    <section class="report-section">
        <h2>Donations per Month</h2>
        <div class="chart" id="monthlyChart">
            Loading report...
        </div>
    </section>

    <!-- MONTHLY TABLE -->
    <section class="report-section">
        <h2>Monthly Report</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Donations</th>
                        <th>Requests</th>
                        <th>Status</th>
                    </tr>
                </thead>          <tbody id="reportTable">
                    <tr><td colspan="4">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </section>

</main>

<script src="../../js/reports.js"></script>
</body>
</html>