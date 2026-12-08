
<?php

$donations = [
    [
        "id" => 1,
        "food_name" => "Rice",
        "donor" => "Ali",
        "category" => "Dry Food",
        "quantity" => "10 kg",
        "status" => "Pending"
    ],
    [
        "id" => 2,
        "food_name" => "Canned Sardines",
        "donor" => "Siti",
        "category" => "Canned Food",
        "quantity" => "20 cans",
        "status" => "Approved"
    ],
    [
        "id" => 3,
        "food_name" => "Fresh Vegetables",
        "donor" => "Ahmad",
        "category" => "Fresh Food",
        "quantity" => "5 kg",
        "status" => "Completed"
    ]
];

$search = "";
$results = [];

if (isset($_GET["search"])) {

    $search = trim($_GET["search"]);

    foreach ($donations as $donation) {

        if (stripos($donation["food_name"], $search) !== false) {
            $results[] = $donation;
        }

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Search Donation - FoodShare</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            color: #276749;
        }

        .search-box {
            margin: 25px 0;
        }

        input {
            width: 70%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            padding: 12px 20px;
            background: #276749;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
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
    </style>

</head>

<body>

<div class="container">

    <h1>Search Donations</h1>

    <form method="GET" class="search-box">

        <input
            type="text"
            name="search"
            placeholder="Enter food name..."
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <button type="submit">Search</button>

    </form>

    <?php if (isset($_GET["search"])): ?>

        <h3>Search Results</h3>

        <?php if (count($results) > 0): ?>

            <table>

                <tr>
                    <th>ID</th>
                    <th>Food Name</th>
                    <th>Donor</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Status</th>
                </tr>

                <?php foreach ($results as $donation): ?>

                    <tr>
                        <td><?php echo $donation["id"]; ?></td>

                        <td><?php echo htmlspecialchars($donation["food_name"]); ?></td>

                        <td><?php echo htmlspecialchars($donation["donor"]); ?></td>

                        <td><?php echo htmlspecialchars($donation["category"]); ?></td>

                        <td><?php echo htmlspecialchars($donation["quantity"]); ?></td>

                        <td><?php echo htmlspecialchars($donation["status"]); ?></td>
                    </tr>

                <?php endforeach; ?>

            </table>

        <?php else: ?>

            <p>No donation records found.</p>

        <?php endif; ?>

    <?php endif; ?>

    <a href="donations.php" class="back">← Back to Donations</a>

</div>

</body>
</html>
