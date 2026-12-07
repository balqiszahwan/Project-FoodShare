
<?php

$donations = [
    1 => [
        "food_name" => "Rice",
        "category" => "Dry Food",
        "quantity" => "10 kg",
        "expiry_date" => "2027-06-15",
        "description" => "Good quality rice.",
        "status" => "Pending"
    ],

    2 => [
        "food_name" => "Canned Sardines",
        "category" => "Canned Food",
        "quantity" => "20 cans",
        "expiry_date" => "2027-08-20",
        "description" => "Unopened canned food.",
        "status" => "Approved"
    ]
];

$id = $_GET["id"] ?? "";

$donation = $donations[$id] ?? null;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Donation - FoodShare</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f5;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            color: #276749;
            margin-bottom: 20px;
        }

        .detail {
            margin-bottom: 18px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }

        .detail strong {
            display: block;
            color: #555;
            margin-bottom: 5px;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #276749;
            text-decoration: none;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <?php if ($donation): ?>

        <h1>Donation Details</h1>

        <div class="detail">
            <strong>Food Name</strong>
            <?php echo htmlspecialchars($donation["food_name"]); ?>
        </div>

        <div class="detail">
            <strong>Category</strong>
            <?php echo htmlspecialchars($donation["category"]); ?>
        </div>

        <div class="detail">
            <strong>Quantity</strong>
            <?php echo htmlspecialchars($donation["quantity"]); ?>
        </div>

        <div class="detail">
            <strong>Expiry Date</strong>
            <?php echo htmlspecialchars($donation["expiry_date"]); ?>
        </div>

        <div class="detail">
            <strong>Description</strong>
            <?php echo htmlspecialchars($donation["description"]); ?>
        </div>

        <div class="detail">
            <strong>Status</strong>
            <?php echo htmlspecialchars($donation["status"]); ?>
        </div>

    <?php else: ?>

        <h1>Donation Not Found</h1>
        <p class="error">The donation record does not exist.</p>

    <?php endif; ?>

    <a href="donations.php" class="back">← Back to Donations</a>

</div>

</body>
</html>

