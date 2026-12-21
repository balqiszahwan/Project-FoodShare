
<?php
session_start();

require_once __DIR__ . '/../../includes/helpers.php';

// Initialize donation session
if (!isset($_SESSION['foodshare_donations'])) {
    $_SESSION['foodshare_donations'] = [];
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['food_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $quantity = (int)($_POST['quantity'] ?? 0);
    $unit = trim($_POST['unit'] ?? 'items');
    $expiry = trim($_POST['expiry_date'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Validate required fields
    if ($name === '' || $category === '' || $quantity < 1 || $expiry === '') {

        $_SESSION['flash'] = [
            'type' => 'error',
            'title' => 'Invalid donation',
            'message' => 'Please complete all required fields.'
        ];

    } else {

        // Generate donation ID
        $ids = array_column($_SESSION['foodshare_donations'], 'id');

        $newId = empty($ids) ? 1 : max($ids) + 1;

        // Save donation
        $_SESSION['foodshare_donations'][] = [
            'id' => $newId,
            'food_name' => $name,
            'quantity' => $quantity,
            'unit' => $unit,
            'category' => $category,
            'date' => date('Y-m-d'),
            'expiry_date' => $expiry,
            'description' => $description,
            'status' => 'Pending'
        ];

        $_SESSION['flash'] = [
            'type' => 'success',
            'title' => 'Donation added',
            'message' => 'Your donation has been added to the temporary donation list.'
        ];

        header('Location: donation.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Add Donation | FoodShare</title>

    <link rel="stylesheet" href="../../css/staff-dashboard.css">

    <style>

        .form-page {
            max-width: 650px;
            margin: 35px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
        }

        .form-page label {
            display: block;
            margin: 15px 0 6px;
            font-weight: bold;
        }

        .form-page input,
        .form-page select,
        .form-page textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccd5ce;
            border-radius: 6px;
            box-sizing: border-box;
        }

        .form-page button,
        .form-page a {
            display: inline-block;
            margin-top: 20px;
            padding: 11px 17px;
            border: 0;
            border-radius: 6px;
            background: #276749;
            color: #fff;
            text-decoration: none;
            cursor: pointer;
        }

    </style>

</head>

<body>

    <div class="form-page">

        <h1>Add Food Donation</h1>

        <form method="post">

            <label>Food Name</label>
            <input type="text" name="food_name" required>

            <label>Food Category</label>

            <select name="category" required>

                <option value="">Select Category</option>

                <?php
                foreach (['Dry Food', 'Canned Food', 'Fresh Food', 'Beverages', 'Others'] as $c):
                ?>

                    <option value="<?= htmlspecialchars($c, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($c, ENT_QUOTES, 'UTF-8') ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label>Quantity</label>
            <input type="number" name="quantity" min="1" required>

            <label>Unit</label>
            <input type="text" name="unit" value="items" required>

            <label>Expiry Date</label>
            <input
                type="date"
                name="expiry_date"
                min="<?= date('Y-m-d') ?>"
                required
            >

            <label>Description</label>
            <textarea name="description" rows="4"></textarea>

            <button type="submit">
                Submit Donation
            </button>

            <a href="donation.php">
                Back to Donations
            </a>

        </form>

    </div>

    <?php
    require __DIR__ . '/../../includes/flash_message.php';
    ?>

</body>
</html>
