<?php
session_start();

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "recipient") {
    header("Location: ../authentication/login.php");
    exit();
}

require_once __DIR__ . "/../../config/database.php";

$name = $_SESSION["full_name"];
$userId = $_SESSION["user_id"];

$stmt = $pdo->prepare(
    "SELECT
        COUNT(*) AS total,
        COALESCE(SUM(rs.status_name = 'Pending'), 0) AS pending,
        COALESCE(SUM(rs.status_name = 'Approved'), 0) AS approved
     FROM food_requests fr
     INNER JOIN request_statuses rs
        ON fr.request_status_id = rs.requested_status_id
     WHERE fr.user_id = ?"
);
$stmt->execute([$userId]);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

$total = $stats["total"] ?? 0;
$pending = $stats["pending"] ?? 0;
$approved = $stats["approved"] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipient Dashboard | FoodShare</title>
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
            <h1>FoodShare Recipient</h1>
            <p>Welcome, <?= htmlspecialchars($name) ?>!</p>
        </div>
        <a href="../authentication/logout.php">Logout</a>
    </header>

    <h2>Dashboard Overview</h2>
    <p>View and manage your food requests.</p>

    <section class="cards">
        <div class="card">
            <p>Total Requests</p>
            <h2><?= (int)$total ?></h2>
        </div>
        <div class="card">
            <p>Pending Requests</p>
            <h2><?= (int)$pending ?></h2>
        </div>
        <div class="card">
            <p>Approved Requests</p>
            <h2><?= (int)$approved ?></h2>
        </div>
    </section>

    <h2>Quick Actions</h2>
    <div class="actions">
        <a class="action" href="browse_food.php">Browse Available Food</a>
        <a class="action" href="submit_request.php">Submit Food Request</a>
        <a class="action" href="my_requests.php">My Requests</a>
    </div>
</div>
</body>
</html>
