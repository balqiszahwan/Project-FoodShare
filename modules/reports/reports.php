<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Staff') {
    header("Location: ../authentication/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reports | FoodShare</title>

    <link rel="stylesheet" href="../../css/reports.css">
</head>

<body>

    <header class="header">
        <h1>FoodShare</h1>
        <p>Staff Reports</p>
    </header>

    <nav class="navbar">
        <a href="../administration/dashboard.php">Dashboard</a>
        <a href="reports.php" class="active">Reports</a>
    </nav>

    <main class="container">

        <section class="page-heading">
            <div>
                <h2>Reports Overview</h2>
                <p>Monitor FoodShare system performance.</p>
            </div>

            <button onclick="window.print()">Print Report</button>
        </section>

        <section class="report-cards">

            <div class="card">
                <h3>Total Donations</h3>
                <p id="totalDonations">Loading...</p>
            </div>

            <div class="card">
                <h3>Total Requests</h3>
                <p id="totalRequests">Loading...</p>
            </div>

            <div class="card">
                <h3>Completed Requests</h3>
                <p id="completedRequests">Loading...</p>
            </div>

            <div class="card">
                <h3>Pending Requests</h3>
                <p id="pendingRequests">Loading...</p>
            </div>

        </section>

        <section class="report-section">
            <h2>Monthly Donation Report</h2>

            <div id="monthlyChart" class="chart">
                Loading report...
            </div>
        </section>

        <section class="report-section">
            <h2>Recent Reports</h2>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Total Donations</th>
                            <th>Total Requests</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody id="reportTable">
                        <tr>
                            <td colspan="4">Loading reports...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <script src="../../js/reports.js"></script>

</body>
</html>

