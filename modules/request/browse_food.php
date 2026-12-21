<?php
session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'recipient') {
    header("Location: ../authentication/login.php");
    exit();
}

require_once __DIR__ . "/../../config/database.php";

$stmt = $pdo->prepare(
    "SELECT
        d.food_name,
        c.category_name,
        d.quantity,
        d.expiry_date,
        d.description
     FROM food_donations d
     INNER JOIN food_categories c
        ON d.category_id = c.category_id
     WHERE d.status = 'Approved'
       AND d.expiry_date >= CURDATE()
     ORDER BY d.expiry_date ASC"
);

$stmt->execute();
$foods = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Available Food | FoodShare</title>

    <style>
        body {
            background: #fffdd0;
            color: #26352b;
            font-family: Arial, sans-serif;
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

    <h1>Browse Available Food</h1>
    <p>View food donations available for request.</p>

    <a class="back" href="recipient_dashboard.php">Back to Dashboard</a>

    <?php if (count($foods) > 0): ?>

        <table>
            <thead>
                <tr>
                    <th>Food Name</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Expiry Date</th>
                    <th>Description</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($foods as $food): ?>
                    <tr>
                        <td><?= htmlspecialchars($food['food_name']) ?></td>
                        <td><?= htmlspecialchars($food['category_name']) ?></td>
                        <td><?= htmlspecialchars($food['quantity']) ?></td>
                        <td><?= htmlspecialchars($food['expiry_date']) ?></td>
                        <td><?= htmlspecialchars($food['description'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php else: ?>

        <p class="empty">No approved food donations are currently available.</p>

    <?php endif; ?>

</div>
</body>
</html>
