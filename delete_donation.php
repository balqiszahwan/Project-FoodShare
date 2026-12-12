
<?php

$donations = [
    1 => "Rice",
    2 => "Canned Sardines"
];

$id = $_GET["id"] ?? "";

if (!isset($donations[$id])) {
    die("Donation not found.");
}

$food_name = $donations[$id];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["confirm"])) {

        // Temporary deletion using sample data
        unset($donations[$id]);

        echo "<h2>Donation deleted successfully!</h2>";
        echo '<a href="donations.php">Back to Donations</a>';
        exit();

    } else {
        header("Location: donations.php");
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Donation - FoodShare</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f5;
            padding: 30px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
        }

        h1 {
            color: #c0392b;
        }

        button {
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 10px 5px;
        }

        .delete {
            background-color: #c0392b;
            color: white;
        }

        .cancel {
            background-color: #ddd;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Delete Donation</h1>

    <p>Are you sure you want to delete this donation?</p>

    <h3><?php echo htmlspecialchars($food_name); ?></h3>

    <form method="POST">

        <button type="submit" name="confirm" class="delete">
            Yes, Delete
        </button>

        <button type="submit" name="cancel" class="cancel">
            Cancel
        </button>

    </form>

</div>

</body>
</html>

