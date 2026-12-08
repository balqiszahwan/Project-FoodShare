
<?php

$donations = [
    1 => [
        "food_name" => "Rice",
        "category" => "Dry Food",
        "quantity" => 10,
        "expiry_date" => "2027-06-15",
        "description" => "Good quality rice."
    ],

    2 => [
        "food_name" => "Canned Sardines",
        "category" => "Canned Food",
        "quantity" => 20,
        "expiry_date" => "2027-08-20",
        "description" => "Unopened canned food."
    ]
];

$id = $_GET["id"] ?? "";

if (!isset($donations[$id])) {
    die("Donation not found.");
}

$donation = $donations[$id];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $food_name = trim($_POST["food_name"]);
    $category = $_POST["category"];
    $quantity = $_POST["quantity"];
    $expiry_date = $_POST["expiry_date"];
    $description = trim($_POST["description"]);

    if ($food_name != "" && $category != "" && $quantity > 0 && $expiry_date != "") {

        $donation["food_name"] = $food_name;
        $donation["category"] = $category;
        $donation["quantity"] = $quantity;
        $donation["expiry_date"] = $expiry_date;
        $donation["description"] = $description;

        $message = "Donation updated successfully!";

    } else {
        $message = "Please complete all required fields.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Donation - FoodShare</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7f5;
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
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        textarea {
            height: 100px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #276749;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .message {
            color: #276749;
            margin-top: 15px;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            color: #276749;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Donation</h1>

    <?php if ($message != ""): ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Food Name</label>
        <input type="text" name="food_name"
               value="<?php echo htmlspecialchars($donation["food_name"]); ?>"
               required>

        <label>Food Category</label>
        <select name="category" required>
            <?php
            $categories = ["Dry Food", "Canned Food", "Fresh Food", "Beverages", "Others"];

            foreach ($categories as $category):
            ?>
                <option value="<?php echo $category; ?>"
                    <?php echo ($donation["category"] == $category) ? "selected" : ""; ?>>
                    <?php echo $category; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Quantity</label>
        <input type="number" name="quantity"
               value="<?php echo htmlspecialchars((string)$donation["quantity"]); ?>"
               min="1" required>

        <label>Expiry Date</label>
        <input type="date" name="expiry_date"
               value="<?php echo htmlspecialchars($donation["expiry_date"]); ?>"
               required>

        <label>Description</label>
        <textarea name="description"><?php echo htmlspecialchars($donation["description"]); ?></textarea>

        <button type="submit">Update Donation</button>

    </form>

    <a href="donations.php">← Back to Donations</a>

</div>

</body>
</html>

