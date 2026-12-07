
<?php
$categories = [
    ["id" => 1, "name" => "Dry Food", "description" => "Rice, flour, sugar and noodles"],
    ["id" => 2, "name" => "Canned Food", "description" => "Canned sardines, tuna and beans"],
    ["id" => 3, "name" => "Fresh Food", "description" => "Vegetables and fruits"],
    ["id" => 4, "name" => "Beverages", "description" => "Milk, juice and drinking water"],
    ["id" => 5, "name" => "Others", "description" => "Other food donations"]
];

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $categoryName = trim($_POST["category_name"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($categoryName != "") {
        $message = "Category submitted successfully!";
    } else {
        $message = "Please enter a category name.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donation Categories</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            padding: 30px;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            color: #287a4b;
            text-align: center;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        button {
            background: #287a4b;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 5px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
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

        .message {
            color: green;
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

    <h2>Donation Category Management</h2>

    <?php if ($message != "") { ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <h3>Add New Category</h3>

    <form method="POST">
        <label>Category Name</label>
        <input type="text" name="category_name"
               placeholder="Enter category name" required>

        <label>Description</label>
        <textarea name="description"
                  placeholder="Enter category description"></textarea>

        <button type="submit">Add Category</button>
    </form>

    <h3>Available Categories</h3>

    <table>
        <tr>
            <th>Category ID</th>
            <th>Category Name</th>
            <th>Description</th>
        </tr>

        <?php foreach ($categories as $category) { ?>
        <tr>
            <td><?php echo $category["id"]; ?></td>
            <td><?php echo htmlspecialchars($category["name"]); ?></td>
            <td><?php echo htmlspecialchars($category["description"]); ?></td>
        </tr>
        <?php } ?>
    </table>

    <a href="donations.php" class="back">Back to Donations</a>

</div>

</body>
</html>
