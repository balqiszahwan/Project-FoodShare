
<?php

$donations = [
    [
        "id" => 1,
        "food_name" => "Rice",
        "donor" => "Ali",
        "status" => "Pending"
    ],
    [
        "id" => 2,
        "food_name" => "Canned Sardines",
        "donor" => "Siti",
        "status" => "Approved"
    ],
    [
        "id" => 3,
        "food_name" => "Fresh Vegetables",
        "donor" => "Ahmad",
        "status" => "Pending"
    ]
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST["donation_id"];
    $new_status = $_POST["status"];

    $allowed_status = [
        "Pending",
        "Approved",
        "Rejected",
        "Completed"
    ];

    if (in_array($new_status, $allowed_status)) {

        foreach ($donations as &$donation) {

            if ($donation["id"] == $id) {
                $donation["status"] = $new_status;
                break;
            }

        }

        unset($donation);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Donation Status - FoodShare</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            color: #276749;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #276749;
            color: white;
        }

        select {
            padding: 8px;
            border-radius: 5px;
        }

        button {
            padding: 8px 12px;
            background: #276749;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>

</head>

<body>

<div class="container">

    <h1>Manage Donation Status</h1>

    <table>

        <tr>
            <th>ID</th>
            <th>Food Name</th>
            <th>Donor</th>
            <th>Status</th>
            <th>Update Status</th>
        </tr>

        <?php foreach ($donations as $donation): ?>

        <tr>

            <td><?php echo $donation["id"]; ?></td>

            <td><?php echo htmlspecialchars($donation["food_name"]); ?></td>

            <td><?php echo htmlspecialchars($donation["donor"]); ?></td>

            <td><?php echo $donation["status"]; ?></td>

            <td>

                <form method="POST">

                    <input type="hidden"
                           name="donation_id"
                           value="<?php echo $donation["id"]; ?>">

                    <select name="status">

                        <option value="Pending">Pending</option>
                        <option value="Approved">Approved</option>
                        <option value="Rejected">Rejected</option>
                        <option value="Completed">Completed</option>

                    </select>

                    <button type="submit">Update</button>

                </form>

            </td>

        </tr>

        <?php endforeach; ?>

    </table>

</div>

</body>
</html>
