
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'donor') {
    header("Location: ../authentication/login.php");
    exit();
}

require_once __DIR__ . '/../../config/database.php';

$name = $_SESSION['full_name'];
$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare(
    "SELECT
        COUNT(*) AS total,
        SUM(status = 'Pending') AS pending,
        SUM(status = 'Completed') AS completed
     FROM food_donations
     WHERE user_id = ?"
);
$stmt->execute([$userId]);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

$total = $stats['total'] ?? 0;
$pending = $stats['pending'] ?? 0;
$completed = $stats['completed'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Dashboard | FoodShare</title>
    <link rel="stylesheet" href="../../css/auth.css">
    <style>
        body { background:#fffdd0; color:#26352b; font-family:Arial,sans-serif; }
        .dashboard { max-width:1100px; margin:40px auto; padding:25px; }
        .topbar { display:flex; justify-content:space-between; align-items:center; gap:15px; }
        .topbar a, .action { background:#228B22; color:white; padding:12px 18px; border-radius:8px; text-decoration:none; }
        .cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:18px; margin:30px 0; }
        .card { background:white; padding:25px; border-radius:14px; box-shadow:0 4px 15px #0001; }
        .card h2 { color:#228B22; font-size:32px; margin-top:10px; }
        .actions { display:flex; flex-wrap:wrap; gap:15px; margin-top:25px; }
    </style>
</head>
<body>
<div class="dashboard">
    <header class="topbar">
        <div>
            <h1>FoodShare Donor</h1>
            <p>Welcome, <?= htmlspecialchars($name) ?>!</p>
        </div>
        <a href="../authentication/logout.php">Logout</a>
    </header>

    <h2>Dashboard Overview</h2>
    <p>Thank you for sharing food and helping your community.</p>

    <section class="cards">
        <div class="card">
            <p>Total Donations</p>
            <h2><?= (int)$total ?></h2>
        </div>
        <div class="card">
            <p>Pending Donations</p>
            <h2><?= (int)$pending ?></h2>
        </div>
        <div class="card">
            <p>Completed Donations</p>
            <h2><?= (int)$completed ?></h2>
        </div>
    </section>

    <h2>Quick Actions</h2>
    <div class="actions">
        <a class="action" href="../donation/add_donation.php">Add New Donation</a>
        <a class="action" href="../donation/donation_history.php">Donation History</a>
        <a class="action" href="../donation/donation.php">My Donations</a>
    </div>
</div>
</body>
</html>
