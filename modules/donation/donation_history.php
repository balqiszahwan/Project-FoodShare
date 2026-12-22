
<?php

$donation_history = [
    [
        "id" => 1,
        "food_name" => "Rice",
        "category" => "Dry Food",
        "quantity" => "10 kg",
        "date" => "2026-11-20",
        "status" => "Completed"
    ],
    [
        "id" => 2,
        "food_name" => "Canned Sardines",
        "category" => "Canned Food",
        "quantity" => "20 cans",
        "date" => "2026-11-25",
        "status" => "Approved"
    ],
    [
        "id" => 3,
        "food_name" => "Fresh Vegetables",
        "category" => "Fresh Food",
        "quantity" => "5 kg",
        "date" => "2026-12-01",
        "status" => "Pending"
    ]
];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Donation History - FoodShare</title>

    <style>
        body {
    font-family: Arial, sans-serif;
    background: #f4f7f5;
    margin: 0;
}

.layout {
    display: flex;
    min-height: 100vh;
}

.main-content {
    flex: 1;
    min-width: 0;
    padding: 35px;
}

.container {
    max-width: 1000px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
}

@media (max-width: 700px) {
    .layout {
        flex-direction: column;
    }

    .main-content {
        padding: 20px;
    }
}

        h1 {
            color: #276749;
            margin-bottom: 10px;
        }

        p {
            color: #666;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #276749;
            color: white;
        }

        .status {
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 13px;
        }

        .completed {
            background: #d4edda;
            color: #155724;
        }

        .approved {
            background: #cce5ff;
            color: #004085;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #276749;
            text-decoration: none;
        }
    </style>

</head>

<body>

<div class="layout">

    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <div class="container">

    <h1>Donation History</h1>

    <p>View all your previous food donations.</p>

    <table>

        <tr>
            <th>Donation ID</th>
            <th>Food Name</th>
            <th>Category</th>
            <th>Quantity</th>
            <th>Date</th>
            <th>Status</th>
        </tr>

        <?php foreach ($donation_history as $donation): ?>

        <tr>

            <td><?php echo $donation["id"]; ?></td>

            <td><?php echo htmlspecialchars($donation["food_name"]); ?></td>

            <td><?php echo htmlspecialchars($donation["category"]); ?></td>

            <td><?php echo htmlspecialchars($donation["quantity"]); ?></td>

            <td><?php echo $donation["date"]; ?></td>

            <td>
                <span class="status <?php echo strtolower($donation["status"]); ?>">
                    <?php echo $donation["status"]; ?>
                </span>
            </td>

        </tr>

        <?php endforeach; ?>

    </table>

        </div>
    </main>

</div>

</body>
</html>