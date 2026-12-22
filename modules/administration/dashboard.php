<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

// Staff and Admin access only
if (
    !isset($_SESSION['user_id']) ||
    !in_array($_SESSION['role'] ?? '', ['staff', 'admin', 'administrator'], true)
) {
    header("Location: ../authentication/login.php");
    exit();
}

// Staff information
$staffName = $_SESSION['full_name'] ?? 'Staff';
$currentDate = date("l, d F Y");

// Dashboard statistics
$registeredUsers = (int) $pdo->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();

$totalDonations = (int) $pdo->query(
    "SELECT COUNT(*) FROM food_donations"
)->fetchColumn();

$pendingRequests = (int) $pdo->query(
    "SELECT COUNT(*)
     FROM food_requests fr
     INNER JOIN request_statuses rs
     ON fr.request_status_id = rs.requested_status_id
     WHERE rs.status_name = 'Pending'"
)->fetchColumn();

$completedRequests = (int) $pdo->query(
    "SELECT COUNT(*)
     FROM food_requests fr
     INNER JOIN request_statuses rs
     ON fr.request_status_id = rs.requested_status_id
     WHERE rs.status_name IN ('Completed', 'Fulfilled')"
)->fetchColumn();

// Recent activities will be connected to database next
$activities = [];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Staff Dashboard | FoodShare</title>

    <link rel="stylesheet" href="../../css/staff-dashboard.css">
</head>

<body>

<div class="dashboard-container">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="logo">
            <h2>FoodShare</h2>
            <p>Food Surplus Sharing System</p>
        </div>

        <div class="sidebar-label">
            STAFF PORTAL
        </div>

        <nav class="navigation">

            <a href="dashboard.php" class="nav-link active">
                <span>▦</span> Dashboard
            </a>


            <a href="manage_donations.php" class="nav-link">
                <span>🎁</span> Manage Donations
            </a>

            <a href="manage_requests.php" class="nav-link">
                <span>▤</span> Manage Requests
            </a>

            <a href="../reports/reports.php" class="nav-link">
                <span>▥</span> Reports
            </a>

            <a href="../profile/profile.php" class="nav-link">
                <span>♙</span> Profile
            </a>

        </nav>

        <div class="sidebar-bottom">

            <div class="sdg">
                <strong>1</strong>
                <div>
                    <b>NO POVERTY</b>
                    <small>Supporting SDG Target 1.2</small>
                </div>
            </div>

            <a href="../authentication/logout.php" class="logout">
                ↪ Log out
            </a>

        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- HEADER -->
        <header class="topbar">

            <button class="menu-button" id="menuButton">
                ☰
            </button>

            <div class="welcome">
                <h1>
                    Welcome, <?= htmlspecialchars($staffName) ?>
                </h1>

                <p>
                    <?= htmlspecialchars($currentDate) ?>
                    · FoodShare administration overview
                </p>
            </div>

            <div class="topbar-right">
                <button class="notification">♧</button>

                <div class="profile-avatar">
                    <?= strtoupper(substr($staffName, 0, 1)) ?>
                </div>
            </div>

        </header>


        <!-- DASHBOARD STATISTICS -->
        <section class="stats-grid">

            <div class="stat-card">
                <div class="stat-icon green">♙</div>

                <div>
                    <p>Registered Users</p>
                    <h2><?= number_format($registeredUsers) ?></h2>
                    <small>Users registered in FoodShare</small>
                </div>
            </div>


            <div class="stat-card">
                <div class="stat-icon sage">🎁</div>
<div>
                    <p>Total Donations</p>
                    <h2><?= number_format($totalDonations) ?></h2>
                    <small>Total food donations listed</small>
                </div>
            </div>


            <div class="stat-card">
                <div class="stat-icon gold">◷</div>

                <div>
                    <p>Pending Requests</p>
                    <h2><?= number_format($pendingRequests) ?></h2>
                    <small>Requests waiting for review</small>
                </div>
            </div>


            <div class="stat-card">
                <div class="stat-icon cream">✓</div>

                <div>
                    <p>Completed Requests</p>
                    <h2><?= number_format($completedRequests) ?></h2>
                    <small>Successfully completed requests</small>
                </div>
            </div>

        </section>


        <!-- DASHBOARD CONTENT -->
        <section class="dashboard-grid">


            <!-- RECENT ACTIVITY -->
            <div class="panel activity-panel">

                <div class="panel-header">
                    <div>
                        <h2>Recent System Activity</h2>
                        <p>Latest updates across FoodShare</p>
                    </div>

                    <a href="#" class="view-link">View all →</a>
                </div>


                <div class="activity-list">

                    <?php foreach ($activities as $activity): ?>

                        <div class="activity-item">

                            <div class="activity-icon">
                                <?= htmlspecialchars($activity["icon"]) ?>
                            </div>

                            <div class="activity-details">

                                <h4>
                                    <?= htmlspecialchars($activity["title"]) ?>
                                </h4>

                                <p>
                                    <?= htmlspecialchars($activity["description"]) ?>
                                </p>

                            </div>

                            <small class="activity-time">
                                <?= htmlspecialchars($activity["time"]) ?>
                            </small>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>


            <!-- QUICK ACTIONS -->
            <div class="panel quick-panel">

                <div class="panel-header">
                    <div>
                        <h2>Quick Actions</h2>
                        <p>Common administration tasks</p>
                    </div>
                </div>


                <a href="manage_requests.php" class="quick-action">

                    <span class="quick-icon">📋</span>

                    <div>
                        <h4>Review Pending Requests</h4>
                        <small>
                            <?= number_format($pendingRequests) ?> requests need attention
                        </small>
                    </div>

                    <span class="arrow">→</span>

                </a>


                <a href="manage_donations.php" class="quick-action">

                    <span class="quick-icon">🎁</span>

                    <div>
                        <h4>Manage Donations</h4>
                        <small>View all food donation listings</small>
                    </div>

                    <span class="arrow">→</span>

                </a>


                <a href="../reports/reports.php" class="quick-action">

                    <span class="quick-icon">📊</span>

                    <div>
                        <h4>Generate Monthly Report</h4>
                        <small>View FoodShare reports</small>
                    </div>

                    <span class="arrow">→</span>

                </a>

            </div>

        </section>

        <footer>
            <p>© <?= date("Y") ?> FoodShare. All Rights Reserved.</p>
        </footer>
</main>

</div>

<script src="../../js/staff-dashboard.js"></script>

</body>
</html>
