
<?php
$donation = [
    "id" => 1,
    "food" => "Rice",
    "quantity" => "10 kg",
    "date" => "2026-12-01",
    "status" => "Approved"
];

$steps = [
    "Donation Submitted",
    "Under Review",
    "Approved",
    "Collected",
    "Completed"
];

$currentStatus = $donation["status"];
$currentIndex = array_search($currentStatus, $steps);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donation Tracking</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            padding: 30px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            text-align: center;
            color: #287a4b;
        }

        .info {
            background: #f2f7f3;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .step {
            padding: 15px;
            margin: 10px 0;
            border-left: 5px solid #ccc;
            background: #f5f5f5;
            border-radius: 5px;
        }

        .completed {
            border-left-color: #28a745;
            background: #e8f5e9;
        }

        .current {
            border-left-color: #287a4b;
            font-weight: bold;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background: #287a4b;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Donation Tracking</h2>

    <div class="info">
        <p><strong>Donation ID:</strong>
            <?php echo $donation["id"]; ?></p>

        <p><strong>Food Item:</strong>
            <?php echo $donation["food"]; ?></p>

        <p><strong>Quantity:</strong>
            <?php echo $donation["quantity"]; ?></p>

        <p><strong>Donation Date:</strong>
            <?php echo $donation["date"]; ?></p>

        <p><strong>Current Status:</strong>
            <?php echo $currentStatus; ?></p>
    </div>

    <h3>Donation Progress</h3>

    <?php foreach ($steps as $index => $step) { ?>

        <?php
        $class = "";

        if ($currentIndex !== false && $index < $currentIndex) {
            $class = "completed";
        } elseif ($index == $currentIndex) {
            $class = "current";
        }
        ?>

        <div class="step <?php echo $class; ?>">
            <?php echo $index + 1 . ". " . $step; ?>

            <?php if ($index == $currentIndex) { ?>
                - Current Status
            <?php } ?>
        </div>

    <?php } ?>

    <a href="donations.php" class="back">Back to Donations</a>

</div>

</body>
</html>
