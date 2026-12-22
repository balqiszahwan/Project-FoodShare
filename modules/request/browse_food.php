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
    margin-top: 0;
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

    <h1>Browse Available Food</h1>
    <p>View food donations available for request.</p>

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

    </main>

</div>

</body>
</html>
