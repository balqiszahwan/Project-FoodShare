
<?php

$donations = [
    [
        "id" => 1,
        "food_name" => "Rice",
        "category" => "Dry Food",
        "quantity" => 10,
        "status" => "Completed"
    ],
    [
        "id" => 2,
        "food_name" => "Canned Sardines",
        "category" => "Canned Food",
        "quantity" => 20,
        "status" => "Approved"
    ],
    [
        "id" => 3,
        "food_name" => "Fresh Vegetables",
        "category" => "Fresh Food",
        "quantity" => 5,
        "status" => "Pending"
    ],
    [
        "id" => 4,
        "food_name" => "Mineral Water",
        "category" => "Beverages",
        "quantity" => 15,
        "status" => "Completed"
    ]
];

$total_donations = count($donations);
$total_completed = 0;
$total_pending = 0;
$total_approved = 0;
$total_rejected = 0;

foreach ($donations as $donation) {

    if ($donation["status"] == "Completed") {
        $total_completed++;
    }

    elseif ($donation["status"] == "Pending") {
        $total_pending++;
    }

    elseif ($donation["status"] == "Approved") {
        $total_approved++;
    }

    elseif ($donation["status"] == "Rejected") {
        $total_rejected++;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Donation Report - FoodShare</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        h1 {
            color: #276749;
            margin-bottom: 10px;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
        }

        .card h2 {
            color: #276749;
            font-size: 30px;
        }

        .card p {
            color: #666;
        }

        .report {
            background: white;
            padding: 25px;
            margin-top: 25px;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #276749;
            color: white;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #276749;
            text-decoration: none;
        }

        @media (max-width: 600px) {
            .summary {
                grid-template-columns: 1fr;
            }
        }
    </style>

</head>

<body>

<div class="container">

    <h1>Donation Report</h1>

    <p>FoodShare Donation Summary</p>

    <div class="summary">

        <div class="card">
            <h2><?php echo $total_donations; ?></h2>
            <p>Total Donations</p>
        </div>

        <div class="card">
            <h2><?php echo $total_completed; ?></h2>
            <p>Completed Donations</p>
        </div>

        <div class="card">
            <h2><?php echo $total_pending; ?></h2>
            <p>Pending Donations</p>
        </div>

        <div class="card">
            <h2><?php echo $total_approved; ?></h2>
            <p>Approved Donations</p>
        </div>

        <div class="card">
            <h2><?php echo $total_rejected; ?></h2>
            <p>Rejected Donations</p>
        </div>

    </div>

    <div class="report">

        <h2>Donation Records</h2>

        <table>

            <tr>
                <th>ID</th>
                <th>Food Name</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Status</th>
            </tr>

            <?php foreach ($donations as $donation): ?>

            <tr>
                <td><?php echo $donation["id"]; ?></td>

                <td><?php echo htmlspecialchars($donation["food_name"]); ?></td>

                <td><?php echo htmlspecialchars($donation["category"]); ?></td>

                <td><?php echo $donation["quantity"]; ?></td>

                <td><?php echo htmlspecialchars($donation["status"]); ?></td>
            </tr>

            <?php endforeach; ?>

        </table>

    </div>

    <a href="donations.php" class="back">← Back to Donations</a>

</div>

</body>
</html>
