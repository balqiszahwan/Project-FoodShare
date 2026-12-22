<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'donor') {
    header("Location: ../authentication/login.php");
    exit();
}

$stmt = $pdo->prepare(
    "SELECT
        d.donation_id AS id,
        d.food_name,
        d.quantity,
        c.category_name AS category,
        DATE(d.created_at) AS date,
        d.status
    FROM food_donations d
    INNER JOIN food_categories c
        ON d.category_id = c.category_id
    WHERE d.user_id = ?
    ORDER BY d.created_at DESC"
);

$stmt->execute([$_SESSION['user_id']]);

$donations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodShare - Donations</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f4f7f5;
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


    @media (max-width: 700px) {
        .layout {
            flex-direction: column;
        }
        
        .main-content {
            padding: 20px;
        }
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
            color: #276749;
            margin-bottom: 10px;
        }

        .description {
            color: #666;
            margin-bottom: 25px;
        }

        .top-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 10px;
        }

        .add-button {
            background-color: #276749;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #276749;
            color: white;
        }

        .status {
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 13px;
        }

        .pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .approved {
            background-color: #d4edda;
            color: #155724;
        }

        .view-button {
            color: #276749;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="layout">

    <?php include 'sidebar.php'; ?>

    <main class="main-content">    
    <div class="container">

    <h1>Food Donations</h1>
    <p class="description">
        Manage and monitor your food donations through FoodShare.
    </p>

    <div class="top-section">
        <h2>Donation List</h2>

    </div>

    <table>
        <tr>
            <th>No.</th>
            <th>Food Name</th>
            <th>Quantity</th>
            <th>Category</th>
            <th>Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php foreach ($donations as $donation): ?>

        <tr>
            <td><?php echo $donation["id"]; ?></td>
            <td><?php echo htmlspecialchars($donation["food_name"]); ?></td>
            <td><?php echo htmlspecialchars($donation["quantity"]); ?></td>
            <td><?php echo htmlspecialchars($donation["category"]); ?></td>
            <td><?php echo $donation["date"]; ?></td>

            <td>
                <span class="status <?php echo strtolower($donation["status"]); ?>">
                    <?php echo $donation["status"]; ?>
                </span>
            </td>

            <td>
                <a href="view_donation.php?id=<?php echo $donation["id"]; ?>"
                   class="view-button">View</a>
            </td>
        </tr>

        <?php endforeach; ?>

    </table>
</div>
</main>

</div>

</body>
</html>