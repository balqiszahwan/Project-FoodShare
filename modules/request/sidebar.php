
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<style>
.recipient-sidebar {
    width: 250px;
    min-height: 100vh;
    background: #174d35;
    color: white;
    padding: 25px 18px;
    box-sizing: border-box;
    flex-shrink: 0;
}

.recipient-logo {
    font-size: 25px;
    font-weight: bold;
    margin-bottom: 40px;
}

.recipient-sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 13px 15px;
    margin-bottom: 10px;
    border-radius: 8px;
}

.recipient-sidebar a:hover,
.recipient-sidebar a.active {
    background: #2e8055;
}

.recipient-sidebar .logout {
    margin-top: 35px;
    background: #a83d3d;
}

@media (max-width: 700px) {
    .recipient-sidebar {
        width: 100%;
        min-height: auto;
    }
}
</style>

<aside class="recipient-sidebar">
    <div class="recipient-logo">🍃 FoodShare</div>

    <nav>
        <a href="recipient_dashboard.php"
           class="<?= $currentPage === 'recipient_dashboard.php' ? 'active' : '' ?>">
            Dashboard
        </a>

        <a href="browse_food.php"
           class="<?= $currentPage === 'browse_food.php' ? 'active' : '' ?>">
            Browse Available Food
        </a>

        <a href="submit_request.php"
           class="<?= $currentPage === 'submit_request.php' ? 'active' : '' ?>">
            Submit Food Request
        </a>

        <a href="my_requests.php"
           class="<?= $currentPage === 'my_requests.php' ? 'active' : '' ?>">
            My Requests
        </a>

        <a href="../authentication/logout.php" class="logout">
            Logout
        </a>
    </nav>
</aside>
