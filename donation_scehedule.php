
<?php
$schedules = [
    [
        "id" => 1,
        "donor" => "Ali Ahmad",
        "food" => "Rice",
        "date" => "2026-12-05",
        "time" => "10:00 AM",
        "location" => "Ayer Keroh, Melaka",
        "status" => "Scheduled"
    ],
    [
        "id" => 2,
        "donor" => "Siti Aminah",
        "food" => "Canned Sardines",
        "date" => "2026-12-06",
        "time" => "2:00 PM",
        "location" => "Batu Berendam, Melaka",
        "status" => "Pending"
    ]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donation Pickup Schedule</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            color: #287a4b;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #287a4b;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        .status {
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
    <h2>Donation Pickup Schedule</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Donor Name</th>
            <th>Food Item</th>
            <th>Pickup Date</th>
            <th>Time</th>
            <th>Location</th>
            <th>Status</th>
        </tr>

        <?php foreach ($schedules as $schedule) { ?>
        <tr>
            <td><?php echo $schedule["id"]; ?></td>
            <td><?php echo htmlspecialchars($schedule["donor"]); ?></td>
            <td><?php echo htmlspecialchars($schedule["food"]); ?></td>
            <td><?php echo $schedule["date"]; ?></td>
            <td><?php echo $schedule["time"]; ?></td>
            <td><?php echo htmlspecialchars($schedule["location"]); ?></td>
            <td class="status"><?php echo $schedule["status"]; ?></td>
        </tr>
        <?php } ?>
    </table>

    <a href="donations.php" class="back">Back to Donations</a>
</div>

</body>
</html>
