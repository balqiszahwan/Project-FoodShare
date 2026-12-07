
<?php
// Sample donation details
$donation = [
    "id" => 1,
    "donor_name" => "Ali Ahmad",
    "food_name" => "Rice",
    "category" => "Dry Food",
    "quantity" => "10 kg",
    "expiry_date" => "2027-06-30",
    "donation_date" => "2026-12-01",
    "description" => "Good quality rice for food recipients.",
    "status" => "Pending"
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donation Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            margin: 0;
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
            color: #287a4b;
            text-align: center;
        }

        .detail {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        .detail strong {
            display: inline-block;
            width: 150px;
        }

        .status {
            color: #d18b00;
            font-weight: bold;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            background: #287a4b;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Donation Details</h2>

    <div class="detail">
        <strong>Donation ID:</strong>
        <?php echo $donation["id"]; ?>
    </div>

    <div class="detail">
        <strong>Donor Name:</strong>
        <?php echo $donation["donor_name"]; ?>
    </div>

    <div class="detail">
        <strong>Food Name:</strong>
        <?php echo $donation["food_name"]; ?>
    </div>

    <div class="detail">
        <strong>Category:</strong>
        <?php echo $donation["category"]; ?>
    </div>

    <div class="detail">
        <strong>Quantity:</strong>
        <?php echo $donation["quantity"]; ?>
    </div>

    <div class="detail">
        <strong>Expiry Date:</strong>
        <?php echo $donation["expiry_date"]; ?>
    </div>

    <div class="detail">
        <strong>Donation Date:</strong>
        <?php echo $donation["donation_date"]; ?>
    </div>

    <div class="detail">
        <strong>Description:</strong>
        <?php echo $donation["description"]; ?>
    </div>

    <div class="detail">
        <strong>Status:</strong>
        <span class="status">
            <?php echo $donation["status"]; ?>
        </span>
    </div>

    <a href="donations.php" class="back">Back to Donations</a>
</div>

</body>
</html>
