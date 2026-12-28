<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$staffName = $_SESSION['full_name'] ?? 'Staff';
$baseUrl = '/Project-FoodShare/modules';
?>

<aside class="sidebar" id="sidebar">

    <div class="logo">
        <h2>FoodShare</h2>
        <p>Food Surplus Sharing System</p>
    </div>

    <div class="sidebar-label">STAFF PORTAL</div>

    <nav class="navigation">

        <a href="<?= $baseUrl ?>/administration/dashboard.php"
           class="nav-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
            <span>▦</span> Dashboard
        </a>

        <a href="<?= $baseUrl ?>/administration/manage_donations.php"
           class="nav-link <?= $currentPage === 'manage_donations.php' ? 'active' : '' ?>">
            <span>🎁</span> Manage Donations
        </a>

        <a href="<?= $baseUrl ?>/administration/manage_requests.php"
           class="nav-link <?= $currentPage === 'manage_requests.php' ? 'active' : '' ?>">
            <span>▤</span> Manage Requests
        </a>

        <a href="<?= $baseUrl ?>/reports/reports.php"
           class="nav-link <?= $currentPage === 'reports.php' ? 'active' : '' ?>">
            <span>▥</span> Reports
        </a>

        <a href="<?= $baseUrl ?>/profile/profile.php"
           class="nav-link <?= $currentPage === 'profile.php' ? 'active' : '' ?>">
            <span>♙</span> Profile
        </a>

    </nav>

    <div class="sidebar-bottom">
        <a href="<?= $baseUrl ?>/authentication/logout.php" class="logout">
            ↪ Log out
        </a>
    </div>

</aside>
