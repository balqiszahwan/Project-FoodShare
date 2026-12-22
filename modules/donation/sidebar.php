<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<style>
.donor-sidebar {
    width: 250px;
    min-height: 100vh;
    background: #174d35;
    color: white;
    padding: 25px 18px;
    box-sizing: border-box;
    flex-shrink: 0;
}

.donor-logo {
    font-size: 25px;
    font-weight: bold;
    margin-bottom: 40px;
}

.donor-sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 13px 15px;
    margin-bottom: 10px;
    border-radius: 8px;
}

.donor-sidebar a:hover,
.donor-sidebar a.active {
    background: #2e8055;
}

.donor-sidebar .logout {
    margin-top: 35px;
    background: #a83d3d;
}

@media (max-width: 700px) {
    .donor-sidebar {
        width: 100%;
        min-height: auto;
    }
}
</style>

<aside class="donor-sidebar">
    <div class="donor-logo">🍃 FoodShare</div>

    <nav>
        <a href="dashboard.php"
           class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
            Dashboard
        </a>

        <a href="add_donation.php"
           class="<?= $currentPage === 'add_donation.php' ? 'active' : '' ?>">
            Add New Donation
        </a>

        <a href="donation.php"
           class="<?= $currentPage === 'donation.php' ? 'active' : '' ?>">
            My Donations
        </a>

        <a href="donation_history.php"
           class="<?= $currentPage === 'donation_history.php' ? 'active' : '' ?>">
            Donation History
        </a>

        <a href="../authentication/logout.php" class="logout">
            Logout
        </a>
    </nav>
</aside>
