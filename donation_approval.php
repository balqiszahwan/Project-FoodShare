
<?php
$donations = [
    [
        "id" => 1,
        "donor" => "Ali Ahmad",
        "food" => "Rice",
        "quantity" => "10 kg",
        "status" => "Pending"
    ],
    [
        "id" => 2,
        "donor" => "Siti Aminah",
        "food" => "Canned Sardines",
        "quantity" => "20 cans",
        "status" => "Pending"
    ]
];

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = "Donation decision submitted successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donation Approval</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            text-align: center;
            color: #287a4b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #287a4b;
            color: white;
        }

        button {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }

        .approve {
            background: #28a745;
        }

        .reject {
            background: #dc3545;
        }

        .message {
            color: green;
            text-align: center;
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

    <h2>Donation Approval</h2>

    <?php if ($message != "") { ?>
        <p class="message">
            <?php echo $message; ?>
        </p>
    <?php } ?>

    <table>
        <tr>
            <th>Donation ID</th>
            <th>Donor Name</th>
            <th>Food Item</th>
            <th>Quantity</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php foreach ($donations as $donation) { ?>
        <tr>
            <td><?php echo $donation["id"]; ?></td>
            <td><?php echo htmlspecialchars($donation["donor"]); ?></td>
            <td><?php echo htmlspecialchars($donation["food"]); ?></td>
            <td><?php echo $donation["quantity"]; ?></td>
            <td><?php echo $donation["status"]; ?></td>

            <td>
                <form method="POST">
                    <input type="hidden" name="donation_id"
                           value="<?php echo $donation["id"]; ?>">

                    <button type="submit" name="action"
                            value="Approved" class="approve">
                        Approve
                    </button>

                    <button type="submit" name="action"
                            value="Rejected" class="reject">
                        Reject
                    </button>
                </form>
            </td>
        </tr>
        <?php } ?>

    </table>

    <a href="donations.php" class="back">Back to Donations</a>

</div>

</body>
</html>
