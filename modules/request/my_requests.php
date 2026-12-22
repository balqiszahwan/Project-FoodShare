<?php
session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'recipient') {
    header("Location: ../authentication/login.php");
    exit();
}

require_once __DIR__ . "/../../config/database.php";

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare(
    "SELECT
        fr.request_id,
        fr.food_name,
        fr.quantity,
        fr.request_date,
        fr.delivery_address,
        rs.status_name
     FROM food_requests fr
     INNER JOIN request_statuses rs
        ON fr.request_status_id = rs.requested_status_id
     WHERE fr.user_id = ?
     ORDER BY fr.created_at DESC"
);

$stmt->execute([$userId]);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Requests | FoodShare</title>

    <style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: #f4f7f2;
    color: #26352b;
    font-family: Arial, sans-serif;
}

.layout {
    display: flex;
    min-height: 100vh;
}

.main-content {
    flex: 1;
    min-width: 0;
    padding: 35px;
    overflow-x: auto;
}

.container {
    max-width: 1100px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 4px 15px #0001;
}

h1 {
    color: #174d35;
}

p {
    color: #718078;
}

.back {
    display: inline-block;
    background: #228B22;
    color: white;
    padding: 10px 16px;
    border-radius: 8px;
    text-decoration: none;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
}

th, td {
    padding: 13px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}

th {
    background: #174d35;
    color: white;
}

.empty {
    padding: 20px;
    background: #f4f7f2;
    border-radius: 8px;
}

@media (max-width: 700px) {
    .layout {
        flex-direction: column;
    }

    .main-content {
        padding: 20px;
    }
}
</style>
</head>

<body>
<div class="layout">
    <?php include 'sidebar.php'; ?>
    <main class="main-content">
        <div class="container">

    <h1>My Requests</h1>
    <p>View your food request history and current status.</p>

    <?php if (count($requests) > 0): ?>

        <table>
            <thead>
                <tr>
                    <th>Food Name</th>
                    <th>Quantity</th>
                    <th>Request Date</th>
                    <th>Delivery Address</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($requests as $request): ?>
                    <tr>
                        <td><?= htmlspecialchars($request['food_name']) ?></td>
                        <td><?= htmlspecialchars($request['quantity']) ?></td>
                        <td><?= htmlspecialchars($request['request_date']) ?></td>
                        <td><?= htmlspecialchars($request['delivery_address']) ?></td>
                        <td><?= htmlspecialchars($request['status_name']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php else: ?>

        <p class="empty">You have not submitted any food requests yet.</p>

    <?php endif; ?>

        </div>
    </main>
</div>
</body>
</html>
