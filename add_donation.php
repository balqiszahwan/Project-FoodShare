
<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $food_name = trim($_POST["food_name"]);
    $category = $_POST["category"];
    $quantity = trim($_POST["quantity"]);
    $expiry_date = $_POST["expiry_date"];
    $description = trim($_POST["description"]);

    if (
        $food_name != "" &&
        $category != "" &&
        $quantity != "" &&
        $expiry_date != ""
    ) {
        $message = "Donation submitted successfully!";
    } else {
        $message = "Please complete all required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Donation - FoodShare</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f5;
            padding: 30px;
        }

        .container {
            background-color: white;
            max-width: 600px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            color: #276749;
            margin-bottom: 20px;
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
        }

        textarea {
            height: 100px;
        }

        button {
            background-color: #276749;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            width: 100%;
            margin-top: 20px;
            cursor: pointer;
        }

        .back {
            display: inline-block;
            margin-top: 15px;
            color: #276749;
            text-decoration: none;
        }

        .message {
            margin-bottom: 15px;
            color: #276749;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Add Food Donation</h1>

    <?php if ($message != ""): ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="">

        <label>Food Name</label>
        <input type="text" name="food_name"
               placeholder="Enter food name" required>

        <label>Food Category</label>
        <select name="category" required>
            <option value="">Select Category</option>
            <option value="Dry Food">Dry Food</option>
            <option value="Canned Food">Canned Food</option>
            <option value="Fresh Food">Fresh Food</option>
            <option value="Beverages">Beverages</option>
            <option value="Others">Others</option>
        </select>

        <label>Quantity</label>
        <input type="number" name="quantity"
               placeholder="Enter quantity" min="1" required>

        <label>Expiry Date</label>
        <input type="date" name="expiry_date" required>

        <label>Description</label>
        <textarea name="description"
                  placeholder="Enter additional information"></textarea>

        <button type="submit">Submit Donation</button>

    </form>

    <a href="donations.php" class="back">← Back to Donations</a>

</div>

</body>
</html>

