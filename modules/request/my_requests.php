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
        body {
            background: #fffdd0;
            color: #26352b;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 14px;
        }

        h1 {
            color: #228B22;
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
            background: #228B22;
            color: white;
        }

        .empty {
            padding: 20px;
            background: #f5f5f5;
            border-radius: 8px;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>My Requests</h1>
    <p>View your food request history and current status.</p>

    <a class="back" href="recipient_dashboard.php">Back to Dashboard</a>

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
</body>
</html>
