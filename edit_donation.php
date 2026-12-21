
<?php
session_start();

require_once __DIR__ . '/../../includes/helpers.php';

// Initialize donation session
if (!isset($_SESSION['foodshare_donations'])) {
    $_SESSION['foodshare_donations'] = [];
}

// Get donation ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$index = null;

// Find donation
foreach ($_SESSION['foodshare_donations'] as $i => $d) {

    if ((int)$d['id'] === $id) {
        $index = $i;
        break;
    }
}

// Check donation exists
if ($index === null) {
    http_response_code(404);
    die('Donation not found. <a href="donation.php">Back</a>');
}

// Get donation details
$donation = $_SESSION['foodshare_donations'][$index];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['food_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $quantity = (int)($_POST['quantity'] ?? 0);
    $unit = trim($_POST['unit'] ?? '');
    $expiry = trim($_POST['expiry_date'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Validate form
    if (
        $name !== '' &&
        $category !== '' &&
        $quantity > 0 &&
        $unit !== '' &&
        $expiry !== ''
    ) {

        // Update donation details
        $_SESSION['foodshare_donations'][$index] = array_merge(
            $donation,
            [
                'food_name' => $name,
                'category' => $category,
                'quantity' => $quantity,
                'unit' => $unit,
                'expiry_date' => $expiry,
                'description' => $description
            ]
        );

        $_SESSION['flash'] = [
            'type' => 'success',
            'title' => 'Donation updated',
            'message' => 'Donation details have been updated.'
        ];

        header('Location: donation.php');
        exit;

    } else {

        // Keep entered values if validation fails
        $donation = array_merge(
            $donation,
            [
                'food_name' => $name,
                'category' => $category,
                'quantity' => $quantity,
                'unit' => $unit,
                'expiry_date' => $expiry,
                'description' => $description
            ]
        );

        $_SESSION['flash'] = [
            'type' => 'error',
            'title' => 'Invalid donation',
            'message' => 'Please complete all required fields.'
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Edit Donation | FoodShare</title>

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

        <h1>Edit Donation</h1>

        <form method="post">

            <label>Food Name</label>

            <input
                type="text"
                name="food_name"
                value="<?= htmlspecialchars($donation['food_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <label>Category</label>

            <select name="category" required>

                <?php
                foreach (
                    ['Dry Food', 'Canned Food', 'Fresh Food', 'Beverages', 'Others'] as $c
                ):
                ?>

                    <option
                        value="<?= htmlspecialchars($c, ENT_QUOTES, 'UTF-8') ?>"
                        <?= ($donation['category'] ?? '') === $c ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($c, ENT_QUOTES, 'UTF-8') ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label>Quantity</label>

            <input
                type="number"
                name="quantity"
                min="1"
                value="<?= htmlspecialchars((string)($donation['quantity'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <label>Unit</label>

            <input
                type="text"
                name="unit"
                value="<?= htmlspecialchars($donation['unit'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <label>Expiry Date</label>

            <input
                type="date"
                name="expiry_date"
                value="<?= htmlspecialchars($donation['expiry_date'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <label>Description</label>

            <textarea
                name="description"
                rows="4"
            ><?= htmlspecialchars($donation['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

            <button type="submit">
                Save Changes
            </button>

            <a href="donation.php">
                Cancel
            </a>

        </form>

    </div>

    <?php
    require __DIR__ . '/../../includes/flash_message.php';
    ?>

</body>
</html>
