
<?php

$donation = [
    "receipt_no" => "FS-2026-001",
    "donor_name" => "Ali",
    "food_name" => "Rice",
    "category" => "Dry Food",
    "quantity" => "10 kg",
    "donation_date" => "2026-12-02",
    "status" => "Approved"
];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Donation Receipt - FoodShare</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            padding: 30px;
        }

        .receipt {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        h1 {
            color: #276749;
            text-align: center;
        }

        .subtitle {
            text-align: center;
            color: #666;
        }

        .details {
            margin-top: 30px;
        }

        .details p {
            padding: 12px 0;
            border-bottom: 1px solid #ddd;
        }

        .thank-you {
            text-align: center;
            margin-top: 30px;
            color: #276749;
        }

        .buttons {
            text-align: center;
            margin-top: 25px;
        }

        button {
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            background: #276749;
            color: white;
        }

        a {
            color: #276749;
            text-decoration: none;
            margin-left: 15px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .buttons {
                display: none;
            }

            .receipt {
                border: none;
            }
        }
    </style>

</head>

<body>

<div class="receipt">

    <h1>FoodShare</h1>

    <p class="subtitle">Food Donation Receipt</p>

    <div class="details">

        <p>
            <strong>Receipt Number:</strong>
            <?php echo htmlspecialchars($donation["receipt_no"]); ?>
        </p>

        <p>
            <strong>Donor Name:</strong>
            <?php echo htmlspecialchars($donation["donor_name"]); ?>
        </p>

        <p>
            <strong>Food Name:</strong>
            <?php echo htmlspecialchars($donation["food_name"]); ?>
        </p>

        <p>
            <strong>Category:</strong>
            <?php echo htmlspecialchars($donation["category"]); ?>
        </p>

        <p>
            <strong>Quantity:</strong>
            <?php echo htmlspecialchars($donation["quantity"]); ?>
        </p>

        <p>
            <strong>Donation Date:</strong>
            <?php echo htmlspecialchars($donation["donation_date"]); ?>
        </p>

        <p>
            <strong>Status:</strong>
            <?php echo htmlspecialchars($donation["status"]); ?>
        </p>

    </div>

    <div class="thank-you">
        <h3>Thank You for Your Donation!</h3>
        <p>Your contribution helps support the community.</p>
    </div>

    <div class="buttons">

        <button onclick="window.print()">
            Print Receipt
        </button>

        <a href="donations.php">Back</a>

    </div>

</div>

</body>
</html>
