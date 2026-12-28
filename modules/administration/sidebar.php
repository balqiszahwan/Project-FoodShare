
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$staffName = $_SESSION['full_name'] ?? 'Staff';
?>

<aside class="sidebar" id="sidebar">

    <div class="logo">
        <h2>FoodShare</h2>
        <p>Food Surplus Sharing System</p>
    </div>

    <div class="sidebar-label">STAFF PORTAL</div>

    <nav class="navigation">

        <a href="dashboard.php"
           class="nav-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
            <span>▦</span> Dashboard
        </a>

        <a href="manage_donations.php"
           class="nav-link <?= $currentPage === 'manage_donations.php' ? 'active' : '' ?>">
            <span>🎁</span> Manage Donations
        </a>

        <a href="manage_requests.php"
           class="nav-link <?= $currentPage === 'manage_requests.php' ? 'active' : '' ?>">
            <span>▤</span> Manage Requests
        </a>

        <a href="../reports/reports.php"
           class="nav-link <?= $currentPage === 'reports.php' ? 'active' : '' ?>">
            <span>▥</span> Reports
        </a>

        <a href="../profile/profile.php"
           class="nav-link <?= $currentPage === 'profile.php' ? 'active' : '' ?>">
            <span>♙</span> Profile
        </a>

    </nav>

    <div class="sidebar-bottom">

        

        <a href="../authentication/logout.php" class="logout">
            ↪ Log out
        </a>

    </div>

</aside>
