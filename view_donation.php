
<?php
session_start();

require_once __DIR__ . '/../../includes/helpers.php';

// Initialize donation session
if (!isset($_SESSION['foodshare_donations'])) {
    $_SESSION['foodshare_donations'] = [];
}

// Get donation ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$donation = null;

// Find donation
foreach ($_SESSION['foodshare_donations'] as $d) {

    if ((int)$d['id'] === $id) {
        $donation = $d;
        break;
    }
}

// Helper for displaying safe text
function safeOutput($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Donation Details | FoodShare</title>

    <link rel="stylesheet" href="../../css/staff-dashboard.css">

    <style>

        .box {
            max-width: 700px;
            margin: 35px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        .row {
            padding: 13px 0;
            border-bottom: 1px solid #eee;
        }

        .btn {
            display: inline-block;
            margin: 15px 8px 0 0;
            padding: 10px 15px;
            background: #315c45;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

    </style>

</head>

<body>

    <div class="box">

        <h1>Donation Details</h1>

        <?php if ($donation): ?>

            <?php
            $fields = [
                'food_name' => 'Food Name',
                'category' => 'Category',
                'quantity' => 'Quantity',
                'unit' => 'Unit',
                'date' => 'Date Added',
                'expiry_date' => 'Expiry Date',
                'description' => 'Description',
                'status' => 'Status'
            ];
            ?>

            <?php foreach ($fields as $k => $label): ?>

                <div class="row">

                    <strong>
                        <?= safeOutput($label) ?>:
                    </strong>

                    <?= safeOutput($donation[$k] ?? '-') ?>

                </div>

            <?php endforeach; ?>

            <a class="btn" href="edit_donation.php?id=<?= (int)$id ?>">
                Edit
            </a>

        <?php else: ?>

            <p>Donation not found.</p>

        <?php endif; ?>

        <a class="btn" href="donation.php">
            Back to Donations
        </a>

    </div>

</body>
</html>
