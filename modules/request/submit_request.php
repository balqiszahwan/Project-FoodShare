<?php
session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'recipient') {
    header("Location: ../authentication/login.php");
    exit();
}

$name = $_SESSION['full_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Food Request | FoodShare</title>

    <style>
        body {
            background: #fffdd0;
            color: #26352b;
            font-family: Arial, sans-serif;
            padding: 30px;
        }

        .container {
            max-width: 650px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
        }

        h1 {
            color: #228B22;
        }

        label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button, .back {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 18px;
            background: #228B22;
            color: white;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Submit Food Request</h1>
    <p>Welcome, <?= htmlspecialchars($name) ?>!</p>
    <p>Fill in the form below to request food assistance.</p>

    <form action="save_request.php" method="POST">

        <label>Food Name</label>
        <input type="text" name="food_name" required>

        <label>Quantity</label>
        <input type="text" name="quantity" required>

        <label>Delivery Address</label>
        <textarea name="delivery_address" rows="3" required></textarea>

        <label>Reason for Request</label>
        <textarea name="reason" rows="4" required></textarea>

        <button type="submit">Submit Request</button>

    </form>

    <a class="back" href="recipient_dashboard.php">Back to Dashboard</a>

</div>
</body>
</html>
