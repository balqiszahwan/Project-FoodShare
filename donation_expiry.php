
<?php
$donations = [
    [
        "id" => 1,
        "food" => "Rice",
        "quantity" => "10 kg",
        "expiry_date" => "2027-06-30"
    ],
    [
        "id" => 2,
        "food" => "Canned Sardines",
        "quantity" => "20 cans",
        "expiry_date" => "2026-12-10"
    ],
    [
        "id" => 3,
        "food" => "Fresh Milk",
        "quantity" => "5 cartons",
        "expiry_date" => "2026-11-25"
    ],
    [
        "id" => 4,
        "food" => "Biscuits",
        "quantity" => "15 packs",
        "expiry_date" => "2026-12-30"
    ]
];

$today = new DateTime(date("Y-m-d"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donation Expiry Monitoring</title>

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

        .expired {
            color: #dc3545;
            font-weight: bold;
        }

        .warning {
            color: #d18b00;
            font-weight: bold;
        }

        .safe {
            color: #28a745;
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

    <h2>Donation Expiry Monitoring</h2>

    <table>
        <tr>
            <th>Donation ID</th>
            <th>Food Name</th>
            <th>Quantity</th>
            <th>Expiry Date</th>
            <th>Days Remaining</th>
            <th>Status</th>
        </tr>

        <?php foreach ($donations as $donation) { ?>

            <?php
            $expiry = new DateTime($donation["expiry_date"]);
            $days = (int)$today->diff($expiry)->format("%r%a");

            if ($days < 0) {
                $status = "Expired";
                $class = "expired";
            } elseif ($days <= 7) {
                $status = "Expiring Soon";
                $class = "warning";
            } else {
                $status = "Safe";
                $class = "safe";
            }
            ?>

            <tr>
                <td><?php echo $donation["id"]; ?></td>
                <td><?php echo htmlspecialchars($donation["food"]); ?></td>
                <td><?php echo htmlspecialchars($donation["quantity"]); ?></td>
                <td><?php echo $donation["expiry_date"]; ?></td>
                <td>
                    <?php
                    echo $days < 0
                        ? abs($days) . " days ago"
                        : $days . " days";
                    ?>
                </td>
                <td class="<?php echo $class; ?>">
                    <?php echo $status; ?>
                </td>
            </tr>

        <?php } ?>

    </table>

    <a href="donations.php" class="back">Back to Donations</a>

</div>

</body>
</html>
